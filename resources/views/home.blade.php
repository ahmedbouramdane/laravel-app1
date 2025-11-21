<x-master title="Home Page">


    @if (session('success') !== null)
        <x-alert type="success">
            <strong> {{ session('success') }} </strong>
        </x-alert>
    @endif
    <h1>Home Page</h1>
    <x-user-table :users="$users" />

    <hr>

    <div id="users" style='height: 400px; width: 100%'></div>

    <script src="{{ asset('js/canvasjs.min.js') }}"></script>
    <script src='{{ asset('js/my-canvasjs.js') }}'></script>
</x-master>
