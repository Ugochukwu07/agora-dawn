<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Basic Information</h2>

            <x-forms.input type="text" name="name" label="Name" value="{{ old('name', $category->name ?? '') }}" required autofocus />

            <x-forms.rich-text name="description" label="Description" class="mt-4">{{ old('description', $category->description ?? '') }}</x-forms.rich-text>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Image</h2>

            <x-forms.dropzone
                name="image" :multiple="false"
                :existing="(! empty($category) && $category->imageUrl()) ? collect([['url' => $category->imageUrl(), 'alt' => $category->name]]) : null"
            />
        </div>

        <div class="rounded-card border border-border bg-surface p-6 shadow-subtle">
            <h2 class="mb-4 text-h4 font-bold tracking-heading text-ink">Status</h2>

            <x-forms.checkbox name="is_active" label="Active" value="1" :checked="old('is_active', $category->is_active ?? true)" />
        </div>
    </div>
</div>
