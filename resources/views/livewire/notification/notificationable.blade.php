<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ Str::title(Str::plural(class_basename($modelClass))) }}
            </h3>
        </div>
        <div class="card-toolbar">
            {{-- <button wire:click="$emit('openModal', 'item.sizes.form', {&quot;itemId&quot;:7239})"
                      class="btn btn-sm btn-primary">
                      Attach Size
                  </button>

                  <a wire:click="$emit('openModal', 'item.forms.update', {&quot;itemId&quot;:7239})"
                      class="btn btn-sm btn-primary font-weight-bolder ml-2 cursor-pointer">
                      <i class="icon-md la la-pencil" text-success="" mr-5=""></i>
                  </a> --}}
        </div>
    </div>

    <div class="card-body">

        <ul class="list-group list-group-flush">
            @foreach ($notificationables as $notificationable)
                <li class="list-group-item">
                    <a class="text-muted text-hover-primary"
                        href="{{ route(Str::lower(Str::plural(class_basename($modelClass))) . '.show', $notificationable) }}">
                        {{ $notificationable->{$label} }}
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($notificationables->isEmpty())
            <div class="d-flex flex-column justify-content-center gap-5">
                <span class="text-center">
                    <i class="fa-duotone fa-solid fa-user fs-5x"></i>
                </span>
                <div class="text-center">
                    <h4 class="lead">No {{ class_basename($modelClass) }} Associated with this Notification</h4>
                    <p>
                        {{ Str::title(class_basename($modelClass)) }} you want to send
                        notification will appear here. Make sure to add one.
                    </p>
                </div>
                <div class="text-center">
                    <button class="btn btn-sm text-center btn-primary" type="button">
                        Add
                    </button>
                </div>
            </div>
        @endif

        @if (method_exists($notificationables, 'links'))
            <div class="d-flex justify-content-center">
                {{ $notificationables->links() }}
            </div>
        @endif
    </div>
</div>
