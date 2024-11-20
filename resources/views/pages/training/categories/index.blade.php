<x-default-layout>
    @section('title')
        Categories
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.categories') }}
    @endsection

    @livewire('training.category.category-list')
</x-default-layout>
