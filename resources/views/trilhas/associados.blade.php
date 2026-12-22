@extends('layouts.app')

@section('title', 'Associados da trilha')

@section('content')
<div>
    <div class="mx-auto max-w-4xl p-6">
        
        <a href="{{ route('trilhas.show', $trilha->id) }}" class="text-[25px] font-extrabold bg-black text-white  hover:text-yellow-400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m18.75 4.5-7.5 7.5 7.5 7.5m-6-15L5.25 12l7.5 7.5" />
            </svg>
        </a>

        <h1 class="mt-4 text-2xl font-bold">
            Associados do {{ $trilha->titulo }}
        </h1>

        @if (session('success'))
            <p class="mt-4 text-green-700">
                {{ session('success') }}
            </p>
        @endif

        @error('associado_id')
            <p class="mt-4 text-red-700">
                {{ $message }}
            </p>
        @enderror

        @if ($disponiveis->isEmpty())
            <p>Nenhum associado disponível para inclusão.</p>
        @else
            <form
                method="POST"
                action="{{ route('trilhas.associados.store', $trilha->id) }}"
                class="mt-3"
            >
                @csrf

                <label for="associado_id">Associado:</label>

                <select
                    name="associado_id"
                    id="associado_id"
                    required
                    class="border p-2"
                >
                    <option value="">Selecione</option>

                    @foreach ($disponiveis as $disponivel)
                        <option value="{{ $disponivel->id }}">
                            {{ $disponivel->name }} — {{ $disponivel->email }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="border p-2">
                    Adicionar
                </button>
            </form>
        @endif

        
    </div>
    <div>  
    <h2 class="mt-6 text-xl font-bold">Participantes atuais</h2>

        @if ($associados->isEmpty())
            <p>Nenhum associado participa desta trilha.</p>
        @else
            <div class="mt-8 flex flex-row gap-4 overflow-x-auto border-2 bg-slate-300 p-4">
                @foreach ($associados as $associado)
                    <div class="flex w-96 shrink-0 flex-col rounded-2xl bg-white shadow-xl shadow-slate-300/60">
                        <img
                            class="aspect-video w-full rounded-t-2xl object-cover object-center"
                            src="{{ $associado->image ? asset('img/users/' . $associado->image) : asset('img/users/default-user.jpg') }}"
                            alt="Foto de {{ $associado->name }}"
                        >

                        <div class="flex flex-1 flex-col p-4">
                            <small class="text-xs text-blue-400">Tipo: Associado</small>
                            <h3 class="break-words pb-2 text-2xl font-medium text-slate-600">
                                {{ $associado->name }}
                            </h3>
                            <p class="break-words text-sm font-light leading-6 tracking-tight text-slate-400">
                                Email: {{ $associado->email }}
                            </p>

                            <form
                                method="POST"
                                action="{{ route('trilhas.associados.destroy', [
                                    'trilha' => $trilha->id,
                                    'associado' => $associado->id,
                                ]) }}"
                                class="mt-auto pt-4"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="rounded-md border-2 px-4 py-2 text-red-700 hover:bg-red-700 hover:text-white">
                                    Remover
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
</div>
@endsection
