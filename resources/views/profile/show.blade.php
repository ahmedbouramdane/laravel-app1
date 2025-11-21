<x-master title="my profile">
    @if(session("success"))
        <x-alert type="success">
            {{ session('success') }}
        </x-alert>
    @endif 
    <div class="card bg-light">
        <h1 class="text-primary text-center m-3">Profile details: </h1>
        <img class="card-img-top rounded-5 w-25 mx-auto" src="{{ asset('storage/'.$profile->image) }}" alt="">
        <div class="card-body">
            <h4 class="card-title fw-bold text-center">{{ $profile->name }}</h4>
            <p class="card-text text-center"> <span class="fw-bold text-muted">Email: </span> <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></p>
            <p class="card-text" style="text-align: justify">
                {{ $profile->bio }}
            </p>
            <hr>
            <div>
                <span class="d-block fw-bold text-muted">Other Details: </span>
                <div class="details">
                    <p class="badge bg-dark">Created at: {{ $profile->created_at->format("d/m/Y") }}</p>
                    <p class="badge bg-dark">Last update: {{ $profile->updated_at }} </p>
                </div>
            </div>
        </div>
   </div>
</x-master>