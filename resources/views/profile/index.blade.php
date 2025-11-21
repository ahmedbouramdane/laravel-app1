<x-master title="Profiles">
    @include("partials.flashbag")
    <h1 class="text-primary mb-2">Profiles Page</h1>
    @if(count($profiles) > 0)
        <div class="row justify-content-center">
            @foreach ($profiles as $profile)
                <x-profile-card :profile=$profile />
            @endforeach
        </div>
        
        {{ $profiles->links() }}
    @else
        <p class="text-danger h3">Profiles list is empty!</p>
    @endif
</x-master>
