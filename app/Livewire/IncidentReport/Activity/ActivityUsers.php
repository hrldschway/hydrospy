<?php

namespace App\Livewire\IncidentReport\Activity;

use App\Models\IncidentReport;
use App\Models\IncidentReportActivity;
use App\Models\User;
use LivewireUI\Modal\ModalComponent;

class ActivityUsers extends ModalComponent
{
    public $incidentReport;

    public function mount($incidentReportId)
    {
        $this->incidentReport = IncidentReport::find($incidentReportId);
    }

    public function refresh()
    {
        $this->getUsers();
    }

    public function getUsers()
    {
        $userIds = IncidentReportActivity::select('user_id')
            ->where('incident_report_id', $this->incidentReport->id)
            ->distinct()
            ->pluck('user_id');

        return User::whereIn('id', $userIds)->orderByDesc('id');
    }

    public function render()
    {
        $users = $this->getUsers()->get();

        return view('livewire.incident-report.activity.activity-users', 
            compact('users'));
    }
}
