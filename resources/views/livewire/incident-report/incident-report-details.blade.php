<div>
    <div class="row d-flex align-items-stretch">
        <div class="col-md-6">
            <div class="card card-flush">
                <div class="card-body py-9">
                    <div class="row gx-9 h-100">
                        <div class="col-md-12 mb-6">
                            <div class="bgi-no-repeat bgi-position-center bgi-size-cover card-rounded min-h-250px" 
                                @if ($incidentReport->report_type == App\Enums\ReportType::WEATHER_REPORT)
                                    style="background-image: url('https://ucarecdn.com/d4681ac0-ab04-4bd5-a54a-ee294f2674ef/')"
                                @else
                                    style="background-image: url('https://i0.wp.com/democracyparadox.com/wp-content/uploads/2023/09/Chisinau-Riot.jpg?fit=1024%2C680&ssl=1')"
                                @endif
                                >
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex flex-column h-100">
                                <div class="mb-7">
                                    <div class="d-flex justify-content-between mb-6">
                                        <div class="d-flex flex-column">
                                            @if ($incidentReport->status == App\Enums\IncidentReportStatus::IN_PROGRESS)
                                                <span class="text-gray-800 fs-5 fw-bold">{{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}</span>
                                                <div>
                                                    <span class="badge badge-light-warning fs-9 text-uppercase">In Progress</span>
                                                </div>
                                            @elseif ($incidentReport->status == App\Enums\IncidentReportStatus::ACCEPTED)
                                                <div class="d-flex flex-column">
                                                    <span class="text-gray-800 fs-1 fw-bold">{{ $incidentReport->reportType->name }}</span>
                                                    <span class="text-gray-500 fs-7 mt-n1">{{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}</span>
                                                </div>
                                            @elseif ($incidentReport->status == App\Enums\IncidentReportStatus::REJECTED)
                                                <span class="text-gray-800 fs-5 fw-bold">{{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}</span>
                                                <div>
                                                    <span class="badge badge-light-danger fs-9 text-uppercase">Rejected</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="d-flex">
                                            @if($incidentReport->status == App\Enums\IncidentReportStatus::IN_PROGRESS)
                                                <button wire:click="$dispatch('openModal', { component: 'incident-report.rejection-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })" class="btn btn-sm btn-danger mr-2">
                                                    Reject
                                                </button>
                                                <button wire:click="$dispatch('openModal', { component: 'incident-report.acceptance-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })" class="btn btn-sm btn-primary">
                                                    Accept
                                                </button>
                                            @elseif ($incidentReport->status == App\Enums\IncidentReportStatus::ACCEPTED)
                                                <div class="mt-1">
                                                    <span class="badge badge-light-success fs-9 text-uppercase">{{ $incidentReport->status }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                        <div class="d-flex align-items-center me-5 me-xl-13 mb-2">
                                            @if ($incidentReport->user)
                                                @if($incidentReport->user->profile_photo_path)
                                                    <div class="symbol symbol-40px symbol-circle me-3">
                                                        <img src="{{ $incidentReport->user->profile_photo_path }}"  style="object-fit: cover">
                                                    </div>
                                                @else
                                                    <div class="symbol symbol-40px symbol-circle me-3" data-bs-toggle="tooltip" title="{{ $incidentReport->user->name }}">
                                                        <img alt="Pic" src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/" style="object-fit: cover">
                                                    </div>
                                                @endif
                                                <div class="m-0">
                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Reported by</span>
                                                    <a href="/metronic8/demo1/pages/user-profile/overview.html" class="fw-bold text-gray-800 text-hover-primary fs-7">
                                                        {{ $incidentReport->user->name }}
                                                    </a>
                                                </div>
                                            @elseif ($incidentReport->sensor)
                                                <div class="symbol symbol-40px symbol-circle me-3">
                                                    <span class="symbol-label bg-light-primary text-primary">{{ Str::substr($incidentReport->sensor->code, 0, 1) }}</span>
                                                </div>
                                                <div class="m-0">
                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Reported by</span>
                                                    <a href="{{ route('sensors.show', $incidentReport->sensor->id) }}" class="fw-bold text-gray-800 text-hover-primary fs-7">
                                                        {{ $incidentReport->sensor->code }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-40px symbol-circle me-3">
                                                <span class="symbol-label bg-light-success">
                                                    <i class="ki-duotone ki-geolocation fs-5 text-success">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
                                            </div>
                                            <div class="m-0">
                                                <span class="fw-semibold text-gray-500 d-block fs-8">Address</span>
                                                <span class="fw-bold text-gray-800 fs-7">{{ $incidentReport->address }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <span class="fw-semibold text-gray-600 fs-6 d-block">
                                        {{ $incidentReport->details }}
                                    </span>
                                    
                                    @if($incidentReport->rejection_reason)
                                        <div class="d-flex flex-column mt-6">
                                            <div class="border border-gray-300 border-dashed rounded min-w-100px w-100 py-2 px-4">
                                                <div class="fw-semibold text-gray-500">Reason for rejection</div>
                                                <span class="fs-6 text-gray-700 fw-bold">{{ $incidentReport->rejection_reason }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div wire:poll="refresh" class="col-md-6">
            <div class="card card-custom card-stretch h-100">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Activities
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <div class="symbol-group symbol-hover flex-nowrap">
                            @foreach ($users as $key => $user)
                            @php
                            $colors = ['primary', 'warning', 'danger', 'info'];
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
                            @if ($usersCount > 4)
                            <a wire:click="$dispatch('openModal', { component: 'incident-report.activity.activity-users', arguments: { incidentReportId: {{ $incidentReport->id }}} })" class="symbol symbol-35px symbol-circle">
                                <span class="symbol-label bg-dark text-gray-300 fs-8 fw-bold">+{{ $usersCount - $users->count() }}</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
    
                <div class="card-body pb-5 position-relative" id="kt_drawer_chat_messenger_body">
                    <div class="overflow-y-auto me-n5 pe-5 d-flex flex-column-reverse position-absolute" style="top: 20px; left: 20px; right: 20px; bottom: 20px">
                        @if($incidentReportActivities->isNotEmpty())
                            @foreach ($incidentReportActivities as $incidentReportActivity)
                                @if ($incidentReportActivity->user_id == auth()->user()->id)
                                    <div class="d-flex justify-content-end mb-8 mt-2">
                                        <div class="d-flex flex-column align-items-end">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="me-3">
                                                    <span class="text-muted fs-7 mb-1">{{ $incidentReportActivity->created_at->diffForHumans() }}</span>
                                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>
                                                </div>
                                                @if ($incidentReportActivity->user->profile_photo_path)
                                                    <div class="symbol  symbol-35px symbol-circle ">
                                                        <img alt="Pic" src="{{ $incidentReportActivity->user->profile_photo_path }}" style="object-fit: cover">
                                                    </div>
                                                @else
                                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $incidentReportActivity->user->name }}">
                                                        <img alt="Pic" src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/" style="object-fit: cover">
                                                    </div>
                                                @endif
                                            </div>
    
                                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                                {{ $incidentReportActivity->message }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="d-flex justify-content-start mb-8 mt-2">
                                        <div class="d-flex flex-column align-items-start">
                                            <div class="d-flex align-items-center mb-2">
                                                @if ($incidentReportActivity->user->profile_photo_path)
                                                    <div class="symbol  symbol-35px symbol-circle ">
                                                        <img alt="Pic" src="{{ $incidentReportActivity->user->profile_photo_path }}" style="object-fit: cover">
                                                    </div>
                                                @else
                                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $incidentReportActivity->user->name }}">
                                                        <img alt="Pic" src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/" style="object-fit: cover">
                                                    </div>
                                                @endif
                                                <div class="ms-3">
                                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">{{ $incidentReportActivity->user->name }}</a>
                                                    <span class="text-muted fs-7 mb-1">{{ $incidentReportActivity->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
    
                                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                                {{ $incidentReportActivity->message }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ki-duotone ki-delete-folder fs-5x">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <span class="text-muted fs-7 mb-1">There are currently no activities for this report.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
    
                <div class="card-footer d-flex align-items-center">
                    <input wire:model.live.debounce.250ms="activity" type="text" class="form-control form-control-solid me-3" placeholder="Write something...">
                    <div class="d-flex justify-content-end">
                        <button wire:click="send" class="btn btn-primary" @if (!$activity) disabled @endif type="button" data-kt-element="send">
                            <span class="indicator-label" wire:loading.remove wire:target="send">Send</span>
                            <span class="indicator-progress" wire:loading wire:target="send">
                                <div class="d-flex flex-nowrap align-items-center">
                                    <span class="spinner-border spinner-border-sm align-middle me-2"></span>
                                    <span>Sending...</span>
                                </div>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card card-custom mt-6">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Location of {{ $incidentReport->report_type == App\Enums\ReportType::INCIDENT_REPORT ? 'Incident' : 'Sensor' }}
                        </h3>
                    </div>
                </div>
                <div class="card-body">
                    @livewire('maps.one-pinned-map', ['modelId' => $incidentReport->id, 'modelType' => get_class($incidentReport)])
                </div>
            </div>
        </div>
    </div>
</div>
