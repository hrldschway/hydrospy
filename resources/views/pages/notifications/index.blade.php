<x-default-layout>
    @section('title')
        Notifications
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('notification.index') }}
    @endsection

    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-notification-table-filter="search"
                        class="form-control form-control-solid w-250px ps-13" placeholder="Search notification"
                        id="mySearchInput" />
                </div>
            </div>

            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <button
                        onclick="Livewire.dispatch('openModal', { component: 'notification.notification-form-modal' })"
                        class="btn btn-light-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add Notification
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body py-4">
            <div class="table-responsive">
                {{ $dataTable->table() }}
            </div>
        </div>
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            document.getElementById('mySearchInput').addEventListener('keyup', function() {
                window.LaravelDataTables['notifications-table'].search(this.value).draw();
            });
            document.addEventListener('notification-saved', function() {
                window.LaravelDataTables['notifications-table'].ajax.reload();
            });
            $('#kt_modal_add_notification').on('hidden.bs.modal', function() {
                Livewire.dispatch('new_notification');
            });
        </script>
    @endpush
</x-default-layout>
