@extends('layouts.public')

@section('title', 'Login')

@section('content')


<div class="min-h-screen flex flex-col justify-center items-center bg-green-50">

  <div class="w-full max-w-md px-4 ">

    <h1 class="font-bold text-center text-3xl mb-5">Plataforma de Treinamento</h1>

    @if ($errors->any())
        <div class="mt-4 text-red-600 text-sm">
            {{ $errors->first('email') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="rounded-2xl bg-white shadow-xl w-full px-10 py-7">
      @csrf
      <div class="mb-5">
        <h2 class="font-semibold text-2xl text-gray-700 mb-1">Entrar</h2>
        <p class="ont-semibold text-sm text-gray-600">Acesse suas trilhas de aprendizagem</p>
      </div>
      <label for="email" class="block font-semibold text-sm text-gray-600">E-mail</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" class="px-3 py-2 rounded-lg text-sm border block w-full mb-4 focus:outline-none focus:ring-1 focus:ring-green-100">

      <label for="password" class="block font-semibold text-sm text-gray-600">Senha</label>
      <input id="password" type="password" name="password" class="px-3 py-2 rounded-lg text-sm border block w-full mb-5 focus:outline-none focus:ring-1 focus:ring-green-100">

      <button type="submit" class="transition duration-200 rounded-lg bg-green-400 hover:bg-green-600 focus:bg-green-700 focus:shadow-sm focus:ring-4 focus:ring-green-500 focus:ring-opacity-50 w-full py-1.5 text-white font-semibold">
        <span class="inline-block mr-2">Login</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 inline-block">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
        </svg>
      </button>
    </form>

  </div>

</div>

@endsection
