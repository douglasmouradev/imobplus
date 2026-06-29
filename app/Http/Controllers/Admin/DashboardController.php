<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\PlatformMetrics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(PlatformMetrics $metrics): View
    {
        return view('admin.dashboard', [
            'metrics' => $metrics->snapshot(),
            'recentes' => $metrics->recentImobiliarias(),
            'distribuicaoPlanos' => $metrics->distribuicaoPlanos(),
            'activationFunnel' => $metrics->activationFunnel(),
        ]);
    }
}
