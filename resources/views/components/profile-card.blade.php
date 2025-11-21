@props(['profile'])

<div class="card m-2 p-0 col-lg-3 c-11">
    <img class="card-img-top" src="{{ asset("storage/".$profile->image) }}" alt="Title" />
    <div class="card-body">
        <h4 class="card-title">{{ $profile->name }}</h4>
        <p class="card-text">{{ Str::limit($profile->bio, 30) }}</p>
        <a class="stretched-link hidden" href="{{ route("profiles.show", $profile->id) }}"></a>
    </div>

    <div class="card-foot border-top p-2 " style="z-index: 200">
        {{--* Delete button --}}
        <form action=" {{ route("profiles.destroy", $profile->id) }} " method="POST">
            @method("DELETE") 
            @csrf
            <button class="btn btn-danger float-end" type="submit">Delete</button>
        </form>

        {{--* Update button --}}
        <form action="{{ route("profiles.edit", $profile->id) }}" method="get">
            @csrf
            <button type="submit" class="btn btn-primary me-2 float-end">Update</button>
        </form>
    </div>
</div>