<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($card->id)
                Update
            @else
                Create
            @endif
            Card
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1"></span><span class="path2"></span></i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" wire:submit.prevent="save">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Title
                        </label>
                        <div class="input-group">
                            <input wire:model="title" type="text" placeholder="Enter title"
                                class="form-control @if ($errors->has('title')) is-invalid @endif"
                                aria-label="Title" />
                        </div>
                        @error('title')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Content
                        </label>
                        <div class="input-group">
                            <textarea wire:model.blur="content" placeholder="Enter content" rows="7"
                                class="form-control @if ($errors->has('content')) is-invalid @endif" aria-label="With textarea"></textarea>
                        </div>
                        @error('content')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Order
                        </label>
                        <div class="input-group">
                            <input wire:model="order" type="number" placeholder="Enter order"
                                class="form-control @if ($errors->has('order')) is-invalid @endif"
                                aria-label="order" />
                        </div>
                        @error('order')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Type
                        </label>
                        <div class="input-group">
                            <select wire:model="type" class="form-control @if ($errors->has('type')) is-invalid @endif" id="type-select">
                                <option value="">Select a type</option>
                                @foreach($cardTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('type')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="text-end pt-5">
                <button type="reset" class="btn btn-light me-3" aria-label="Close" wire:loading.attr="disabled">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label" wire:loading.remove wire:target="save">Save</span>
                    <span class="indicator-progress" wire:loading wire:target="save">
                        Saving...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
