@extends('layouts.app')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight">raiz<span class="text-[#16784a]">.</span></a>
        <h1 class="mt-12 text-3xl font-bold tracking-tight">Bem-vindo de volta</h1>
        <p class="mt-2 text-[#68776d]">Acompanhe seu patrimônio com calma e clareza.</p>
        @if ($errors->any())<div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf
            <label class="block text-sm font-semibold">E-mail<input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <label class="block text-sm font-semibold">Senha<input name="password" type="password" required class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <label class="flex items-center gap-2 text-sm text-[#68776d]"><input name="remember" type="checkbox" class="accent-[#16784a]"> Lembrar de mim</label>
            <button class="w-full rounded-xl bg-[#16784a] px-4 py-3 font-semibold text-white hover:bg-[#105d39]">Entrar</button>
        </form>
        <p class="mt-8 text-sm text-[#68776d]">Ainda não tem conta? <a class="font-semibold text-[#16784a]" href="{{ route('register') }}">Crie agora</a></p>
    </div>
</div>
@endsection
