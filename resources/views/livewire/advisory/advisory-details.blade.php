<div class="card card-custom mb-4">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Advisory Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-rounded table-flush">
                <tbody>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Title
                        </td>
                        <td>
                            {{ $advisory->title }}
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Details
                        </td>
                        <td>
                            {{ $advisory->details }}
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Date Published
                        </td>
                        <td>
                            {{ date('F j, Y', strtotime($advisory->date_published)) }}
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Is Visible?
                        </td>
                        <td>
                            @if ($advisory->is_visible)
                                <i wire:click="uncheck({{ $advisory->id }})" data-title="Turn off visibility" data-toggle="tooltip"
                                    class="ki-duotone ki-check-square cursor-pointer fs-2x text-success">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            @else
                                <i wire:click="check({{ $advisory->id }})" data-title="Turn on visibility" data-toggle="tooltip" 
                                    class="ki-duotone ki-cross-square cursor-pointer fs-2x text-danger">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
