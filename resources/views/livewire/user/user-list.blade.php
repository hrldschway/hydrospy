<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Users
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                @if(auth()->user()->hasAnyRole(['Super Admin']))
                    <button onclick="Livewire.dispatch('openModal', { component: 'user.form' })"
                        class="btn btn-light-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add User
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('user.user-datatable', key('users-datatable'))
    </div>
</div>
