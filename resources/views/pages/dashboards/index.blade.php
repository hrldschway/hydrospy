<x-default-layout>

    @section('title', 'Dashboard')

    @section('breadcrumbs')
        {{ Breadcrumbs::render('home') }}
    @endsection
    
    <div class="row g-5 g-xl-5 mb-5 mb-xl-5">
        <div class="col-md-4 mb-md-5 mb-xl-5">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-5" style="background-color: #F1416C;background-image:url('assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ $totalSituationalReports }}</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Situational Reports (Last 7 Days)</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column justify-content-end pt-0">
                    <div class="d-flex align-items-center">
                        <span class="fs-6 fw-bolder text-white d-block mb-2">Total Incident Reports: &nbsp;</span>
                        <span class="fs-6 fw-bolder text-white d-block mb-2">{{ $totalIncidentReports }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="fs-6 fw-bolder text-white d-block mb-2">Total Weather Reports: &nbsp;</span>
                        <span class="fs-6 fw-bolder text-white d-block mb-2">{{ $totalWeatherReports }}</span>
                    </div>
                </div>
            </div>

            <div class="card card-flush h-md-50 mb-5 mb-xl-5">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ number_format($usersCount) }}</span>
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">HydroSpy App Users</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column justify-content-end pe-0">
                    <span class="fs-6 fw-bolder text-gray-800 d-block mb-2">Active Users</span>
                    <div class="symbol-group symbol-hover flex-nowrap">
                        @foreach ($activeUsers as $key => $user)
                            @php
                                $colors = ['primary', 'success', 'secondary', 'warning', 'info', 'danger'];
                                $random_index = $key % count($colors);
                                $randomColor = $colors[$random_index];
                            @endphp
                            <a href="{{ route('user-management.users.show', $user->id) }}">
                                @if ($user->profile_photo_path)
                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $user->name }}">
                                        <img src="{{ $user->profile_photo_path }}" alt="Logo" style="object-fit: cover">
                                    </div>
                                @else
                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $user->name }}">
                                        <span class="symbol-label bg-{{ $randomColor }} text-inverse-{{ $randomColor }} fw-bold text-uppercase">{{ Str::substr($user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </a>
                        @endforeach
                        @if ($usersCount > 6)
                            <a href="{{ route('user-management.users.index') }}" class="symbol symbol-35px symbol-circle">
                                <span class="symbol-label bg-dark text-gray-300 fs-8 fw-bold">+{{ $usersCount - $activeUsers->count() }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-md-5 mb-xl-5">
            <div class="card card-flush h-md-50 mb-5 mb-xl-5">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ $sensorsCount }}</span>
                        </div>
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Total Installed Sensors</span>
                    </div>
                </div>
                <div class="card-body pt-2 pb-4 d-flex align-items-center p-3">
                    <div class="d-flex flex-center me-5 pt-2">
                        <div>
                            {!! $installedSensors->render() !!}
                        </div>
                    </div>
                    <div class="d-flex flex-column content-justify-center flex-row-fluid">
                        <div class="d-flex fw-semibold align-items-center my-1">
                            <div class="bullet w-8px h-3px rounded-2 bg-success me-2"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">FEWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $fewsSensorsCount }}</div>
                        </div>
                        <div class="d-flex fw-semibold align-items-center my-1">
                            <div class="bullet w-8px h-3px rounded-2 me-2 bg-warning"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">AWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $awsSensorsCount }}</div>
                        </div>
                        <div class="d-flex fw-semibold align-items-center my-1">
                            <div class="bullet w-8px h-3px rounded-2 bg-primary me-2"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">SSEWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $ssewsSensorsCount }}</div>
                        </div>
                        <div class="d-flex fw-semibold align-items-center my-1">
                            <div class="bullet w-8px h-3px rounded-2 me-2 bg-info"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">LEWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $lewsSensorsCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card card-flush h-lg-50">
                <div class="card-header pt-5">
                    <h3 class="card-title text-gray-500 fw-bold">Recently Active Sensors</h3>
                </div>
                <div class="card-body pt-0">
                    @livewire('dashboard.recently-active-sensors')
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-md-5 mb-xl-5">
            <div class="card card-flush h-md-50 mb-5 mb-xl-5">
                <div class="card-body">
                    <div class="d-flex flex-column justify-content-between h-100">
                        <i class="ki-duotone ki-notification text-primary fs-5x ms-n1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                
                        <div class="d-flex flex-column">
                            <div class="text-gray-900 fw-bolder fs-2x mb-1">           
                                {{ formattedNumber($totalSentNotifications) }}                  
                            </div>
                    
                            <div class="fw-semibold text-gray-500">
                               Total Notifications Sent      
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card card-flush h-md-50 mb-5 mb-xl-5">
                <div class="card-body">
                    <div class="d-flex flex-column justify-content-between h-100">
                        <i class="ki-duotone ki-notification text-success fs-5x ms-n1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                
                        <div class="d-flex flex-column">
                            <div class="text-gray-900 fw-bolder fs-2x mb-1">           
                                {{ formattedNumber($todaysSentNotifications) }}                  
                            </div>
                    
                            <div class="fw-semibold text-gray-500">
                               Notifications Sent Today      
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="height: 500px;">
        <div class="col-md-12">
            <div class="card card-flush h-md-100" style="position: relative;">
                @livewire('dashboard.map')
            </div>
        </div>
    </div>
</x-default-layout>
