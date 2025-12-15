<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): Response
    {
        $stats = [
            'totalOrders' => 0,
            'totalCustomers' => 0,
            'totalRevenue' => 0,
            'totalProducts' => 0,
        ];

        $recentOrders = [];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }
}
