@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="New Product" icon="cube"
        :breadcrumbs="[['label' => 'Products', 'route' => 'admin.products.index'], ['label' => 'New Product']]"
    />

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.products._form')

        <div class="mt-6 flex items-center justify-end gap-3">
            <x-button :href="route('admin.products.index')" variant="secondary">Cancel</x-button>
            <x-button type="submit" variant="dark">Create Product</x-button>
        </div>
    </form>
@endsection
