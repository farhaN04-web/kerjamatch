<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\RecommendationRun;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Metrik Kartu Statistik
        $totalJobSeekers = User::where('role', 'job_seeker')->count();
        $totalJobs = Job::count();
        $activeJobs = Job::where('is_active', true)->count();
        $totalRecommendations = RecommendationRun::count();

        // Data untuk Grafik (Chart.js): Jumlah Lowongan per Kategori
        $jobsPerCategory = JobCategory::withCount('jobs')->get();
        $chartLabels = $jobsPerCategory->pluck('name');
        $chartData = $jobsPerCategory->pluck('jobs_count');

        return view('admin.dashboard', compact(
            'totalJobSeekers', 
            'totalJobs', 
            'activeJobs',
            'totalRecommendations',
            'chartLabels',
            'chartData'
        ));
    }
}