<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(): View
    {
        return view('account.addresses.index', ['addresses' => auth()->user()->addresses]);
    }

    public function create(): View
    {
        return view('account.addresses.create');
    }

    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $data = $request->safe()->all();
        $data['is_default'] = $request->boolean('is_default');

        auth()->user()->addresses()->create($data);

        return redirect()->route('account.addresses.index');
    }

    public function edit(Address $address): View
    {
        abort_unless($address->user_id === auth()->id(), 404);

        return view('account.addresses.edit', ['address' => $address]);
    }

    public function update(UpdateAddressRequest $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 404);

        $data = $request->safe()->all();
        $data['is_default'] = $request->boolean('is_default');

        $address->update($data);

        return redirect()->route('account.addresses.index');
    }

    public function destroy(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 404);

        $address->delete();

        return redirect()->route('account.addresses.index');
    }
}
