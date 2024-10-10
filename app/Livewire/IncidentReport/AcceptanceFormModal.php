<?php

namespace App\Livewire\IncidentReport;

use App\Enums\IncidentReportStatus;
use App\Models\IncidentReport;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AcceptanceFormModal extends ModalComponent
{
    use LivewireAlert;

    public $incidentReport;
    public $selectedReportType;

    protected function rules()
    {
        return [
            'selectedReportType' => ['bail', 'required']
        ];
    }

    public function mount($incidentReportId)
    {
        $this->incidentReport = IncidentReport::find($incidentReportId);
    }

    public function save()
    {
        $this->validate();
        
        $this->incidentReport->report_type_id = $this->selectedReportType;
        $this->incidentReport->status = IncidentReportStatus::ACCEPTED;
        $this->incidentReport->save();
    
        $this->dispatch('refresh')->to(IncidentReportDetails::class);
    
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The incident report was successfully accepted.',
        ]);

    }

    public function render()
    {
        return view('livewire.incident-report.acceptance-form-modal');
    }
}
