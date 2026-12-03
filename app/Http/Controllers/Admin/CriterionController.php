<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CriterionWeight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CriterionController extends Controller
{
    public function index()
    {
        $criterionWeights = CriterionWeight::with('criterion')->get();
        $totalWeight = $criterionWeights->sum('weight');

        return view('admin.criteria.index', compact('criterionWeights', 'totalWeight'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'weights' => 'required|array',
            'weights.*' => 'required|numeric|min:0|max:100',
        ]);

        $weights = $request->input('weights');
        $totalWeight = array_sum($weights);

        // Validasi ketat: Total bobot aktif wajib sama dengan 100%
        if ($totalWeight != 100) {
            return redirect()->back()
                ->with('error', "Total bobot kriteria saat ini adalah {$totalWeight}%. Total keseluruhan bobot wajib tepat 100%.")
                ->withInput();
        }

        DB::beginTransaction();
        try {
            foreach ($weights as $criterionWeightId => $weightValue) {
                $cw = CriterionWeight::findOrFail($criterionWeightId);
                $cw->weight = $weightValue;
                $cw->normalized_weight = $weightValue / 100; // Normalisasi bobot (w_j)
                $cw->save();
            }

            DB::commit();
            return redirect()->route('admin.criteria.index')
                ->with('success', 'Bobot kriteria SMART berhasil diperbarui dan dinormalisasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan bobot: ' . $e->getMessage());
        }
    }
}