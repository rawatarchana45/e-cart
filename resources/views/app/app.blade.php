<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" <body>
    <link rel="stylesheet" href="{{ asset('web/css/style.css') }}">

    @yield('css')


<body>

    @include('app.includes.header')

    <main>

        @yield('content')

    </main>

    @include('app.includes.footer')

    @yield('javascript')
</body>

</html>
