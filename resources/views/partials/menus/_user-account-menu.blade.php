<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
    <div class="menu-item px-3">
        <div class="menu-content d-flex align-items-center px-3">
            <div class="symbol symbol-50px me-5">
                @if(Auth::user()->profile_photo_path)
                    <img alt="Logo" src="{{ Auth::user()->profile_photo_path }}" style="object-fit: cover" />
                @else
                    <div class="symbol-label fs-3 {{ app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name) }}">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
            </div>
            
            <div class="d-flex flex-column">
                <span class="fw-bold d-flex align-items-center fs-5">{{ Auth::user()->name}}</span>
                <span class="fw-semibold text-muted fs-7">{{ Auth::user()->email }}</span>
            </div>
        </div>
    </div>

    <div class="separator my-2"></div>
    
    <div class="menu-item px-5">
        <a href="{{ route('user-management.users.show', Auth::user()->id) }}" class="menu-link px-5">My Profile</a>
    </div>
    <div class="menu-item px-5">
        <a class="button-ajax menu-link px-5" href="#" data-action="{{ route('logout') }}" data-method="post" data-csrf="{{ csrf_token() }}" data-reload="true">
            Sign Out
        </a>
    </div>
</div>
