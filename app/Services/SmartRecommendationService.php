<?php

namespace App\Services;

use App\Models\User;
use App\Models\Job;
use App\Models\CriterionWeight;
use App\Models\RecommendationRun;
use App\Models\RecommendationResult;
use App\Models\RecommendationDetail;
use App\Models\JobApplication;
use Illuminate\Support\Facades\DB;

class SmartRecommendationService
{
    /**
     * Eksekusi algoritma SMART untuk seorang pencari kerja.
     */
    public function calculateRecommendations(User $user)
    {
        $profile = $user->profile;
        
        // Pastikan profil sudah dilengkapi
        if (!$profile || $profile->education_level === null) {
            throw new \Exception("Profil belum lengkap. Silakan lengkapi profil terlebih dahulu.");
        }

        // Ambil semua lowongan aktif beserta relasinya
        $jobs = Job::with('skills')->where('is_active', true)->get();
        
        // Ambil bobot kriteria yang aktif
        $criteriaWeights = CriterionWeight::with('criterion')
            ->whereHas('criterion', function($q) {
                $q->where('is_active', true);
            })->get();

        // Validasi total bobot kriteria harus 100%
        $totalWeight = $criteriaWeights->sum('weight');
        if ($totalWeight != 100) {
            throw new \Exception("Total bobot kriteria tidak valid ({$totalWeight}%). Hubungi Administrator.");
        }

        DB::beginTransaction();
        try {
            // Catat sesi perhitungan ini
            $run = RecommendationRun::create([
                'user_id' => $user->id,
                'total_jobs_evaluated' => $jobs->count(),
                'calculated_at' => now(),
            ]);

            $results = [];

            // Tahap 1, 2, & 3: Evaluasi Alternatif dan Perhitungan Utilitas
            foreach ($jobs as $job) {
                $jobUtilities = [];
                $finalScore = 0;

                foreach ($criteriaWeights as $cw) {
                    $code = $cw->criterion->code;
                    $normalizedWeight = $cw->normalized_weight; // w_j

                    // Hitung Utilitas (u_ij) berdasarkan kode kriteria
                    $utilityValue = $this->calculateUtility($code, $profile, $job);
                    
                    // Hitung Skor Terbobot (w_j * u_ij)
                    $weightedScore = $normalizedWeight * $utilityValue;
                    $finalScore += $weightedScore;

                    $jobUtilities[] = [
                        'criterion_id' => $cw->criterion_id,
                        'utility_value' => $utilityValue,
                        'weighted_score' => $weightedScore,
                        'raw_value' => $this->getRawValue($code, $profile, $job),
                    ];
                }

                // Konversi V_i ke skala 0 - 100
                $finalScore100 = round($finalScore * 100, 2);

                $results[] = [
                    'job' => $job,
                    'final_score' => $finalScore100,
                    'utilities' => $jobUtilities,
                ];
            }

            // Tahap 4 & 5: Pengurutan dan Aturan Tie-Break
            usort($results, function ($a, $b) {
                // 1. Urutkan berdasarkan Skor Akhir (Descending)
                if ($a['final_score'] != $b['final_score']) {
                    return $b['final_score'] <=> $a['final_score'];
                }
                
                // 2. Tie-break: Utilitas Keterampilan (C1)
                $uSkillA = $this->getUtilityFromList($a['utilities'], 'C1');
                $uSkillB = $this->getUtilityFromList($b['utilities'], 'C1');
                if ($uSkillA != $uSkillB) {
                    return $uSkillB <=> $uSkillA;
                }

                // 3. Tie-break: Pengalaman (C3)
                $uExpA = $this->getUtilityFromList($a['utilities'], 'C3');
                $uExpB = $this->getUtilityFromList($b['utilities'], 'C3');
                if ($uExpA != $uExpB) {
                    return $uExpB <=> $uExpA;
                }

                // 4. Tie-break: Lowongan paling baru
                return $b['job']->created_at <=> $a['job']->created_at;
            });

            // Simpan Hasil ke Database
            $rank = 1;
            foreach ($results as $res) {
                $recommendationResult = RecommendationResult::create([
                    'recommendation_run_id' => $run->id,
                    'job_id' => $res['job']->id,
                    'final_score' => $res['final_score'],
                    'rank' => $rank++,
                ]);

                foreach ($res['utilities'] as $detail) {
                    RecommendationDetail::create([
                        'recommendation_result_id' => $recommendationResult->id,
                        'criterion_id' => $detail['criterion_id'],
                        'raw_value' => $detail['raw_value'],
                        'utility_value' => $detail['utility_value'],
                        'weighted_score' => $detail['weighted_score'],
                    ]);
                }
            }

            // [FITUR BARU] Eksekusi Auto-Apply
            if ($profile->is_auto_apply_enabled && $profile->cv_path) {
                $appliedCount = 0;
                // Ambil daftar ID pekerjaan yang sudah pernah dilamar user ini
                $existingApplications = JobApplication::where('user_id', $user->id)
                                        ->pluck('job_id')->toArray();

                foreach ($results as $res) {
                    // Batas kecocokan minimum untuk Auto-Apply adalah 80%
                    if ($res['final_score'] >= 80) {
                        $jobId = $res['job']->id;
                        
                        // Jika belum pernah dilamar, buat data lamaran baru
                        if (!in_array($jobId, $existingApplications)) {
                            JobApplication::create([
                                'user_id' => $user->id,
                                'job_id' => $jobId,
                                'status' => 'applied',
                                'is_auto_applied' => true
                            ]);
                            $appliedCount++;
                        }
                    }
                }
                
                // Simpan notifikasi ke session flash untuk memberitahu user
                if ($appliedCount > 0) {
                    session()->flash('auto_apply_notice', "Auto-Apply aktif: Berhasil melamar secara otomatis ke {$appliedCount} pekerjaan yang sangat cocok dengan Anda!");
                }
            }

            DB::commit();
            return $run;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Pemetaan Utilitas (Tahap 3 SMART)
     */
    private function calculateUtility(string $criteriaCode, $profile, Job $job): float
    {
        return match ($criteriaCode) {
            'C1' => $this->utilitySkill($profile, $job),
            'C2' => $this->utilityEducation($profile, $job),
            'C3' => $this->utilityExperience($profile, $job),
            'C4' => $this->utilityLocation($profile, $job),
            'C5' => $this->utilitySalary($profile, $job),
            'C6' => $this->utilityJobType($profile, $job),
            default => 0.0,
        };
    }

    // C1: Kesesuaian Keterampilan (Overlap Ratio)
    private function utilitySkill($profile, Job $job): float
    {
        $jobSkills = $job->skills->pluck('id')->toArray();
        if (count($jobSkills) === 0) return 1.0;

        $userSkills = $profile->skills()->pluck('skills.id')->toArray();
        $matched = array_intersect($userSkills, $jobSkills);
        
        return count($matched) / count($jobSkills);
    }

    // C2: Tingkat Pendidikan (Hierarki Ordinal)
    private function utilityEducation($profile, Job $job): float
    {
        $levels = ['SMA/SMK' => 1, 'D3' => 2, 'S1/D4' => 3, 'S2' => 4, 'S3' => 5];
        $uLevel = $levels[$profile->education_level] ?? 0;
        $jLevel = $levels[$job->min_education] ?? 0;

        if ($uLevel >= $jLevel) return 1.0;
        return max(0.0, 1.0 - (0.25 * ($jLevel - $uLevel)));
    }

    // C3: Pengalaman Kerja (Rasio Numerik)
    private function utilityExperience($profile, Job $job): float
    {
        $jExp = $job->min_experience_years;
        $uExp = $profile->experience_years;

        if ($jExp == 0 || $uExp >= $jExp) return 1.0;
        return $uExp / $jExp;
    }

    // C4: Kesesuaian Lokasi (String Matching)
    private function utilityLocation($profile, Job $job): float
    {
        $uLoc = strtolower(trim($profile->preferred_location ?? ''));
        $jLoc = strtolower(trim($job->location ?? ''));

        if ($uLoc === $jLoc || $jLoc === 'remote' || $jLoc === 'fleksibel') return 1.0;
        if (str_contains($jLoc, $uLoc) || str_contains($uLoc, $jLoc)) return 0.5;
        return 0.0;
    }

    // C5: Kesesuaian Gaji (Cost-Benefit Ratio)
    private function utilitySalary($profile, Job $job): float
    {
        $uSal = $profile->expected_min_salary ?? 0;
        $jSalMax = $job->max_salary ?? $job->min_salary ?? 0;

        if ($uSal == 0 || $jSalMax >= $uSal) return 1.0;
        return max(0.0, 1.0 - (($uSal - $jSalMax) / $uSal));
    }

    // C6: Kesesuaian Jenis Pekerjaan (Exact Match)
    private function utilityJobType($profile, Job $job): float
    {
        $uType = $profile->preferred_job_type;
        $jType = $job->job_type;

        if ($uType === 'Semua' || $uType === $jType) return 1.0;
        return 0.0;
    }

    // Ekstraksi nilai mentah untuk transparansi laporan
    private function getRawValue(string $criteriaCode, $profile, Job $job): string
    {
        return match ($criteriaCode) {
            'C1' => 'Match ' . count(array_intersect($profile->skills()->pluck('skills.id')->toArray(), $job->skills->pluck('id')->toArray())) . '/' . count($job->skills),
            'C2' => $profile->education_level . ' vs ' . $job->min_education,
            'C3' => $profile->experience_years . ' thn vs min ' . $job->min_experience_years . ' thn',
            'C4' => ($profile->preferred_location ?? '-') . ' vs ' . $job->location,
            'C5' => 'Rp' . number_format($profile->expected_min_salary, 0, ',', '.') . ' vs Maks Rp' . number_format($job->max_salary ?? $job->min_salary, 0, ',', '.'),
            'C6' => $profile->preferred_job_type . ' vs ' . $job->job_type,
            default => '-',
        };
    }

    // Helper untuk mengambil utilitas saat proses tie-break
    private function getUtilityFromList(array $utilities, string $criteriaCode)
    {
        $targetId = ($criteriaCode === 'C1') ? 1 : 3;
        foreach ($utilities as $u) {
            if ($u['criterion_id'] == $targetId) return $u['utility_value'];
        }
        return 0;
    }
}