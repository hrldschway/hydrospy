<div wire:poll="refresh">
    @if($sensorLog)
        <div class="flood">
            @switch($sensorLog->water_level)
                @case(1)
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-primary">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @case(2)
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-white bg-primary">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-primary">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @case(3)
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @case(4)
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-warning">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @case(5)
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @case(6)
                    <div class="flood-container">
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-white bg-danger">
                            LEVEL 1
                        </div>
                    </div>
                    @break
                @default
                    <div class="flood-container">
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 6
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 5
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 4
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 3
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 2
                        </div>
                        <div class="flood-container-level text-dark bg-secondary">
                            LEVEL 1
                        </div>
                    </div>       
            @endswitch
        </div>
    @endif
    {{-- <div class="row mb-6">
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsOne->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsTwo->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsThree->render() !!}
            </div>
        </div>
    </div>
    <div class="row mb-6">
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsFour->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsFive->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $fewsSix->render() !!}
            </div>
        </div>
    </div> --}}

    <style>
        .flood {
            min-width: 400px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
        }
        
        .flood-title {
            font-size: 20px;
            font-weight: 600;
            color: #2e2f2e;
        }
        
        .flood-container {
            width: 50%;
            border: 5px solid #acacac;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            row-gap: 5px;
            padding: 5px;
        }
        
        .flood-container-level {
            min-height: 75px;
            width: 100%;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
        }
    </style>
</div>
