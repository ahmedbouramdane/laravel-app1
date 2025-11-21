<!DOCTYPE html>
<html lang="en">

<head>
    {{-- if you use ajax or jQuery --}}
    <meta name="CSRF-TOKEN" content='{{ csrf_token() }}' />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Social Media | {{ $title }}</title>
    <link rel='icon' href='{{ asset('logo.jpg') }}' />
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    @include('partials.nav')
    <div class="container w-75">
        {{ $slot }}
    </div>
    @include('partials.footer')

    {{--* Popper js --}}
    <script src="{{ asset("js/popper.min.js") }}"></script>

    {{--* jQuery --}}
    <script src="{{ asset("js/jquery.min.js") }}"></script>


    {{--* Bootstrap --}}
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>

    {{--! Canvas js we use it the home blade
    <script src="{{ asset('js/canvasjs.min.js') }}"></script> --}}
</body>

</html>
