<div class="app-navbar flex-shrink-0">
	<div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
        <div class="flex items-center">
            <div class="flex flex-column" style="line-height: 15px; margin-right: 10px"> 
                <span class="text-gray-800 fw-bold text-end">{{ Auth::user()->name }}</span>
                <span class="text-gray-500 text-end">{{ Auth::user()->email }}</span>
            </div>
            <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                @if(Auth::user()->profile_photo_path)
                    <img src="{{ \Auth::user()->profile_photo_path }}" class="rounded-1" alt="user" style="object-fit: cover" />
                @else
                    <div class="symbol-label fs-3 {{ app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name) }}">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
            </div>
            @include('partials/menus/_user-account-menu')
        </div>
    </div>
	<div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
		<div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px" id="kt_app_header_menu_toggle">{!! getIcon('element-4', 'fs-1') !!}</div>
    </div>
</div>
