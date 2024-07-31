<div>
    <div class="row mb-6">
        <div class="col-md-6">
            <div style="width:100%;">
                {!! $ssewsChart->render() !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body mx-auto">
                    <div class="d-flex justify-content-center align-items-center mb-2">
                        @if($waterLevel > 2)
                            <i class="fa-solid fa-triangle-exclamation text-{{ $color }} me-1"></i>
                        @endif
                        <span class="text-dark-75 fw-bold">Water Level:</span>
                        <span class="text-{{ $color }} fw-bolder level ms-1">{{ $waterLevel }}</span>
                    </div>
                    <div class="box level-{{ $waterLevel }} border-muted">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
