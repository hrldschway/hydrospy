<div>
    <div class="row">
        <div class="col-md-6 mb-6">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Incident Report Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if($incidentReport->status == App\Enums\IncidentReportStatus::IN_PROGRESS)
                        <button wire:click="$dispatch('openModal', { component: 'incident-report.rejection-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })" class="btn btn-sm btn-danger mr-2">
                            Reject
                        </button>
                        <button wire:click="$dispatch('openModal', { component: 'incident-report.acceptance-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })" class="btn btn-sm btn-primary">
                            Accept
                        </button>
                        @endif
                    </div>
                </div>

                <div class="card-body pt-5">
                    <div class="table-responsive">
                        <table class="table table-rounded table-flush">
                            <tbody>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Reported By
                                    </td>
                                    <td>
                                        {{ $incidentReport->user->name }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Report Type
                                    </td>
                                    <td>
                                        @if($incidentReport->reportType)
                                        {{ $incidentReport->reportType->name }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Details
                                    </td>
                                    <td>
                                        {{ $incidentReport->details }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Status
                                    </td>
                                    <td>
                                        @switch($incidentReport->status)
                                        @case(App\Enums\IncidentReportStatus::IN_PROGRESS)
                                        <span class="badge badge-light-warning text-uppercase">In Progress</span>
                                        @break
                                        @case(App\Enums\IncidentReportStatus::ACCEPTED)
                                        <span class="badge badge-light-success text-uppercase">Accepted</span>
                                        @break
                                        @case(App\Enums\IncidentReportStatus::REJECTED)
                                        <span class="badge badge-light-danger text-uppercase">Rejected</span>
                                        @break
                                        @endswitch
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Address
                                    </td>
                                    <td>
                                        {{ $incidentReport->address }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Date Reported
                                    </td>
                                    <td>
                                        {{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Latitude
                                    </td>
                                    <td>
                                        {{ $incidentReport->latitude }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Longitude
                                    </td>
                                    <td>
                                        {{ $incidentReport->longitude }}
                                    </td>
                                </tr>
                                @if($incidentReport->rejection_reason)
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 30%">
                                        Rejection Reason
                                    </td>
                                    <td>
                                        {{ $incidentReport->rejection_reason }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div wire:poll="refresh" class="col-md-6 card card-custom card-stretch mb-6">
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
                                                <img alt="Pic" src="{{ $incidentReportActivity->user->profile_photo_path }}">
                                            </div>
                                        @else
                                            <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $incidentReportActivity->user->name }}">
                                                <img alt="Pic" src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/">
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
                                                <img alt="Pic" src="{{ $incidentReportActivity->user->profile_photo_path }}">
                                            </div>
                                        @else
                                            <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title="{{ $incidentReportActivity->user->name }}">
                                                <img alt="Pic" src="https://ucarecdn.com/f0929ec7-8474-4f69-aa53-dc91bd645b8f/">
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
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Location of Incident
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
