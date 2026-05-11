<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = Address::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('profile.addresses.index', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:80'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:32'],
            'country' => ['required', 'string', 'size:2'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['country'] = strtoupper($data['country']);
        $data['is_default'] = (bool) ($data['is_default'] ?? false);

        if ($data['is_default']) {
            Address::query()->where('user_id', $request->user()->id)->update(['is_default' => false]);
        }

        Address::create($data);

        return redirect()->route('profile.addresses.index')->with('status', __('Address saved.'));
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:80'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:32'],
            'country' => ['required', 'string', 'size:2'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $data['country'] = strtoupper($data['country']);
        $data['is_default'] = (bool) ($data['is_default'] ?? false);

        if ($data['is_default']) {
            Address::query()->where('user_id', $request->user()->id)->whereKeyNot($address->id)->update(['is_default' => false]);
        }

        $address->update($data);

        return redirect()->route('profile.addresses.index')->with('status', __('Address updated.'));
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        $address->delete();

        return redirect()->route('profile.addresses.index')->with('status', __('Address removed.'));
    }
}

