<div class="row">
    {{-- Success Case --}}
    @if (session()->has('success'))
        <p class="alert alert-success p-3 mt-3">
            <strong> {{ session('success') }} </strong> 
        </p>
    @endif

</div>