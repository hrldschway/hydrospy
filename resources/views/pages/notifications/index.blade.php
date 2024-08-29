<x-default-layout>
    @section('title')
        Notifications
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('notification.index') }}
    @endsection

    @livewire('notification.notification-list', key('notification-list'))
</x-default-layout>
