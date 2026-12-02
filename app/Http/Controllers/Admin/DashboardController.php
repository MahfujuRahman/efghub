<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Placeholder overview. The real dashboard cards (customers, applications,
     * deposits, unmatched transactions) are built in Phase 11 (SPEC §13.A).
     */
    public function index(): View
    {
        return view('admin.dashboard.index', ['title' => __('Dashboard')]);
    }
}
