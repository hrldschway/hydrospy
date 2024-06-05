<div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
	<a href="#" class="btn btn-flex button-ajax flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100" data-action="{{ route('logout') }}" data-method="post" data-csrf="{{ csrf_token() }}" data-reload="true">
		<span class="btn-label">Logout</span>{!! getIcon('exit-right', 'btn-icon fs-2 m-0') !!}
	</a>
</div>
