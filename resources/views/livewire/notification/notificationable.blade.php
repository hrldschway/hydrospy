<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ Str::title(Str::plural(class_basename($modelClass))) }}
            </h3>
        </div>

        <div class="card-toolbar">
            @if ($hasRelatedModel)
                <button
                    wire:click="$dispatch('openModal', { component: 'components.attach-many', arguments: { 
                    parentModel: {{ $notification->id }}, parentModelBasename: '{{ class_basename($notification) }}', 
                    relatedModelBasename: '{{ class_basename($modelClass) }}', itemsSelectRoute: '{{ Str::plural(Str::lower(class_basename($modelClass))) . '.select' }}'
                  } })"
                    class="btn btn-sm text-center btn-primary" type="button">
                    Attach {{ class_basename($modelClass) }}
                </button>
            @endif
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
                    @if (class_basename($modelClass) == 'User')
                        <i class="fa-duotone fa-solid fa-user fs-5x"></i>
                    @else
                        <i class="fa-duotone fa-solid fa-tower-broadcast fs-5x"></i>
                    @endif
                </span>
                <div class="text-center">
                    <h4 class="lead">
                        No {{ class_basename($modelClass) }} Associated with this Notification
                    </h4>
                    <p>
                        {{ Str::title(class_basename($modelClass)) }} you want to send
                        notification will appear here. Make sure to add one.
                    </p>
                </div>
                <div class="text-center">
                    <button
                        wire:click="$dispatch('openModal', { component: 'components.attach-many', arguments: { 
                        parentModel: {{ $notification->id }}, parentModelBasename: '{{ class_basename($notification) }}', 
                        relatedModelBasename: '{{ class_basename($modelClass) }}', itemsSelectRoute: '{{ Str::plural(Str::lower(class_basename($modelClass))) . '.select' }}'
                      } })"
                        class="btn btn-sm text-center btn-primary" type="button">
                        Attach {{ class_basename($modelClass) }}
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
