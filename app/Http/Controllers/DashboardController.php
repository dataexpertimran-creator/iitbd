<?php

namespace App\Http\Controllers;

use App\Models\Reseller;
use App\Models\TopUp;
use App\Models\Commission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalResellers = Reseller::count();
        $totalInvoices = TopUp::count();
        $totalCommission = Commission::where('status', 'Approved')->sum('amount');
        $totalCollected = TopUp::where('status', 'Completed')->sum('payment_received');

        $resellers = Reseller::with('topUps', 'commissions')
            ->withCount('topUps')
            ->get();

        $recentTopUps = TopUp::latest()->take(10)->get();

        return view('dashboard.index', [
            'totalResellers' => $totalResellers,
            'totalInvoices' => $totalInvoices,
            'totalCommission' => $totalCommission,
            'totalCollected' => $totalCollected,
            'resellers' => $resellers,
            'recentTopUps' => $recentTopUps,
        ]);
    }
}