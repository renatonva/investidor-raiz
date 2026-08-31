<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestmentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_with_a_default_portfolio(): void
    {
        $response = $this->post('/criar-conta', [
            'name' => 'Ana Investidora',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'ana@example.com']);
        $this->assertDatabaseHas('portfolios', ['name' => 'Carteira principal', 'is_default' => 1]);
    }

    public function test_a_user_can_add_a_buy_transaction(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $response = $this->post('/operacoes', [
            'ticker' => 'IVVB11',
            'asset_name' => 'iShares S&P 500',
            'asset_type' => 'etf',
            'type' => 'buy',
            'traded_at' => '2026-08-31',
            'quantity' => 2,
            'price' => 320.50,
            'fees' => 0,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', ['type' => 'buy', 'quantity' => 2]);
    }

    private function createUser(): User
    {
        $user = User::factory()->create();
        $user->portfolios()->create(['name' => 'Carteira principal', 'is_default' => true]);

        return $user;
    }
}
