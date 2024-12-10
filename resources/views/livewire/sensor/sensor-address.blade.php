<div>
    @php
        $sensor = App\Models\Sensor::find($sensor->id);
    @endphp
    {{ $sensor->address }}
</div>
