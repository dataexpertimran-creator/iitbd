<?php

namespace App\Http\Controllers;

use App\Models\TopUp;
use App\Models\Reseller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TopUpController extends Controller
{
    public function create(): View
    {
        $resellers = Reseller::where('status', 'Active')->get();
        return view('topups.create', compact('resellers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reseller_id' => 'required|exists:resellers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_received' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'remark' => 'nullable|string',
        ]);

        $validated['status'] = 'Completed';
        $validated['payment_date'] = now();

        TopUp::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Top up created successfully.');
    }
}