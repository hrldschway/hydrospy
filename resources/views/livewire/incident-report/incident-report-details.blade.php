<div>
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Incident Report Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if($incidentReport->status == App\Enums\IncidentReportStatus::IN_PROGRESS)
                            <button wire:click="$dispatch('openModal', { component: 'incident-report.rejection-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })"
                                class="btn btn-sm btn-danger mr-2">
                                Reject
                            </button>
                            <button wire:click="$dispatch('openModal', { component: 'incident-report.acceptance-form-modal', arguments: { incidentReportId: {{ $incidentReport->id }}} })"
                                class="btn btn-sm btn-primary">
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
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Reported By
                                    </td>
                                    <td>
                                        {{ $incidentReport->user->name }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Report Type
                                    </td>
                                    <td>
                                        @if($incidentReport->reportType)
                                            {{ $incidentReport->reportType->name }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Details
                                    </td>
                                    <td>
                                        {{ $incidentReport->details }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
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
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Address
                                    </td>
                                    <td>
                                        {{ $incidentReport->address }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Date Reported
                                    </td>
                                    <td>
                                        {{ date('F j, Y h:i:s A', strtotime($incidentReport->report_at)) }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Latitude
                                    </td>
                                    <td>
                                        {{ $incidentReport->latitude }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top text-muted" style="width: 25%">
                                        Longitude
                                    </td>
                                    <td>
                                        {{ $incidentReport->longitude }}
                                    </td>
                                </tr>
                                @if($incidentReport->rejection_reason)
                                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                        <td class="lead align-top text-muted" style="width: 25%">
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
        
        <div class="col-md-6 card card-custom card-stretch">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Activities
                    </h3>
                </div>
            </div>
            <!--end::Card header-->
    
            <!--begin::Card body-->
            <div class="card-body pb-5" id="kt_drawer_chat_messenger_body">
                <!--begin::Messages-->
                <div class="overflow-y-scroll me-n5 pe-5 d-flex flex-column-reverse" style="max-height: 45vh;">
                    <!--begin::Message(in)-->
                    <div class="d-flex justify-content-start mb-10 ">
                        <div class="d-flex flex-column align-items-start">
                            <div class="d-flex align-items-center mb-2">
                                <div class="symbol  symbol-35px symbol-circle ">
                                    <img alt="Pic" src="https://ucarecdn.com/115ff76f-8b05-43ed-8585-00d459b8fa8d/">
                                </div>
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">5 Hours</span>
                                </div>
                            </div>
                            
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                Company BBQ to celebrate the last quater achievements and goals. Food and drinks provided            
                            </div>
                        </div>
                    </div>
                    <!--end::Message(in)-->
                    <!--begin::Message(out)-->
                    <div class="d-flex justify-content-end mb-10 ">
                        <div class="d-flex flex-column align-items-end">
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">4 Hours</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <div class="symbol  symbol-35px symbol-circle ">
                                    <img alt="Pic" src="https://ucarecdn.com/bd3e7adf-b674-4363-bb73-a976c9ac3020/">
                                </div>              
                            </div>
                            
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">
                                Most purchased Business courses during this sale!            
                            </div>
                        </div>
                    </div>
                    <!--end::Message(out)-->
                    
                    <!--begin::Message(in)-->
                    <div class="d-flex justify-content-start mb-10 ">
                        <div class="d-flex flex-column align-items-start">
                            <div class="d-flex align-items-center mb-2">
                                <div class="symbol symbol-35px symbol-circle ">
                                    <img alt="Pic" src="https://ucarecdn.com/115ff76f-8b05-43ed-8585-00d459b8fa8d/">
                                </div>
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">5 Hours</span>
                                </div>
                            </div>
                            
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                Company BBQ to celebrate the last quater achievements and goals. Food and drinks provided            
                            </div>
                        </div>
                    </div>
                    <!--end::Message(in)-->
                </div>
                <!--end::Messages-->
            </div>
            <!--end::Card body-->
    
            <div class="card-footer d-flex align-items-center">
                <input type="text" class="form-control form-control-solid me-3" placeholder="Write something...">

                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary" type="button" data-kt-element="send">
                        Send
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>