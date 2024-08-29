@extends('layout.master')

@section('content')
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-2">
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <div class="w-lg-500px p-10">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-1" style="background-image: url({{ image('auth/bg4.jpg') }})">
                <div class="d-flex flex-column flex-center py-7 py-lg-15 px-5 px-md-15 w-100">
                    <a href="{{ route('dashboard') }}" class="mb-10">
                        <img alt="Logo" src="https://ucarecdn.com/869c5356-daf7-4500-8e89-cf21eeb3970f/" class="h-60px h-lg-175px"/>
                    </a>

                    <h1 class="d-none d-lg-block text-white fs-2qx fw-bolder text-center mb-7">
                        HYDROSPY
                    </h1>

                    <div class="d-none d-lg-block text-white fs-base text-center" style="width: 75%">
                        <span class="opacity-75-hover text-warning fw-bold">HydroSpy</span>
                        is your safety net against nature's threats. This app uses advanced tech 
                        to give you early warnings about floods, storms, landslides, and rising seas.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
