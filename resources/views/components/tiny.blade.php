@props([
  'id' => 'content',
  'name' => 'content',
  'height' => 400,
  'upload_url' => ''
])
{{-- Aqui vai o content - textarea - tinymce --}}
<!-- Place the first <script> tag in your HTML's <head> -->
{{-- <script src="https://cdn.tiny.cloud/1/g6fyqfff3wksyljiamxytie3pyg3rpmsf45d2fpb4ofrrr0u/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script> --}}

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  window.addEventListener('load', function(){

    const image_upload_handler = (blobInfo, progress) => new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.withCredentials = false;
        xhr.open('POST', '{{ $upload_url }}');

        xhr.upload.onprogress = (e) => {
          progress(e.loaded / e.total * 100);
        };

        xhr.onload = () => {
          if (xhr.status === 403) {
            reject({ message: 'HTTP Error: ' + xhr.status, remove: true });
            return;
          }

          if (xhr.status < 200 || xhr.status >= 300) {
            const message = JSON.parse(xhr.response);
            const rejected = message?.message || xhr.status;
            reject('HTTP Error: ' + rejected);
            return;
          }

          const json = JSON.parse(xhr.responseText);

          if (!json || typeof json.location != 'string') {
            reject('Invalid JSON: ' + xhr.responseText);
            return;
          }

          resolve(json.location);
        };

        xhr.onerror = () => {
          reject('Image upload failed due to a XHR Transport error. Code: ' + xhr.status);
        };

        const formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());

        xhr.send(formData);
      });


    tinymce.init({
        menubar:false,
        skin:'oxide-dark',
        toolbar_mode:'wrap',
        license_key:'gpl',
        height: {{ $height }},
        // images_upload_url:'{{ $upload_url }}',
        images_upload_handler: image_upload_handler,
        images_file_types:'jpg,jpeg,png',
        automatic_uploads:true,
        image_advtab:true,
        selector: 'textarea#{{ $id }}',
        plugins: 'anchor image link lists code',
        toolbar: 'bold italic underline strikethrough| blocks | link image styles | align code',
        style_formats:[
          {
            title: 'Imagem com borda',
            selector:'img',
            styles:{
              border: '2px solid #000'
            }
          },
          {
            title: 'Margem direita',
            selector:'img',
            styles:{
              'margin-right':'10px'
            }
          }
        ],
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