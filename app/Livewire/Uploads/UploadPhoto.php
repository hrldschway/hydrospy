<?php

namespace App\Livewire\Uploads;

use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\Image;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use PhpParser\Node\Stmt\TryCatch;

class UploadPhoto extends Component
{
    use LivewireAlert;

    public ?string $uploadCarePublicKey;
    public $fileId, $fileType;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $buttonLabel, $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        try {
            DB::beginTransaction();
            $file = new File([
                'user_id' => auth()->user()->id,
                'file_id' => $this->fileId,
                'file_type' => $this->fileType,
                'source_id' => $this->sourceId,
                'source_type' => $this->sourceClass,
                'name' => Arr::get($fileInfo, 'name'),
                'url' => Arr::get($fileInfo, 'cdnUrl'),
                'size' => Arr::get($fileInfo, 'size'),
                'data' => json_encode($fileInfo)
            ]);
            $file->save();
            DB::commit();
    
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The image was successfully uploaded.',
            ]);
    
            if ($this->parentLivewireComponent && $this->parentListener) {
                $this->dispatch('refresh');
                $this->emitTo($this->parentLivewireComponent, $this->parentListener);
            } else {
                $this->dispatch('refresh');
                $this->emitUp('refresh');
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function mount(int $fileId, string $fileType, ?int $sourceId = null, ?string $sourceClass = null, ?string $parentLivewireComponent = null, ?string $parentListener = null, ?string $buttonLabel = null)
    {
        $this->uploadCarePublicKey = env('UPLOADCARE_PUBLIC_KEY');
        $this->fileId = $fileId;
        $this->fileType = $fileType;
        $this->sourceId = $sourceId;
        $this->sourceClass = $sourceClass;
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename($fileType)) . ' File';
        $this->buttonLabel = $buttonLabel ?? 'Choose a file';
    }

    public function render()
    {
        return view('livewire.uploads.upload-photo');
    }
}
