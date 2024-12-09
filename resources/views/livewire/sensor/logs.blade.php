<div>
    <div class="table-responsive">
        <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
            <thead>
                <th class="text-uppercase fw-bold text-muted">
                    Date
                </th>
                <th class="text-uppercase fw-bold text-muted">
                    Data
                </th>
            </thead>
            <tbody>  
                @foreach ($sensorLogs as $sensorLog)
                    <tr>
                        <td class="text-nowrap">
                            {{ date('F j, Y h:i:s A', strtotime($sensorLog->created_at)) }}    
                        </td>    
                        <td>
                            {{ $sensorLog->message }}    
                        </td>  
                    </tr>
                @endforeach                
            </tbody>
        </table>
    </div> 
</div> 
