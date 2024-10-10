<?php

namespace App\Livewire\IncidentReport\ReportType;

use App\Livewire\IncidentReport\IncidentReportDetails;
use App\Models\ReportType;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ReportTypeFormModal extends ModalComponent
{
    use LivewireAlert;

    public $reportType;
    public $name;
  
    protected function rules()
    {
        return [
            'name' => ['bail', 'required', Rule::unique('report_types', 'name')
            ->ignore($this->reportType->id ?? null)]
        ];
    }
  
    public function mount($reportTypeId = null)
    {
        $this->reportType = ReportType::findOrNew($reportTypeId);
        if ($this->reportType->id) {
            $this->name = $this->reportType->name;
        }
    }
  
    public function save()
    {
        $this->validate();
        
        $this->reportType->id ? 
            'Report type was successfully updated.' :
            'Report type was successfully created.';

        $this->reportType->name = $this->name;
        $this->reportType->save();
    
        $this->dispatch('refreshDatatable')->to(ReportTypeDatatable::class);
    
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The incident report was successfully rejected.',
        ]);
    }

    public function render()
    {
        return view('livewire.incident-report.report-type.report-type-form-modal');
    }
}
