<x-default-layout>
    @section('title')
        Users
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('user-management.users.index') }}
    @endsection

    @livewire('user.user-list', key('user-datatable'))
</x-default-layout>
