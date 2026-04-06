<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Services\Invoices\ProviderInvoice;
class DashboardController extends Controller
{
    public function index()
    {
        session(['view' => 'dashboard']);
        session(['user' => User::with('role')->find(Auth::user()->id)]);
        $ProviderInvoiceService = (new ProviderInvoice())->getSincronizationMetrics();
        $ProviderInvoiceTotals = (new ProviderInvoice())->getTotalSincronizationMetrics();
        return view('dashboard/dashboard',["dataChart"=>$ProviderInvoiceService, "dataChartTotals"=>$ProviderInvoiceTotals]);
    }
}
