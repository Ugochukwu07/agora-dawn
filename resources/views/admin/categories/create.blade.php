@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="New Category" icon="tag"
        :breadcrumbs="[['label' => 'Categories', 'route' => 'admin.categories.index'], ['label' => 'New Category']]"
    />

    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.categories._form')

        <div class="mt-6 flex items-center justify-end gap-3">
            <x-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-button>
            <x-button type="submit" variant="dark">Create Category</x-button>
        </div>
    </form>
@endsection
