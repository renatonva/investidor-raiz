<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $portfolio = $request->user()->portfolios()->where('is_default', true)->firstOrFail();
        $transactions = $portfolio->transactions()->with(['asset.quotes'])->latest('traded_at')->get();
        $holdings = $transactions->groupBy('asset_id')->map(function ($items) {
            $first = $items->first();
            $bought = $items->where('type', 'buy')->sum(fn ($item) => (float) $item->quantity);
            $sold = $items->where('type', 'sell')->sum(fn ($item) => (float) $item->quantity);
            $quantity = $bought - $sold;
            $invested = $items->sum(fn ($item) => ($item->type === 'buy' ? 1 : -1) * ((float) $item->quantity * (float) $item->price + (float) $item->fees));
            $quote = $first->asset->quotes->sortByDesc('quoted_at')->first();
            $currentPrice = $quote ? (float) $quote->price : 0;

            return [
                'asset' => $first->asset,
                'quantity' => $quantity,
                'invested' => $invested,
                'current_price' => $currentPrice,
                'market_value' => $quantity * $currentPrice,
                'profit' => ($quantity * $currentPrice) - $invested,
            ];
        })->filter(fn ($holding) => $holding['quantity'] > 0)->values();

        return view('dashboard', [
            'portfolio' => $portfolio,
            'holdings' => $holdings,
            'transactions' => $transactions->take(8),
            'assets' => Asset::orderBy('ticker')->get(),
            'totals' => [
                'invested' => $holdings->sum('invested'),
                'market_value' => $holdings->sum('market_value'),
                'profit' => $holdings->sum('profit'),
            ],
        ]);
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ticker' => ['required', 'string', 'max:20'],
            'asset_name' => ['required', 'string', 'max:120'],
            'asset_type' => ['required', 'in:acao,etf,fii'],
            'type' => ['required', 'in:buy,sell'],
            'traded_at' => ['required', 'date'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'price' => ['required', 'numeric', 'gt:0'],
            'fees' => ['nullable', 'numeric', 'min:0'],
        ]);

        $portfolio = $request->user()->portfolios()->where('is_default', true)->firstOrFail();
        $asset = Asset::firstOrCreate(
            ['ticker' => strtoupper($data['ticker'])],
            ['name' => $data['asset_name'], 'type' => $data['asset_type']],
        );

        if ($data['type'] === 'sell') {
            $held = $portfolio->transactions()->where('asset_id', $asset->id)->selectRaw("SUM(CASE WHEN type = 'buy' THEN quantity ELSE -quantity END) AS quantity")->value('quantity') ?? 0;
            abort_if((float) $held < (float) $data['quantity'], 422, 'A venda excede a posição disponível.');
        }

        $portfolio->transactions()->create([
            'asset_id' => $asset->id,
            'type' => $data['type'],
            'traded_at' => $data['traded_at'],
            'quantity' => $data['quantity'],
            'price' => $data['price'],
            'fees' => $data['fees'] ?? 0,
        ]);

        return back()->with('status', 'Operação adicionada à carteira.');
    }
}
