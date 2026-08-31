@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#10271d] text-[#f5f5e9]">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6 lg:px-10">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight">raiz<span class="text-[#d8e85e]">.</span></a>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-[#d7e0d7] hover:text-white">Entrar</a>
            <a href="{{ route('register') }}" class="rounded-full bg-[#d8e85e] px-4 py-2 font-semibold text-[#10271d]">Criar conta</a>
        </div>
    </nav>
    <main class="mx-auto grid max-w-6xl gap-16 px-6 pb-20 pt-16 lg:grid-cols-[1.1fr_.9fr] lg:px-10 lg:pt-24">
        <section>
            <p class="mb-6 text-sm font-semibold uppercase tracking-[.22em] text-[#d8e85e]">Sua vida financeira, no eixo</p>
            <h1 class="max-w-2xl text-5xl font-bold leading-[1.02] tracking-tight lg:text-7xl">Invista com clareza. Cresça com intenção.</h1>
            <p class="mt-8 max-w-lg text-lg leading-8 text-[#b7c8bb]">Uma visão honesta da sua carteira, dos seus aportes e do caminho até seus objetivos.</p>
            <a href="{{ route('register') }}" class="mt-10 inline-flex rounded-full bg-[#f5f5e9] px-6 py-3 font-semibold text-[#10271d]">Montar minha carteira <span class="ml-3">→</span></a>
        </section>
        <section class="relative flex min-h-[360px] items-end overflow-hidden rounded-[2rem] bg-[#d8e85e] p-8 text-[#10271d]">
            <div class="absolute -right-10 -top-10 h-64 w-64 rounded-full border-[28px] border-[#10271d]/10"></div>
            <div class="relative">
                <p class="text-sm font-semibold uppercase tracking-[.18em]">Patrimônio em foco</p>
                <p class="mt-4 text-6xl font-bold tracking-tight">100%</p>
                <p class="mt-2 max-w-xs text-lg">da sua estratégia em um só lugar, sem planilha espalhada.</p>
            </div>
        </section>
    </main>
</div>
@endsection
