<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index()
    {
        // Hapus 'company' dari relasi (eager loading) karena tabelnya sudah tidak ada
        $jobs = Job::with(['category'])->latest()->paginate(10);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = JobCategory::all();
        $skills = Skill::orderBy('category')->get();
        
        // Hapus variabel 'companies' dari compact
        return view('admin.jobs.create', compact('categories', 'skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            // company_id dihapus, diganti dengan input teks manual dan logo
            'company_name' => 'required|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'job_category_id' => 'required|exists:job_categories,id',
            'min_education' => 'required|in:SMA/SMK,D3,S1/D4,S2,S3',
            'min_experience_years' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'job_type' => 'required|in:Full-time,Part-time,Magang,Freelance',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'is_active' => 'boolean',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        DB::beginTransaction();
        try {
            // Tangani unggah logo perusahaan jika admin melampirkannya
            if ($request->hasFile('company_logo')) {
                $validated['company_logo'] = $request->file('company_logo')->store('company_logos', 'public');
            }

            $validated['is_active'] = $request->has('is_active');
            $job = Job::create($validated);

            if ($request->has('skills')) {
                $job->skills()->attach($request->skills);
            }

            DB::commit();
            return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Job $job)
    {
        $categories = JobCategory::all();
        $skills = Skill::orderBy('category')->get();
        $jobSkills = $job->skills->pluck('id')->toArray();

        // Hapus variabel 'companies' dari compact
        return view('admin.jobs.edit', compact('job', 'categories', 'skills', 'jobSkills'));
    }

    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'job_category_id' => 'required|exists:job_categories,id',
            'min_education' => 'required|in:SMA/SMK,D3,S1/D4,S2,S3',
            'min_experience_years' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'job_type' => 'required|in:Full-time,Part-time,Magang,Freelance',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'is_active' => 'boolean',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        DB::beginTransaction();
        try {
            // Tangani penggantian logo perusahaan
            if ($request->hasFile('company_logo')) {
                // Hapus logo lama dari storage jika ada
                if ($job->company_logo) {
                    Storage::disk('public')->delete($job->company_logo);
                }
                $validated['company_logo'] = $request->file('company_logo')->store('company_logos', 'public');
            }

            $validated['is_active'] = $request->has('is_active');
            $job->update($validated);

            if ($request->has('skills')) {
                $job->skills()->sync($request->skills);
            } else {
                $job->skills()->detach();
            }

            DB::commit();
            return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Job $job)
    {
        // Bersihkan file logo dari storage sebelum data lowongan dihapus
        if ($job->company_logo) {
            Storage::disk('public')->delete($job->company_logo);
        }
        
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}