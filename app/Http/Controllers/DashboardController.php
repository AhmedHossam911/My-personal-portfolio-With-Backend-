<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\Message;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVisits = Visit::count();
        $todayVisits = Visit::whereDate('created_at', Carbon::today())->count();

        $visitsPerPage = Visit::select('page_url', DB::raw('count(*) as total'))
            ->groupBy('page_url')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Chart data: Visits last 7 days
        $chartData = Visit::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $unreadMessages = Message::where('is_read', false)->count();
        $totalProjects = Project::count();

        return view('dashboard.index', compact(
            'totalVisits',
            'todayVisits',
            'visitsPerPage',
            'chartData',
            'unreadMessages',
            'totalProjects'
        ));
    }
}
