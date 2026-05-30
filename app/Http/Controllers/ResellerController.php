<?php

namespace App\Http\Controllers;

use App\Models\Reseller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ResellerController extends Controller
{
    public function index(): View
    {
        $resellers = Reseller::paginate(15);
        return view('resellers.index', compact('resellers'));
    }

    public function create(): View
    {
        $users = User::all();
        return view('resellers.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|unique:resellers',
            'name' => 'required|string',
            'email' => 'required|email|unique:resellers',
            'phone' => 'required|string',
            'opening_balance' => 'nullable|numeric',
            'commission_percentage' => 'nullable|numeric',
            'primary_user_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive,Suspended',
        ]);

        Reseller::create($validated);

        return redirect()->route('resellers.index')
            ->with('success', 'Reseller created successfully.');
    }

    public function edit(Reseller $reseller): View
    {
        $users = User::all();
        return view('resellers.edit', compact('reseller', 'users'));
    }

    public function update(Request $request, Reseller $reseller): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|unique:resellers,code,' . $reseller->id,
            'name' => 'required|string',
            'email' => 'required|email|unique:resellers,email,' . $reseller->id,
            'phone' => 'required|string',
            'opening_balance' => 'nullable|numeric',
            'commission_percentage' => 'nullable|numeric',
            'primary_user_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive,Suspended',
        ]);

        $reseller->update($validated);

        return redirect()->route('resellers.index')
            ->with('success', 'Reseller updated successfully.');
    }
}