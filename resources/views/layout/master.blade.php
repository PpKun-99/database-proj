<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>POS System</title>
    @include('layout.header')
</head>
<body class="flex flex-col min-h-screen">
    <div class="flex-grow bg-gray-900">
    @if(Session('success'))
<div class=" p-2 d-flex justify-content-between  " >
		<div class="align-self-center"></div>
        <div class=" alert alert-success m-0 p-2 align-self-center fadeIn "> {{Session::get('success')}}</div>
        
    </div>
@endif
        @yield('content')
    </div>
    <div class="mt-auto bg-gray-900">
        @include('layout.footer')
    </div>
    <script src="../js/app.js"></script>
</body>
</html>