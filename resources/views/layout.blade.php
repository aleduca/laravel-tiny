<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Laravel + TinyMCE</title>

@vite([
'resources/css/app.css',
'resources/js/app.js'
])
</head>

<body class="min-h-screen bg-gray-100 font-sans">
    <div class="flex justify-center py-12">
        <div class="w-full max-w-2xl px-4">
            @yield('content')
        </div>
    </div>
</body>
</html>