@extends('layouts.admin')

@section('content')
    <x-admin.page-header
        title="Edit Product" icon="cube"
        :breadcrumbs="[['label' => 'Products', 'route' => 'admin.products.index'], ['label' => $product->name]]"
    />

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.products._form')

        <div class="mt-6 flex items-center justify-end gap-3">
            <x-button :href="route('admin.products.index')" variant="secondary">Cancel</x-button>
            <x-button type="submit" variant="dark">Update Product</x-button>
        </div>
    </form>
@endsection
