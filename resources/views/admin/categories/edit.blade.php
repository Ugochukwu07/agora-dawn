@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Edit Category" icon="tag"
        :breadcrumbs="[['label' => 'Categories', 'route' => 'admin.categories.index'], ['label' => $category->name]]"
    />

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.categories._form')

        <div class="mt-6 flex items-center justify-end gap-3">
            <x-button :href="route('admin.categories.index')" variant="secondary">Cancel</x-button>
            <x-button type="submit" variant="dark">Update Category</x-button>
        </div>
    </form>
@endsection
