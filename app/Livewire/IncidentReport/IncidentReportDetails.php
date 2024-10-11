<?php

namespace App\Livewire\IncidentReport;

use App\Models\IncidentReport;
use App\Models\IncidentReportActivity;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class IncidentReportDetails extends Component
{
    use LivewireAlert;

    public $incidentReport;
    public $activity;

    protected function rules()
    {
        return [
            'activity' => ['bail', 'required']
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($incidentReportId)
    {
        $this->incidentReport = IncidentReport::find($incidentReportId);
    }

    public function send()
    {
        $this->validate();

        $incidentReportActivity = new IncidentReportActivity();
        $incidentReportActivity->user_id = auth()->user()->id;
        $incidentReportActivity->incident_report_id = $this->incidentReport->id;
        $incidentReportActivity->message = $this->activity;
        $incidentReportActivity->save();

        $this->dispatch('refresh');
        $this->activity = null;
    }

    public function refresh()
    {
        $this->getIncidentReportActivities();
        $this->getUsers();
    }

    public function getIncidentReportActivities()
    {
        return IncidentReportActivity::where('incident_report_id', $this->incidentReport->id)
        ->orderByDesc('created_at');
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
        $incidentReportActivities = $this->getIncidentReportActivities()->get();
        $users = $this->getUsers()->take(4)->get();
        $usersCount = $this->getUsers()->count();

        return view('livewire.incident-report.incident-report-details', 
            compact(
                'incidentReportActivities',
                'users',
                'usersCount'
            )
        );
    }
}
