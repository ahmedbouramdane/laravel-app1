<x-master title="add profile">
    <h1 class="text-primary">Add profile: </h1>
    <form class="mb-3" method="POST" action="{{ route('profiles.store') }}" enctype="multipart/form-data">
        @if ($errors->any())
            <x-alert type="danger">
                <h5>Errors: </h5>
                <ul>
                    @foreach ($errors->all() as $err)
                        <li> {{ $err }} </li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        @csrf
        <label class="form-label mt-2">Name: </label>
        <input type="text" name="name" class="form-control mb-2" value="{{ old('name') }}" />
        @error('name')
            <div class="text-danger m-2">
                {{ $message }}
            </div>
        @enderror
        <label class="form-label mt-2">Password: </label>
        <input type="password" name="password" class="form-control mb-2" />

        <label class="form-label mt-2">Confirm password: </label>
        <input type="password" name="password_confirmation" class="form-control mb-2" />

        <label class="form-label mt-2">Email: </label>
        <input type="email" name="email" class="form-control mb-2" value="{{ old('email') }}" />
        @error('email')
            <div class="text-danger m-2">{{ $message }}</div>
        @enderror
        <label class="form-label mt-2">Biography: </label>
        <textarea name="bio" class="form-control mb-2">{{ old('bio') }}</textarea>

        <label for="image" class="form-label mt-2">Profile Image: </label>
        <input type="file" name="image" class="form-control mb-2">

        <div class="d-grid">
            <button type="submit" class="btn btn-primary my-2 ">Add profile</button>
        </div>
    </form>

    <a href="{{ route("login") }}" class="link-primary">You have already an account</a>
</x-master>
