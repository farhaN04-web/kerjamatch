@extends('layouts.app')
@section('title', 'Cari Lowongan - CareerMatch')

@section('content')
<!-- Header Pencarian (Meniru referensi) -->
<div class="bg-[#0c1327] -mt-8 py-10 px-4 sm:px-6 lg:px-8 mb-8">
    <div class="max-w-7xl mx-auto">
        <form action="{{ route('job_seeker.dashboard') }}" method="GET" class="flex flex-col md:flex-row gap-2">
            <div class="flex-1 flex bg-white rounded-md overflow-hidden p-1 focus-within:ring-2 ring-blue-500">
                <div class="flex items-center pl-3 text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></div>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Posisi, peran, atau perusahaan" class="w-full py-3 px-3 text-gray-900 focus:outline-none text-base">
            </div>
            <div class="flex-1 flex bg-white rounded-md overflow-hidden p-1 focus-within:ring-2 ring-blue-500">
                <div class="flex items-center pl-3 text-gray-400"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                <input type="text" name="location" value="{{ request('location') }}" placeholder="Masukkan kota atau wilayah" class="w-full py-3 px-3 text-gray-900 focus:outline-none text-base">
            </div>
            <button type="submit" class="bg-[#e60278] hover:bg-[#c20265] text-white font-bold py-3 px-8 rounded-md transition-colors whitespace-nowrap">
                Cari
            </button>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Kolom Kiri: Hasil Pencarian / Rekomendasi -->
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ request('keyword') || request('location') ? 'Hasil Pencarian' : 'Direkomendasikan' }}</h2>
                <a href="{{ route('job_seeker.recommendations.index') }}" class="text-sm font-medium text-blue-600 hover:underline">Lihat Rekomendasi SMART &rarr;</a>
            </div>

            <div class="space-y-4">
                @forelse($jobs as $job)
                    <!-- KARTU BISA DIKLIK -->
                    <a href="{{ route('job_seeker.jobs.show', $job->id) }}" class="block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 hover:border-blue-500 dark:hover:border-blue-400 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-bold text-blue-700 dark:text-blue-400 group-hover:underline">{{ $job->title }}</h3>
                                <p class="text-gray-600 dark:text-gray-300 mt-1">{{ $job->company_name }}</p>
                                <span class="inline-block mt-2 px-2 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-semibold rounded">Baru untuk kamu</span>
                            </div>
                            <!-- Logo Placeholder -->
                            <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-md flex items-center justify-center text-gray-400 font-bold">
                                {{ substr($job->company_name, 0, 2) }}
                            </div>
                        </div>
                        
                        <div class="mt-4 text-sm text-gray-500 dark:text-gray-400 space-y-1">
                            <p>{{ $job->job_type }}</p>
                            <p>{{ $job->location }}</p>
                            <p class="text-xs mt-2">{{ $job->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-10 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                        <p class="text-gray-500 dark:text-gray-400">Tidak ada lowongan yang ditemukan.</p>
                    </div>
                @endforelse
                <div class="mt-4">{{ $jobs->links() }}</div>
            </div>
        </div>

        <!-- Kolom Kanan: Lowongan Tersimpan (Statis Sementara) -->
        <div class="lg:col-span-1">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Lowongan kerja tersimpan</h2>
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white">Full-Stack Developer</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Tech Indo Sejahtera</p>
                    </div>
                    <div class="w-10 h-10 bg-green-500 text-white rounded-md flex items-center justify-center font-bold">TI</div>
                </div>
                <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    <p class="text-red-500 font-medium text-xs mb-1">Berakhir segera</p>
                    <p>Jakarta Selatan</p>
                    <p class="font-medium text-gray-700 dark:text-gray-300 mt-1">Rp 8.000.000 - Rp 12.000.000</p>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 text-right">
                    <a href="#" class="text-sm text-blue-600 hover:underline font-medium">Lihat semua (1) &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection