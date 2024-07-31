<x-default-layout>
    @section('title')
        Nottification Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('notification.show', $notification) }}
    @endsection

    @livewire('notification.notification-details', ['notificationId' => $notification->id], key('notification-details'))

    <div class="container-fluid px-0">
        <div class="row no-gutters justify-content-between">
            <div class="col-sm-6 pr-sm-2">
                @livewire(
                    'notification.notificationable',
                    [
                        'notificationId' => $notification->id,
                        'modelClass' => App\Models\User::class,
                        'label' => 'name',
                    ],
                    key('notificationable-notification-user')
                )
            </div>
            <div class="col-sm-6">
                @livewire(
                    'notification.notificationable',
                    [
                        'notificationId' => $notification->id,
                        'modelClass' => App\Models\Sensor::class,
                        'label' => 'code',
                    ],
                    key('notificationable-notification-sensor')
                )
            </div>
        </div>
    </div>
</x-default-layout>
