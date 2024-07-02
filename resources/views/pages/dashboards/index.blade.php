<x-default-layout>

    @section('title', 'Dashboard')

    @section('breadcrumbs')
        {{ Breadcrumbs::render('home') }}
    @endsection
    
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #F1416C;background-image:url('assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">100</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Sensor Credits</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>43 Pending</span>
                            <span>72%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 72%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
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
                            <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $user->name }}">
                                <span class="symbol-label bg-{{ $randomColor }} text-inverse-{{ $randomColor }} fw-bold text-uppercase">{{ Str::substr($user->name, 0, 1) }}</span>
                            </div>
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
        <div class="col-md-3 mb-md-5 mb-xl-10">
            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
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
                            <div class="bullet w-8px h-3px rounded-2 bg-primary me-2"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">SSEWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $ssewsSensorsCount }}</div>
                        </div>
                        <div class="d-flex fw-semibold align-items-center my-1">
                            <div class="bullet w-8px h-3px rounded-2 me-2 bg-warning"></div>
                            <div class="text-gray-500 flex-grow-1 me-2">AWS</div>
                            <div class="fw-bolder text-gray-700 text-xxl-end">{{ $awsSensorsCount }}</div>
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
                    <h3 class="card-title text-gray-800 fw-bold">Recently Active Sensors</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="d-flex flex-column" style="line-height: 12px">
                        <a href="#" class="text-muted text-hover-primary fw-semibold fs-6 me-2 text-nowrap">HYDSPY-000241</a>
                        <span class="text-muted text-uppercase text-sm text-nowrap">{{ date('M-d-y H:i a') }}</span>
                    </div>
                    <div class="separator separator-dashed my-3"></div>
                    <div class="d-flex flex-column" style="line-height: 12px">
                        <a href="#" class="text-muted text-hover-primary fw-semibold fs-6 me-2 text-nowrap">HYDSPY-000129</a>
                        <span class="text-muted text-uppercase text-sm text-nowrap">{{ date('M-d-y H:i a') }}</span>
                    </div>
                    <div class="separator separator-dashed my-3"></div>
                    <div class="d-flex flex-column" style="line-height: 12px">
                        <a href="#" class="text-muted text-hover-primary fw-semibold fs-6 me-2 text-nowrap">HYDSPY-000763</a>
                        <span class="text-muted text-uppercase text-sm text-nowrap">{{ date('M-d-y H:i a') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-flush h-md-100">
                <div class="card-body d-flex flex-column justify-content-between bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                    <div id="map" class="w-100 h-100"></div>
                </div>
            </div>
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    {{-- <!--begin::Row-->
    <div class="row gx-5 gx-xl-10">
        <!--begin::Col-->
        <div class="col-xxl-6 mb-5 mb-xl-10">
            @include('partials/widgets/charts/_widget-8')
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-6 mb-5 mb-xl-10">
            @include('partials/widgets/tables/_widget-16')
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!--begin::Col-->
        <div class="col-xxl-6">
            @include('partials/widgets/cards/_widget-18')
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-6">
            @include('partials/widgets/charts/_widget-36')
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!--begin::Col-->
        <div class="col-xl-4">
            @include('partials/widgets/charts/_widget-35')
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-8">
            @include('partials/widgets/tables/_widget-14')
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row gx-5 gx-xl-10">
        <!--begin::Col-->
        <div class="col-xl-4">
            @include('partials/widgets/charts/_widget-31')
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-xl-8">
            @include('partials/widgets/charts/_widget-24')
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row--> --}}

    @push('scripts')
        <script>
            var map = L.map('map').setView([9.26748, 118.40485], 16);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            L.marker([9.26748, 118.40485]).addTo(map)
        </script>  
    @endpush
</x-default-layout>
