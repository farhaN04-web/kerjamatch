@extends('layouts.admin')
@section('title', 'Manajemen Bobot Kriteria SMART - CareerMatch')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Bobot Kriteria SMART</h2>
        <p class="text-sm text-gray-500 mt-1">Atur tingkat kepentingan (bobot persentase) untuk masing-masing kriteria sistem rekomendasi.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
        <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 p-6">
    <form action="{{ route('admin.criteria.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4 flex items-center justify-between bg-blue-50 p-4 rounded-md border border-blue-100">
            <div>
                <span class="text-sm font-semibold text-blue-900">Total Akumulasi Bobot Saat Ini:</span>
                <span class="text-lg font-bold ml-2 {{ $totalWeight == 100 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $totalWeight }}%
                </span>
            </div>
            <div class="text-xs text-blue-700">
                *Sistem mewajibkan total bobot bernilai tepat 100% sebelum perhitungan SMART dijalankan.
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kriteria</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Atribut</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot Awal (%)</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot Ternormalisasi ($w_j$)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($criterionWeights as $cw)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                            {{ $cw->criterion->code }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $cw->criterion->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 uppercase">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $cw->criterion->attribute_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="inline-flex items-center">
                                <input type="number" step="1" min="0" max="100" name="weights[{{ $cw->id }}]" value="{{ old('weights.'.$cw->id, $cw->weight) }}" required class="w-24 text-center rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500 font-mono text-sm">
                                <span class="ml-2 text-gray-500 font-medium">%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-mono text-gray-600">
                            {{ $cw->normalized_weight }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end pt-6 mt-6 border-t border-gray-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md shadow-sm font-medium transition-colors">
                Simpan & Validasi Bobot
            </button>
        </div>
    </form>
</div>
@endsection