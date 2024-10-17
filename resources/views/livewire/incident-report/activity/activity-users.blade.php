<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            Incident Report Activity Users
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1">
                    </span><span class="path2"></span>
                </i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                @foreach ($users as $user)
                    <a href="{{ route('user-management.users.show', $user->id) }}" 
                        class="d-flex align-items-center border-b border-muted p-3 bg-hover-secondary" style="outline:none">
                        <div class="symbol symbol-35px symbol-circle me-3">
                            @if($user->profile_photo_path)
                                <img src="{{ $user->profile_photo_path }}" alt="Logo" style="object-fit: cover">
                            @else
                                <img src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/" alt="Logo" style="object-fit: cover">
                            @endif
                        </div>
                        @if($user->id == auth()->user()->id)
                            <span class="fw-bold text-success">
                                You
                            </span>
                        @else
                            <span class="fw-bold text-dark">
                                {{ $user->name }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>