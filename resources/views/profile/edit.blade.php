<x-master title="Update profile">
    <h1 class="text-primary">Update profile:</h1>
    <form action="{{ route('profiles.update', $profile->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method("PUT")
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
        <label class="form-label mt-2">Name: </label>
        <input type="text" name="name" class="form-control mb-2" value="{{ old('name', $profile->name) }}" />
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
        <input type="email" name="email" class="form-control mb-2" value="{{ old('email', $profile->email) }}" />
        @error('email')
            <div class="text-danger m-2">{{ $message }}</div>
        @enderror
        <label class="form-label mt-2">Biography: </label>
        <textarea name="bio" class="form-control mb-2">{{ old('bio', $profile->bio) }}</textarea>
        
        <label for="image" class="form-label mt-2">Profile Image: </label>
        <input type="file" name="image" class="form-control mb-2">
        
        <div class="d-grid">
            <button type="submit" class="btn btn-primary my-2 ">Update profile</button>
        </div>
    </form>
</x-master>