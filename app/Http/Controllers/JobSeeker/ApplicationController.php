<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ambil riwayat lamaran beserta relasinya, diurutkan dari yang terbaru
        $applications = JobApplication::with(['job.company'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('job_seeker.applications', compact('applications'));
    }

    public function store(Request $request, Job $job)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $profile = $user->profile;

        // 1. Validasi Kelengkapan Profil
        if (!$profile || !$profile->education_level || !$profile->expected_min_salary) {
            return back()->with('error', 'Silakan lengkapi data dasar profil Anda terlebih dahulu sebelum melamar.');
        }

        // 2. Cek apakah pelamar sudah melamar posisi ini sebelumnya
        $hasApplied = JobApplication::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->exists();

        if ($hasApplied) {
            return back()->with('error', 'Anda sudah mengirimkan lamaran untuk posisi ini sebelumnya.');
        }

        // 3. Simpan data lamaran ke database
        JobApplication::create([
            'user_id' => $user->id,
            'job_id' => $job->id,
            'status' => 'applied'
        ]);

        return back()->with('success', 'Lamaran berhasil dikirim! Perusahaan akan segera meninjau profil dan CV Anda.');
    }
}
