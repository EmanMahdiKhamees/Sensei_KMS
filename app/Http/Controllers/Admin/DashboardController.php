<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Counters =====
        $articlesCount   = Article::count();
        $publishedCount  = Article::where('status', 'published')->count();
        $pendingCount    = Article::where('status', 'pending')->count();
        $categoriesCount = Category::count();
        $usersCount      = User::count();

        // ===== Helper function (12 months array) =====
        $buildSparkline = function ($queryResult) {
            $data = [];
            for ($i = 11; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i)->month;
                $data[] = $queryResult[$month] ?? 0;
            }
            return $data;
        };

        // ===== Sparkline 1: Published Articles =====
        $publishedPerMonth = Article::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('status', 'published')
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $sparklinePublished = $buildSparkline($publishedPerMonth);

        // ===== Sparkline 2: All Articles =====
        $articlesPerMonth = Article::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $sparklineArticles = $buildSparkline($articlesPerMonth);

        // ===== Sparkline 3: Users =====
        $usersPerMonth = User::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $sparklineUsers = $buildSparkline($usersPerMonth);

        // ===== Sparkline 4: Pending Articles =====
        $pendingPerMonth = Article::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $sparklinePending = $buildSparkline($pendingPerMonth);

        // ===== Sparkline 5: Categories =====
        $categoriesPerMonth = Category::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $sparklineCategories = $buildSparkline($categoriesPerMonth);

        $topRated = function ($from) {
            return Article::withAvg(
                ['ratings' => fn($q) => $q->where('created_at', '>=', $from)],
                'rate'
            )
                ->having('ratings_avg_rate', '>', 0)
                ->orderByDesc('ratings_avg_rate')
                ->take(3)
                ->get()
                ->map(fn($a) => [
                    'id'    => $a->id,
                    'title' => $a->title,
                    'avg'   => round($a->ratings_avg_rate, 2)
                ]);
        };

        $topToday  = $topRated(now()->startOfDay());
        $topWeek   = $topRated(now()->subWeek());
        $topMonth  = $topRated(now()->subMonth());

        $usersThisWeek = User::whereBetween('created_at', [
            now()->startOfWeek(),
            now()
        ])->count();

        $usersLastWeek = User::whereBetween('created_at', [
            now()->subWeek()->startOfWeek(),
            now()->subWeek()->endOfWeek()
        ])->count();

        $usersThisMonth = User::whereMonth('created_at', now()->month)->count();
        $usersLastMonth = User::whereMonth('created_at', now()->subMonth()->month)->count();

        $articlesThisWeek = Article::whereBetween('created_at', [
            now()->startOfWeek(),
            now()
        ])->count();

        $articlesLastWeek = Article::whereBetween('created_at', [
            now()->subWeek()->startOfWeek(),
            now()->subWeek()->endOfWeek()
        ])->count();

        $articlesThisMonth = Article::whereMonth('created_at', now()->month)->count();
        $articlesLastMonth = Article::whereMonth('created_at', now()->subMonth()->month)->count();

        $last7Days = collect(range(6, 0))->map(function ($i) {
            return now()->subDays($i)->format('Y-m-d');
        });

        $usersDaily = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->pluck('count', 'date');

        $usersChart = $last7Days->map(fn($day) => $usersDaily[$day] ?? 0);

        $articlesDaily = Article::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->pluck('count', 'date');

        $articlesChart = $last7Days->map(fn($day) => $articlesDaily[$day] ?? 0);

        return view('admin.dashboard', compact(
            'articlesCount',
            'publishedCount',
            'pendingCount',
            'categoriesCount',
            'usersCount',
            'sparklinePublished',
            'sparklineArticles',
            'sparklineUsers',
            'sparklinePending',
            'sparklineCategories',
            'topToday',
            'topWeek',
            'topMonth',
            'usersThisWeek',
            'usersLastWeek',
            'usersThisMonth',
            'usersLastMonth',
            'articlesThisWeek',
            'articlesLastWeek',
            'articlesThisMonth',
            'articlesLastMonth',
            'last7Days',
            'usersChart',
            'articlesChart',
        ));
    }
}
