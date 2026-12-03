<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RecommendationRun;
use App\Services\SmartRecommendationService;

class RecommendationController extends Controller
{
    protected $smartService;

    public function __construct(SmartRecommendationService $smartService)
    {
        $this->smartService = $smartService;
    }

    public function index()
    {
        $user = Auth::user();
        
        // Ambil riwayat perhitungan terakhir beserta relasinya
        $latestRun = RecommendationRun::with([
            'results.job.company', 
            'results.job.skills',
            'results.details.criterion'
        ])
        ->where('user_id', $user->id)
        ->orderBy('calculated_at', 'desc')
        ->first();

        return view('job_seeker.recommendations', compact('latestRun'));
    }

    public function calculate(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Panggil Service Layer untuk menjalankan algoritma SMART
            $this->smartService->calculateRecommendations($user);
            
            return redirect()->route('job_seeker.recommendations.index')
                            ->with('success', 'Rekomendasi berhasil diperbarui berdasarkan profil terbaru Anda.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}