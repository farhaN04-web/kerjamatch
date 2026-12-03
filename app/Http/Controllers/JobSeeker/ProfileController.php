<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobCategory;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ambil relasi profil (akan bernilai null jika pengguna baru saja mendaftar)
        $profile = $user->profile;

        $categories = JobCategory::all();
        $skills = Skill::orderBy('category')->get();

        // Ambil daftar ID skill pengguna jika profil tersedia
        $userSkills = $profile
            ? $profile->skills->pluck('id')->toArray()
            : [];

        return view('job_seeker.profile', compact(
            'user',
            'profile',
            'categories',
            'skills',
            'userSkills'
        ));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Update nama user jika ada perubahan
        $user->update(['name' => $request->name]);

        // 2. Ambil semua input form kecuali file, token, name, dan array relasi
        $profileData = $request->except([
            '_token', '_method', 'photo_file', 'cv_file', 'skills', 'name', 
            'work_company', 'work_position', 'work_duration',
            'org_name', 'org_role', 'org_duration'
        ]);
        
        // Pastikan nilai checkbox Auto Apply tersimpan benar (true/false)
        $profileData['is_auto_apply_enabled'] = $request->has('is_auto_apply_enabled') ? true : false;

        // 3. Tangani Unggah Foto (Timpa foto lama jika ada)
        if ($request->hasFile('photo_file')) {
            if ($user->profile && $user->profile->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile->photo_path);
            }
            $profileData['photo_path'] = $request->file('photo_file')->store('job_seeker_photos', 'public');
        }

        // 4. Tangani Unggah CV (Timpa CV lama jika ada)
        if ($request->hasFile('cv_file')) {
            if ($user->profile && $user->profile->cv_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile->cv_path);
            }
            $profileData['cv_path'] = $request->file('cv_file')->store('job_seeker_cvs', 'public');
        }

        // 5. Eksekusi Simpan Data ke Tabel Profil
        $profile = $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        // 6. Simpan Relasi Skills
        if ($request->has('skills')) {
            $profile->skills()->sync($request->skills);
        } else {
            $profile->skills()->sync([]);
        }
        
        // 7. Simpan Pengalaman Kerja (Dinamis)
        if ($request->has('work_company')) {
            $user->workExperiences()->delete(); // Bersihkan data lama
            foreach ($request->work_company as $index => $company) {
                if (!empty($company)) {
                    $user->workExperiences()->create([
                        'company_name' => $company,
                        'position' => $request->work_position[$index] ?? '',
                        'duration' => $request->work_duration[$index] ?? '',
                    ]);
                }
            }
        }

        // 8. Simpan Pengalaman Organisasi (Dinamis)
        if ($request->has('org_name')) {
            $user->organizationExperiences()->delete();
            foreach ($request->org_name as $index => $orgName) {
                if (!empty($orgName)) {
                    $user->organizationExperiences()->create([
                        'organization_name' => $orgName,
                        'role' => $request->org_role[$index] ?? '',
                        'duration' => $request->org_duration[$index] ?? '',
                    ]);
                }
            }
        }

        return back()->with('success', 'Profil dan resume berhasil diperbarui!');
    }

    public function generateResume()
    {
        $user = Auth::user();
        $profile = $user->profile;

        if (!$profile || $profile->education_level === null) {
            return redirect()->back()->with(
                'error',
                'Silakan lengkapi profil Anda terlebih dahulu sebelum membuat CV.'
            );
        }

        $skills = $profile->skills;

        // Muat tampilan Blade dan ubah menjadi PDF
        $pdf = Pdf::loadView(
            'job_seeker.resume_template',
            compact('user', 'profile', 'skills')
        );

        // Unduh file PDF dengan nama dinamis
        $fileName = 'CV_' . str_replace(' ', '_', $user->name) . '.pdf';

        return $pdf->download($fileName);
    }
}
