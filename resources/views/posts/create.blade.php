@extends('layout')

@section('content')

<div class="space-y-8">

    <div class="bg-white shadow-lg rounded-2xl p-8">
        <h2 class="text-3xl font-semibold mb-8 text-center">
            Cadastre o Post
        </h2>

        <form
            action="{{ route('post.store') }}"
            method="POST"
            class="space-y-6"
        >
            @csrf

            <div>
                <label class="block mb-2 text-sm font-medium">
                    Título
                </label>

                <input
                    name="title"
                    value="Post de teste"
                    class="w-full rounded-xl border px-4 py-3"
                >

                @error('title')
                  <span class="text-red-500 italic">
                    {{ $message }}
                  </span>
                @enderror
            </div>


            <div>
                <label class="block mb-2 text-sm font-medium">
                    Conteúdo
                </label>

                <x-tiny upload_url="{{ route('post.upload') }}" />
            </div>

            <button
                class="w-full cursor-pointer bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-3 font-medium"
            >
                Salvar Post
            </button>

        </form>
    </div>


    @if(!empty($post->content))
    <div class="bg-white shadow-lg rounded-2xl p-8">
        <h3 class="text-4xl font-bold mb-6">
            {{ $post->title }}
        </h3>

        <div class="prose max-w-none">
            {!! $post->content !!}
        </div>
    </div>
    @endif

</div>

@endsection