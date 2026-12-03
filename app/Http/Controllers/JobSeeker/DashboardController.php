<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Hapus relasi 'company' dari eager loading
        $query = Job::with(['category'])->where('is_active', true);

        // Filter Kata Kunci (Judul/Perusahaan)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  // 2. Ganti relasi orWhereHas menjadi orWhere biasa ke kolom company_name
                  ->orWhere('company_name', 'like', "%{$keyword}%");
            });
        }

        // Filter Lokasi
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('job_seeker.dashboard', compact('jobs'));
    }

    // Fungsi untuk halaman detail pekerjaan
    public function show(Job $job)
    {
        // 3. Hapus relasi 'company' dari proses lazy loading
        $job->load('skills', 'category');
        return view('job_seeker.jobs.show', compact('job'));
    }
}