@extends('layouts.app')

@section('title', 'Início')

@section('content')
@if (auth()->user()->isGestor())

<header class="-mx-6 -mt-6 mb-10 flex h-[72px] items-center bg-white px-6 lg:-mx-10 lg:-mt-10 lg:px-10">
    <h1 class="text-xl font-semibold">Início</h1>
</header>

<div class="space-y-10">

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="min-w-0 rounded-xl border border-green-100 bg-white p-6">
            <p class="text-sm text-slate-500">Suas trilhas</p>
            <p class="mt-2 text-3xl font-semibold">{{ $totalTrilhas }}</p>
        </div>
        <div class="min-w-0 rounded-xl border border-green-100 bg-white p-6">
            <p class="text-sm text-slate-500">Conteúdos das suas trilhas</p>
            <p class="mt-2 text-3xl font-semibold">{{ $totalConteudos }}</p>
        </div>
        <div class="min-w-0 rounded-xl border border-green-100 bg-white p-6">
            <p class="text-sm text-slate-500">Associados únicos</p>
            <p class="mt-2 text-3xl font-semibold">{{ $totalAssociados }}</p>
        </div>
    </div>

    <section>
        <h1 class="mb-6 text-2xl font-semibold">Trilhas sob sua gestão</h1>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            @forelse($trilhas as $trilha)
                <article class="flex min-w-0 flex-col rounded-2xl border border-green-100 bg-white p-6">
                    <p class="mb-4 rounded-lg bg-green-50 px-3 py-2 text-sm text-emerald-800">
                        Trilha {{ $trilha->id }}
                    </p>

                    <h2 class="mb-3 wrap-break-word text-xl font-semibold">
                        {{ $trilha->titulo }}
                    </h2>
                    <p class="mb-6 wrap-break-word text-sm leading-relaxed text-slate-500">
                        {{ $trilha->description }}
                    </p>

                    <div class="mt-auto border-t border-green-100 pt-4">
                        <p class="mb-2 text-sm font-medium">
                            {{ $trilha->possuiConteudos->count() }} conteúdos · {{ $trilha->associados->count() }} associados
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $trilha->data_inicio->locale('pt_BR')->translatedFormat($trilha->data_inicio->year === $trilha->data_fim->year ? 'd M' : 'd M Y') }}
                            —
                            {{ $trilha->data_fim->locale('pt_BR')->translatedFormat('d M Y') }}
                        </p>
                        <a class="mt-4 inline-flex py-2 text-sm font-semibold text-emerald-800 hover:underline"
                           href="{{ route('trilhas.show', $trilha->id) }}">
                            Abrir trilha
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-slate-500">Nenhuma trilha encontrada.</p>
            @endforelse
        </div>
    </section>
</div>
@endif
@endsection
