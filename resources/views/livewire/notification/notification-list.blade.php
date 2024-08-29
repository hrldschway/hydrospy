<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Notifications
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'notification.notification-form-modal' })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Notification
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('notification.notification-datatable', key('notifications-datatable'))
    </div>
</div>
