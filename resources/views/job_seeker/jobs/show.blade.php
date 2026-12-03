@extends('layouts.app')
@section('title', $job->title . ' - CareerMatch')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <a href="{{ route('job_seeker.dashboard') }}" class="text-sm text-blue-600 hover:underline mb-6 inline-block">&larr; Kembali ke daftar pekerjaan</a>
    
    <!-- Header Pekerjaan -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $job->title }}</h1>
                <p class="text-lg text-blue-600 dark:text-blue-400 font-medium mt-1">{{ $job->company_name }}</p>
                <div class="flex flex-wrap items-center gap-4 mt-4 text-sm text-gray-600 dark:text-gray-400">
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> {{ $job->location }}</span>
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> {{ $job->job_type }}</span>
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Rp {{ number_format($job->min_salary, 0, ',', '.') }} - {{ number_format($job->max_salary, 0, ',', '.') }}</span>
                </div>
            </div>
            
            <div class="mt-6 md:mt-0 flex flex-col items-end">
                @php
                    $hasApplied = \App\Models\JobApplication::where('user_id', Auth::id())->where('job_id', $job->id)->exists();
                @endphp

                @if($hasApplied)
                    <!-- Tombol Disabled Jika Sudah Melamar -->
                    <button disabled class="bg-gray-400 dark:bg-gray-600 text-white font-bold py-3 px-10 rounded-md w-full md:w-auto cursor-not-allowed shadow-sm">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Sudah Dilamar
                        </span>
                    </button>
                @else
                    <!-- Form Pelamaran -->
                    {{-- 
                    <form action="{{ route('job_seeker.jobs.apply', $job->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin melamar posisi ini? Pastikan profil dan CV Anda sudah yang terbaru.');">
                        @csrf
                        <button type="submit" class="bg-[#e60278] hover:bg-[#c20265] text-white font-bold py-3 px-10 rounded-md transition-colors w-full md:w-auto shadow-md">
                            Lamar Sekarang
                        </button>
                    </form>
                    --}}
                @endif
                <p class="text-xs text-center md:text-right text-gray-500 dark:text-gray-400 mt-2 w-full">Diposting {{ $job->created_at->diffForHumans() }}</p>
            </div>
        </div>
        
        <!-- Notifikasi Sukses / Error -->
        @if(session('success'))
            <div class="mt-6 bg-green-50 dark:bg-green-900/30 border-l-4 border-green-500 p-4 text-sm text-green-700 dark:text-green-400 font-bold rounded-r-md">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mt-6 bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 text-sm text-red-700 dark:text-red-400 font-bold rounded-r-md">
                {{ session('error') }}
            </div>
        @endif
    </div>
        </div>
    </div>

    <!-- Konten Deskripsi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2 dark:border-gray-700">Deskripsi Pekerjaan</h3>
                <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300">
                    {!! nl2br(e($job->description)) !!}
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2 dark:border-gray-700">Persyaratan Karyawan</h3>
                <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 mb-4">
                    {!! nl2br(e($job->requirements)) !!}
                </div>
                
                <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-2 mt-6">Keahlian yang Dibutuhkan:</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($job->skills as $skill)
                        <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm rounded-full border border-blue-200 dark:border-blue-800">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="md:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 sticky top-24">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Tentang Perusahaan</h3>
                <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-md flex items-center justify-center text-gray-400 font-bold text-2xl mb-4">
                    {{ substr($job->company_name, 0, 2) }}
                </div>
                <h4 class="font-bold text-lg text-gray-900 dark:text-white">{{ $job->company_name }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ $job->company->description ?? 'Deskripsi perusahaan belum tersedia.' }}</p>
            </div>
        </div>
    </div>
</div>
<!-- Bagian Tentang Perusahaan -->
        <div class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tentang Perusahaan</h3>
            </div>
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6 mb-6">
                    
                    <!-- Logo Perusahaan -->
                    <div class="shrink-0">
                        @if($job->company && $job->company_logo)
                            <img class="h-20 w-20 object-cover rounded-md border border-gray-200 dark:border-gray-700 bg-white" 
                                 src="{{ asset('storage/' . $job->company_logo) }}" 
                                 alt="Logo {{ $job->company_name }}">
                        @else
                            <div class="h-20 w-20 rounded-md bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400 dark:text-gray-500 font-bold text-3xl uppercase">
                                {{ substr($job->company_name ?? 'C', 0, 1) }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- Info Utama Perusahaan -->
                    <div>
                        <h4 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ $job->company_name ?? 'Nama Perusahaan' }}</h4>
                        
                        @if($job->company && $job->company->industry)
                            <p class="text-sm text-[#e60278] font-bold mt-1">{{ $job->company->industry }}</p>
                        @endif
                        
                        @if($job->company && $job->company->website)
                            <a href="{{ $job->company->website }}" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-600 dark:text-blue-400 hover:underline mt-1 inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                {{ str_replace(['http://', 'https://'], '', $job->company->website) }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Alamat -->
                    @if($job->company && $job->company->address)
                    <div>
                        <h5 class="text-sm font-bold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Alamat Kantor
                        </h5>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mt-2 pl-6 leading-relaxed">{{ $job->company->address }}</p>
                    </div>
                    @endif

                    <!-- Deskripsi -->
                    @if($job->company && $job->company->description)
                    <div>
                        <h5 class="text-sm font-bold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Sekilas Tentang Perusahaan
                        </h5>
                        <div class="text-sm text-gray-700 dark:text-gray-300 mt-2 pl-6 text-justify leading-relaxed">
                            {!! nl2br(e($job->company->description)) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
@endsection