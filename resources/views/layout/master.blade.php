<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>POS System</title>
    @include('layout.header')
</head>
<body class="flex flex-col min-h-screen">
    <div class="flex-grow bg-gray-900">
        @yield('content')
    </div>
    <div class="mt-auto bg-gray-900">
        @include('layout.footer')
    </div>
</body>
</html>