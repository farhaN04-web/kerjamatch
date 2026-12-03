@extends('layouts.admin')
@section('title', 'Dashboard Admin - CareerMatch')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Ringkasan Sistem</h2>
    <p class="text-sm text-gray-500 mt-1">Pantau statistik utama pengguna dan lowongan di platform CareerMatch.</p>
</div>

<!-- Kartu Statistik -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Kartu 1: Job Seekers -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Pencari Kerja</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalJobSeekers }}</p>
        </div>
    </div>

    <!-- Kartu 2: Lowongan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="p-3 rounded-full bg-green-50 text-green-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Lowongan Aktif</p>
            <p class="text-2xl font-bold text-gray-900">{{ $activeJobs }} <span class="text-sm text-gray-400 font-normal">dari {{ $totalJobs }}</span></p>
        </div>
    </div>

    <!-- Kartu 4: Rekomendasi SMART -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
        <div class="p-3 rounded-full bg-yellow-50 text-yellow-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Aktivitas SMART (Run)</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalRecommendations }}</p>
        </div>
    </div>
</div>

<!-- Grafik (Chart.js) -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Distribusi Lowongan per Kategori</h3>
    <div class="relative h-72 w-full">
        <canvas id="categoryChart"></canvas>
    </div>
</div>

<!-- Inisialisasi Script Chart.js -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('categoryChart').getContext('2d');
        const chartLabels = @json($chartLabels);
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Lowongan',
                    data: chartData,
                    backgroundColor: 'rgba(37, 99, 235, 0.2)', // Warna Tailwind blue-600 dengan opacity
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection