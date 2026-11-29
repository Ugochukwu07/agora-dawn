<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = User::query()
            ->with('roles')
            ->withCount('orders')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->whereHas(
                'roles',
                fn ($query) => $query->where('name', $request->string('role'))
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $request->string('search')->toString(),
            'role' => $request->string('role')->toString(),
        ]);
    }

    public function show(User $user): View
    {
        $user->load('addresses');

        return view('admin.customers.show', [
            'customer' => $user,
            'orders' => $user->orders()->latest()->paginate(10),
        ]);
    }

    public function toggleAdmin(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['role' => 'You cannot change your own admin status.']);
        }

        if ($user->hasRole('admin')) {
            $user->removeRole('admin');
        } else {
            $user->assignRole('admin');
        }

        return back()->with('status', 'Customer role updated.');
    }
}
