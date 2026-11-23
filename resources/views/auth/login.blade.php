@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="grid min-h-screen place-items-center">
    <div class="w-11/12 p-12 bg-white sm:w-8/12 md:w-1/2 lg:w-5/12">
        <h1 class="text-xl font-semibold">Entrar</h1>

        @if ($errors->any())
            <div class="mt-4 text-red-600 text-sm">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form class="mt-6" action="{{ route('login.store') }}" method="POST">
            @csrf

            <label for="email" class="block text-xs font-semibold text-gray-600 uppercase">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="block w-full p-3 mt-2 text-gray-700 bg-gray-200 appearance-none focus:outline-none focus:bg-gray-300 focus:shadow-inner"
                required autofocus />

            <label for="password" class="block mt-4 text-xs font-semibold text-gray-600 uppercase">Senha</label>
            <input id="password" type="password" name="password"
                class="block w-full p-3 mt-2 text-gray-700 bg-gray-200 appearance-none focus:outline-none focus:bg-gray-300 focus:shadow-inner"
                required />

            <button type="submit"
                class="w-full py-3 mt-6 font-medium tracking-widest text-white uppercase bg-black shadow-lg focus:outline-none hover:bg-gray-900 hover:shadow-none">
                Entrar
            </button>
        </form>
    </div>
</div>



@endsection
