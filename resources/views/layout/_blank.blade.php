@extends('layout.master')

@section('content')
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root" style="min-width: 100vw; max-width: 100vw; min-height: 100vh; max-height: 100vh">
        <div class="app-page flex-column flex-column-fluid w-100 h-100" id="kt_app_page">
            {{ $slot }}
        </div>
    </div>
@endsection
