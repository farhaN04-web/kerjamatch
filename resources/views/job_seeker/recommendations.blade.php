@extends('layouts.app')
@section('title', 'Rekomendasi Pekerjaan - CareerMatch')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Rekomendasi Pekerjaan</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Diurutkan berdasarkan kecocokan profil Anda menggunakan algoritma SMART.</p>
        </div>
        <form action="{{ route('job_seeker.recommendations.calculate') }}" method="POST">
            @csrf
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Perbarui Rekomendasi
            </button>
        </form>
    </div>

    <!-- Notifikasi Sukses / Error Umum -->
    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/30 border-l-4 border-green-400 dark:border-green-500 p-4 mb-6 rounded-r-md">
            <p class="text-sm text-green-700 dark:text-green-400 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 dark:bg-red-900/30 border-l-4 border-red-400 dark:border-red-500 p-4 mb-6 rounded-r-md">
            <p class="text-sm text-red-700 dark:text-red-400 font-medium">{{ session('error') }}</p>
        </div>
    @endif

    <!-- [FITUR BARU] Notifikasi Auto-Apply Sukses -->
    @if(session('auto_apply_notice'))
        <div class="bg-purple-50 dark:bg-purple-900/30 border-l-4 border-purple-500 p-4 mb-6 rounded-r-md flex items-start shadow-sm">
            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <p class="text-sm text-purple-800 dark:text-purple-300 font-bold">{{ session('auto_apply_notice') }}</p>
        </div>
    @endif

    @if(!$latestRun)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 text-center border border-gray-100 dark:border-gray-700 transition-colors">
            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada rekomendasi</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Klik tombol "Perbarui Rekomendasi" untuk mulai mencari pekerjaan yang cocok dengan Anda.</p>
        </div>
    @else
        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
            Terakhir dihitung pada: <span class="font-medium">{{ $latestRun->calculated_at->format('d M Y H:i') }}</span> (Mengevaluasi {{ $latestRun->total_jobs_evaluated }} lowongan aktif)
        </div>

        <div class="space-y-6">
            @foreach($latestRun->results->sortByDesc('final_score') as $index => $result)
                <div x-data="{ openDetail: false }" class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden border border-gray-100 dark:border-gray-700 transition-all hover:shadow-md">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full {{ $result->rank == 1 ? 'bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300' : 'bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300' }} font-bold text-sm">
                                        #{{ $result->rank }}
                                    </span>
                                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $result->job->title }}</h2>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 ml-11">{{ $result->job->company->name }} &bull; {{ $result->job->location }}</p>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-2xl font-extrabold {{ $result->final_score >= 80 ? 'text-green-600 dark:text-green-400' : ($result->final_score >= 50 ? 'text-yellow-500 dark:text-yellow-400' : 'text-red-500 dark:text-red-400') }}">
                                    {{ $result->final_score }}%
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold mt-1">Tingkat Kecocokan</div>
                            </div>
                        </div>

                        <div class="mt-4 ml-11">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full {{ $result->final_score >= 80 ? 'bg-green-600' : ($result->final_score >= 50 ? 'bg-yellow-400' : 'bg-red-500') }}" style="width: {{ $result->final_score }}%"></div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-between items-center ml-11">
                            <div class="flex space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                                    {{ $result->job->job_type }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                                    Rp {{ number_format($result->job->min_salary, 0, ',', '.') }} - {{ number_format($result->job->max_salary, 0, ',', '.') }}
                                </span>
                            </div>
                            <button @click="openDetail = !openDetail" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium focus:outline-none flex items-center transition-colors">
                                Transparansi Perhitungan
                                <svg :class="{'rotate-180': openDetail}" class="ml-1 w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Panel Transparansi SMART (PB-07) -->
                    <div x-show="openDetail" x-collapse x-cloak class="bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700 p-6">
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Rincian Perhitungan Algoritma SMART</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kriteria</th>
                                        <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Data Pengguna vs Syarat</th>
                                        <th scope="col" class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai Utilitas (U)</th>
                                        <th scope="col" class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kontribusi (U × W)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($result->details as $detail)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                                            {{ $detail->criterion->code }} - {{ $detail->criterion->name }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-600 dark:text-gray-300">
                                            {{ $detail->raw_value }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-center font-mono text-gray-700 dark:text-gray-300">
                                            {{ number_format($detail->utility_value, 2) }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-center font-mono text-blue-600 dark:text-blue-400 font-medium">
                                            + {{ number_format($detail->weighted_score * 100, 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-right font-bold text-gray-900 dark:text-white">Total Nilai Akhir (V):</td>
                                        <td class="px-4 py-2 text-center font-bold text-gray-900 dark:text-white font-mono text-lg">{{ $result->final_score }}%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection