<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - GN</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F8F4] text-[#173D35]">
<div class="flex min-h-screen flex-col md:flex-row">
    <nav class="flex w-full shrink-0 flex-col justify-between gap-10 bg-white md:sticky md:top-0 md:h-screen md:w-56 md:overflow-y-auto">
        <div>
            <div class="pl-10">
                <ul class="space-y-8 pt-10">
                    <li class="flex space-x-4 items-center hover:text-indigo-600 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                        <a href="#">Inicio</a>
                    </li>
                    
                    @if(auth()->user()->isGestor())
                    <li class="flex space-x-4 items-center hover:text-indigo-600 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                        </svg>
                        <a href="{{ route('users.index') }}">Usuários</a>
                    </li>
                    @endif
                    <li class="flex space-x-4 items-center hover:text-indigo-600 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <a href="{{ route('trilhas.index') }}">Trilhas</a>
                    </li>
                    
                </ul>
            </div>
        </div>

        <div>
            <hr class="border-t border-gray-300 mb-4" />
            <div class="flex px-5 pb-10 flex-row items-center gap-3">
            <img class="h-12 w-12 shrink-0 rounded-full object-cover object-top shadow-md" src="{{ auth()->user()->image ? asset('img/users/' . auth()->user()->image) : asset('img/users/default-user.jpg') }}" alt="Foto do usuário"/>
            <div class="flex min-w-0 flex-col">
                <p class="wrap-break-word font-medium">{{ auth()->user()->name }}</p>
                <p class="font-light text-gray-500">{{ auth()->user()->tipo->nome }}</p>
            </div>
        </div>

            <div class="flex items-center space-x-4 pl-10 pb-10 hover:text-red-600 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="min-w-0 flex-1">
        <main class="p-6 lg:p-10">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
