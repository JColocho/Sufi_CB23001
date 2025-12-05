<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mi App</title>
</head>
<body>
    <a href="{{route("home")}}">Autores</a>
    <a href="{{route("home")}}">Libros</a>

    @yield('content')

    <script src="vendor/livewire/livewire.js"
        data-csrf="{{ csrf_token() }}"
        data-update-uri=" {{ route('livewire.update') }}"></script>
</body>
</html>