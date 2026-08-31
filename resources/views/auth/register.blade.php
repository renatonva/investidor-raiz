@extends('layouts.app')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight">raiz<span class="text-[#16784a]">.</span></a>
        <h1 class="mt-12 text-3xl font-bold tracking-tight">Comece pela sua raiz</h1>
        <p class="mt-2 text-[#68776d]">Crie sua conta e registre o primeiro aporte.</p>
        @if ($errors->any())<div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
            @csrf
            <label class="block text-sm font-semibold">Nome<input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <label class="block text-sm font-semibold">E-mail<input name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <label class="block text-sm font-semibold">Senha<input name="password" type="password" required class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <label class="block text-sm font-semibold">Confirme sua senha<input name="password_confirmation" type="password" required class="mt-2 w-full rounded-xl border border-[#d6ded7] bg-white px-4 py-3"></label>
            <button class="w-full rounded-xl bg-[#16784a] px-4 py-3 font-semibold text-white hover:bg-[#105d39]">Criar minha conta</button>
        </form>
        <p class="mt-8 text-sm text-[#68776d]">Já possui conta? <a class="font-semibold text-[#16784a]" href="{{ route('login') }}">Entrar</a></p>
    </div>
</div>
@endsection
