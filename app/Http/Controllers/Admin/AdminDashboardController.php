<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Logement;
use App\Models\Review;
use App\Models\Report;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'        => User::count(),
            'users_actifs'       => User::where('is_active', true)->count(),
            'users_bloques'      => User::where('is_active', false)->count(),
            'total_logements'    => Logement::count(),
            'logements_pending'  => Logement::where('status', 'pending')->count(),
            'logements_approved' => Logement::where('status', 'approved')->count(),
            'total_reviews'      => Review::count(),
            'reviews_masques'    => Review::where('is_visible', false)->count(),
            'reports_pending'    => Report::where('status', 'pending')->count(),
        ];

        $recent_users     = User::latest()->take(5)->get();
        $recent_logements = Logement::with('owner')->where('status', 'pending')->latest()->take(5)->get();
        $recent_reports   = Report::with('reporter')->where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'recent_users', 'recent_logements', 'recent_reports'
        ));
    }
}