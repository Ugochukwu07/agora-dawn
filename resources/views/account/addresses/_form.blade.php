<x-forms.input type="text" name="label" label="Label" value="{{ old('label', $address->label ?? '') }}" placeholder="Home, Work, etc." />

<div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
    <x-forms.input type="text" name="first_name" label="First Name" value="{{ old('first_name', $address->first_name ?? '') }}" required />
    <x-forms.input type="text" name="last_name" label="Last Name" value="{{ old('last_name', $address->last_name ?? '') }}" required />
</div>

<x-forms.input type="tel" name="phone" label="Phone" value="{{ old('phone', $address->phone ?? '') }}" required class="mt-4" />

<x-forms.input type="text" name="address_line_1" label="Address Line 1" value="{{ old('address_line_1', $address->address_line_1 ?? '') }}" required class="mt-4" />

<x-forms.input type="text" name="address_line_2" label="Address Line 2" value="{{ old('address_line_2', $address->address_line_2 ?? '') }}" class="mt-4" />

<div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
    <x-forms.input type="text" name="city" label="City" value="{{ old('city', $address->city ?? '') }}" required />
    <x-forms.input type="text" name="state" label="State" value="{{ old('state', $address->state ?? '') }}" required />
    <x-forms.input type="text" name="country" label="Country" value="{{ old('country', $address->country ?? '') }}" required />
    <x-forms.input type="text" name="postal_code" label="Postal Code" value="{{ old('postal_code', $address->postal_code ?? '') }}" />
</div>

<div class="mt-6">
    <x-forms.checkbox name="is_default" label="Set as default address" value="1" :checked="old('is_default', $address->is_default ?? false)" />
</div>
