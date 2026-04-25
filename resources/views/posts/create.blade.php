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

                {{-- Aqui vai o content - textarea - tinymce --}}
                <!-- Place the first <script> tag in your HTML's <head> -->
                <script src="https://cdn.tiny.cloud/1/g6fyqfff3wksyljiamxytie3pyg3rpmsf45d2fpb4ofrrr0u/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

                <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
                <script>
                  tinymce.init({
                    menubar:false,
                    skin:'oxide-dark',
                    toolbar_mode:'wrap',
                    height: 300,
                    selector: 'textarea#content',
                    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
                    toolbar: 'bold italic underline strikethrough | link image | align',
                    content_style: `
                      body{
                        font-family:'Kode Mono', monospace;
                        font-size:14pt;
                      }
                    `,
                  });
                </script>
                <textarea id="content" name="content">
                  Welcome to TinyMCE!
                </textarea>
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