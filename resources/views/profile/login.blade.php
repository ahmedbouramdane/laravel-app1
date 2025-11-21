<x-master title="login page">
    @if (session('success'))
        <x-alert type="success" classes="w-75">
            {{ session()->all()['success'] }}
        </x-alert>
    @endif
    <div class="w-75 bg-light p-2 rounded-2 shadow-sm border-1">
        <h1>Authentication: </h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="login" value="{{ old('login') }}" />
                @error('login')
                    <span class="text-danger d-block mb-1">{{ $message }}</span>
                @enderror

                <label for="" class="form-label">Password</label>
                <input type="password" class="form-control mb-3" name="password" autocomplete="false" value="" />

                <div class="d-grid">
                    <input type="submit" class="btn btn-primary ">
                </div>
            </div>

        </form>
    <a href="{{ route("profiles.create") }}" class="link-primary">Create a new account</a>
    </div>
</x-master>
