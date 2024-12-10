<div>
    <div class="table-responsive">
        <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
            <thead>
                <th class="text-uppercase fw-bold text-muted">
                    Date & Time
                </th>
                <th class="text-uppercase fw-bold text-muted">
                    Data
                </th>
            </thead>
            <tbody>  
                @foreach ($sensorLogs as $sensorLog)
                    <tr>
                        <td class="text-nowrap align-top">
                            {{ date('F j, Y h:i:s A', strtotime($sensorLog->created_at)) }}    
                        </td>    
                        <td>
                            <div class="sensor-log">
                                {{ $sensorLog->message }}  
                            </div>
                        </td>  
                    </tr>
                @endforeach                
            </tbody>
        </table>
    </div> 
    <style>
        .sensor-log {
            word-wrap: break-word;     
            word-break: break-word;    
            overflow-wrap: break-word; 
            overflow-x: auto;
            width: 100%;        
        }
    </style>
</div> 
