<div class="h-100" wire:poll="refresh">
    <div class="h-100 d-flex flex-column justify-content-between">
        <div class="d-flex flex-column">
            <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ formattedNumber($totalSituationalReports) }}</span>
            <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Situational Reports (Last 7 Days)</span>
        </div>
        <div class="d-flex flex-column">
            <div class="d-flex align-items-center">
                <span class="fs-6 fw-bolder text-white d-block mb-2">Total Incident Reports: &nbsp;</span>
                <span class="fs-6 fw-bolder text-white d-block mb-2">{{ formattedNumber($totalIncidentReports) }}</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="fs-6 fw-bolder text-white d-block mb-2">Total Weather Reports: &nbsp;</span>
                <span class="fs-6 fw-bolder text-white d-block mb-2">{{ formattedNumber($totalWeatherReports) }}</span>
            </div>
        </div>
    </div>
</div>
