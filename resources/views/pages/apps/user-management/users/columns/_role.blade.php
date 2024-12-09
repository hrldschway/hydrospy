<div class="d-flex flex-wrap flex-column">
    @foreach ($roles as $role)
        <div class="d-flex d-inline-block align-items-center">
            <div class="badge badge-lg badge-light-success d-block mb-2 mr-2">
                {{ ucwords($role) }}
            </div>
        </div>
    @endforeach
    <div class="d-flex d-inline-block align-items-center">
        {{-- @if(auth()->user()->hasAnyRole(['Super Admin'])) --}}
            <button
                onclick="Livewire.dispatch('openModal', { component: 'user.attach-role', arguments: { userId: {{ $user->id }} } })"
                type="button" class="badge badge-lg badge-light-primary d-block mb-2">
                <i class="fa-solid fa-plus"></i>
                Attach Role
            </button>
        {{-- @endif --}}
    </div>
</div>
