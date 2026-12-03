@extends('layouts.app')
@section('title', 'Riwayat Lamaran - CareerMatch')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Lamaran</h1>
            <p class="text-sm text-gray-600 mt-1">Daftar pekerjaan yang telah Anda lamar, baik secara manual maupun otomatis.</p>
        </div>
        <a href="{{ route('job_seeker.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Kembali ke Dashboard</a>
    </div>

    <div class="bg-white shadow rounded-lg border border-gray-100 overflow-hidden">
        @if($applications->isEmpty())
            <div class="p-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada lamaran</h3>
                <p class="mt-1 text-sm text-gray-500">Anda belum melamar pekerjaan apapun. Aktifkan fitur Auto-Apply di profil Anda atau lamar pekerjaan dari halaman rekomendasi.</p>
            </div>
        @else
            <ul class="divide-y divide-gray-200">
                @foreach($applications as $application)
                    <li class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h2 class="text-lg font-bold text-gray-900">{{ $application->job->title }}</h2>
                                    @if($application->is_auto_applied)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z"></path></svg>
                                            Auto-Applied
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600 mt-1 font-medium">{{ $application->job->company->name }} <span class="text-gray-400 font-normal">&bull; {{ $application->job->location }}</span></p>
                            </div>
                            
                            <div class="text-right">
                                @php
                                    $statusColors = [
                                        'applied' => 'bg-blue-100 text-blue-800',
                                        'reviewed' => 'bg-yellow-100 text-yellow-800',
                                        'accepted' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusLabels = [
                                        'applied' => 'Terkirim',
                                        'reviewed' => 'Sedang Direview',
                                        'accepted' => 'Diterima',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider {{ $statusColors[$application->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusLabels[$application->status] ?? $application->status }}
                                </span>
                                <div class="text-xs text-gray-500 mt-2">
                                    Dilamar pada: {{ $application->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection