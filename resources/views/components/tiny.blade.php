@props([
  'id' => 'content',
  'name' => 'content',
  'upload_url' => ''
])
{{-- Aqui vai o content - textarea - tinymce --}}
<!-- Place the first <script> tag in your HTML's <head> -->
{{-- <script src="https://cdn.tiny.cloud/1/g6fyqfff3wksyljiamxytie3pyg3rpmsf45d2fpb4ofrrr0u/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script> --}}

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  window.addEventListener('load', function(){
    tinymce.init({
        menubar:false,
        skin:'oxide-dark',
        toolbar_mode:'wrap',
        license_key:'gpl',
        height: 300,
        images_upload_url:'{{ $upload_url }}',
        images_file_types:'jpg,jpeg,png',
        automatic_uploads:true,
        image_advtab:true,
        selector: 'textarea#{{ $id }}',
        plugins: 'anchor image link lists code',
        toolbar: 'bold italic underline strikethrough | link image | align code',
        content_style: `
          body{
            font-family:'Kode Mono', monospace;
            font-size:14pt;
          }
        `,
      });
  })
</script>
@error($name)
  <span class="text-red-500 italic">
    {{ $message }}
  </span>
@enderror
<textarea id="{{ $id }}" name="{{ $name }}"></textarea>