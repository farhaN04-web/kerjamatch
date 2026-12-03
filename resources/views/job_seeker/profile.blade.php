@extends('layouts.app')
@section('title', 'Profil Saya - CareerMatch')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pengaturan Profil</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Lengkapi profil Anda agar algoritma SMART dapat memberikan rekomendasi terbaik.</p>
        </div>
        <a href="{{ route('job_seeker.dashboard') }}" class="text-[#e60278] hover:text-[#c20265] text-sm font-medium">&larr; Kembali ke Dasbor</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/30 border-l-4 border-green-400 dark:border-green-500 p-4 mb-6 rounded-r-md">
            <p class="text-sm text-green-700 dark:text-green-400 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
        <form action="{{ route('job_seeker.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Informasi Dasar -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">Informasi Dasar</h3>
                
                <!-- Tentang Saya & Info Tambahan -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">Profil CV & Kontak Lengkap</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tentang Saya (Ringkasan Profil)</label>
                            <textarea name="about_me" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-2 border focus:border-[#e60278] focus:ring-[#e60278]" placeholder="Contoh: Seorang programmer lulusan SMK yang memiliki kemampuan problem solving...">{{ old('about_me', $profile->about_me ?? '') }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-2 border focus:border-[#e60278] focus:ring-[#e60278]" placeholder="Contoh: Jl. Yos Sudarso Gang Kates 2...">{{ old('address', $profile->address ?? '') }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sertifikasi (Pisahkan dengan Enter)</label>
                            <textarea name="certifications" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-2 border focus:border-[#e60278] focus:ring-[#e60278]" placeholder="Contoh:&#10;1. Computer Programming Assistant&#10;2. Database Systems Competency">{{ old('certifications', $profile->certifications ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Username Instagram</label>
                            <input type="text" name="instagram" value="{{ old('instagram', $profile->instagram ?? '') }}" placeholder="Contoh: parr_.hannn" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-2 border focus:border-[#e60278] focus:ring-[#e60278]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Link GitHub</label>
                            <input type="text" name="github" value="{{ old('github', $profile->github ?? '') }}" placeholder="Contoh: github.com/farhaN04-web" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-2 border focus:border-[#e60278] focus:ring-[#e60278]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tampilan Input Foto dengan Fitur Pratinjau (Preview) Alpine.js -->
            <div x-data="{ photoPreview: null }" class="mb-6 flex items-center space-x-6 mt-8">
                <div class="shrink-0">
                    <!-- Gambar Pratinjau (Muncul saat foto baru dipilih) -->
                    <img x-show="photoPreview" x-cloak :src="photoPreview" class="h-24 w-24 object-cover rounded-full border border-gray-200 dark:border-gray-700" alt="Preview Profil">

                    <!-- Foto Lama / Inisial (Muncul saat belum ada foto baru yang dipilih) -->
                    <div x-show="!photoPreview">
                        @if($profile && $profile->photo_path)
                            <img class="h-24 w-24 object-cover rounded-full border border-gray-200 dark:border-gray-700" src="{{ asset('storage/' . $profile->photo_path) }}" alt="Foto Profil">
                        @else
                            <div class="h-24 w-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 text-3xl font-bold uppercase">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                <label class="block cursor-pointer">
                    <span class="sr-only">Pilih foto profil</span>
                    <input type="file" name="photo_file" accept="image/jpeg,image/png,image/jpg" 
                           @change="const file = $event.target.files[0]; if(file) { photoPreview = URL.createObjectURL(file); }"
                           class="block w-full text-sm text-gray-500 dark:text-gray-400 cursor-pointer file:cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#e60278]/10 file:text-[#e60278] hover:file:bg-[#e60278]/20 transition-colors"/>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG, JPEG, atau PNG. Maks 2MB.</p>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Telepon / Kontak</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $profile->phone_number ?? '') }}" placeholder="Contoh: 08123456789" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                </div>
            </div>

            <!-- Pendidikan Utama & Total Pengalaman (Untuk Algoritma SMART) -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">Pendidikan & Ringkasan Pengalaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tingkat Pendidikan Terakhir</label>
                        <select name="education_level" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                            <option value="">Pilih Pendidikan</option>
                            @foreach(['SMA/SMK', 'D3', 'S1/D4', 'S2', 'S3'] as $level)
                                <option value="{{ $level }}" {{ old('education_level', $profile->education_level ?? '') == $level ? 'selected' : '' }}>{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jurusan / Bidang Studi</label>
                        <input type="text" name="major" value="{{ old('major', $profile->major ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Akumulasi Pengalaman (Tahun)</label>
                        <input type="number" name="experience_years" min="0" value="{{ old('experience_years', $profile->experience_years ?? 0) }}" required class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                        <p class="text-xs text-[#e60278] mt-1">*Angka ini digunakan oleh algoritma rekomendasi SMART sebagai pembobot kecocokan.</p>
                    </div>
                </div>
            </div>

            <!-- Rincian Pengalaman Kerja (Dinamis) -->
            @php
                $works = $user->workExperiences ?? collect();
                $workData = $works->isEmpty() ? [['company' => '', 'position' => '', 'duration' => '']] : $works->map(fn($w) => ['company' => $w->company_name, 'position' => $w->position, 'duration' => $w->duration])->toArray();
            @endphp
            <div x-data="{ works: {{ json_encode($workData) }} }">
                <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Rincian Pengalaman Kerja</h3>
                    <button type="button" @click="works.push({ company: '', position: '', duration: '' })" class="text-sm font-bold text-[#e60278] hover:underline">+ Tambah Pekerjaan</button>
                </div>

                <template x-for="(work, index) in works" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 dark:bg-gray-800/50 p-4 rounded-md border border-gray-100 dark:border-gray-700 mb-4 relative">
                        <div class="md:col-span-4">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Nama Perusahaan</label>
                            <input type="text" x-model="work.company" :name="'work_company['+index+']'" placeholder="PT. Contoh Sukses" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Posisi / Jabatan</label>
                            <input type="text" x-model="work.position" :name="'work_position['+index+']'" placeholder="Software Engineer" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Durasi (Tahun)</label>
                            <input type="text" x-model="work.duration" :name="'work_duration['+index+']'" placeholder="2021 - 2023" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-1 flex items-end justify-end pb-1">
                            <button type="button" @click="works.splice(index, 1)" class="text-red-500 hover:text-red-700" title="Hapus baris ini">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Rincian Pengalaman Organisasi (Dinamis) -->
            @php
                $orgs = $user->organizationExperiences ?? collect();
                $orgData = $orgs->isEmpty() ? [['organization' => '', 'role' => '', 'duration' => '']] : $orgs->map(fn($o) => ['organization' => $o->organization_name, 'role' => $o->role, 'duration' => $o->duration])->toArray();
            @endphp
            <div x-data="{ orgs: {{ json_encode($orgData) }} }">
                <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengalaman Organisasi</h3>
                    <button type="button" @click="orgs.push({ organization: '', role: '', duration: '' })" class="text-sm font-bold text-[#e60278] hover:underline">+ Tambah Organisasi</button>
                </div>

                <template x-for="(org, index) in orgs" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 dark:bg-gray-800/50 p-4 rounded-md border border-gray-100 dark:border-gray-700 mb-4 relative">
                        <div class="md:col-span-4">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Nama Organisasi</label>
                            <input type="text" x-model="org.organization" :name="'org_name['+index+']'" placeholder="BEM Universitas" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Peran / Jabatan</label>
                            <input type="text" x-model="org.role" :name="'org_role['+index+']'" placeholder="Ketua Divisi" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400">Periode</label>
                            <input type="text" x-model="org.duration" :name="'org_duration['+index+']'" placeholder="2019 - 2020" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm sm:text-sm p-2 border">
                        </div>
                        <div class="md:col-span-1 flex items-end justify-end pb-1">
                            <button type="button" @click="orgs.splice(index, 1)" class="text-red-500 hover:text-red-700" title="Hapus baris ini">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Preferensi Pekerjaan -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">Preferensi Pekerjaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bidang Pekerjaan yang Diminati</label>
                        <select name="job_category_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                            <option value="">Pilih Bidang</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('job_category_id', $profile->job_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Pekerjaan</label>
                        <select name="preferred_job_type" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                            @foreach(['Full-time', 'Part-time', 'Magang', 'Freelance', 'Semua'] as $type)
                                <option value="{{ $type }}" {{ old('preferred_job_type', $profile->preferred_job_type ?? '') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lokasi Kerja Harapan</label>
                        <input type="text" name="preferred_location" value="{{ old('preferred_location', $profile->preferred_location ?? '') }}" required placeholder="Contoh: Jakarta" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gaji Minimum Harapan (Rp)</label>
                        <input type="number" name="expected_min_salary" min="0" step="100000" value="{{ old('expected_min_salary', $profile->expected_min_salary ?? 0) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-[#e60278] focus:ring-[#e60278] sm:text-sm p-2 border">
                    </div>
                </div>
            </div>

            <!-- CV & Otomatisasi -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">CV & Pelamaran Otomatis</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#e60278]/5 dark:bg-gray-700/50 p-6 rounded-lg border border-[#e60278]/20 dark:border-gray-600 transition-colors">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unggah CV (Hanya PDF, Maks 2MB)</label>
                        <input type="file" name="cv_file" accept=".pdf" 
                            class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 cursor-pointer file:cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#e60278] file:text-white hover:file:bg-[#c20265]">
                        @if($profile && $profile->cv_path)
                            <p class="mt-2 text-xs text-green-600 dark:text-green-400 font-medium">CV saat ini sudah terunggah. <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank" class="underline hover:text-green-500">Lihat CV</a></p>
                        @endif
                    </div>
                    {{--
                    <div class="flex flex-col justify-center">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_auto_apply_enabled" value="1" class="sr-only peer" {{ ($profile->is_auto_apply_enabled ?? false) ? 'checked' : '' }}>
                            <div class="relative w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#e60278]/30 dark:peer-focus:ring-[#e60278]/50 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white peer-checked:bg-[#e60278] after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                            <span class="ms-3 text-sm font-bold text-gray-900 dark:text-white">Aktifkan Auto-Apply</span>
                        </label>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-2">Sistem akan otomatis mengirimkan CV Anda ke lowongan dengan skor kecocokan 80% ke atas.</p>
                    </div>
                    --}}
                    <div class="col-span-1 md:col-span-2 mt-4 pt-4 border-t border-[#e60278]/20 dark:border-gray-600 flex flex-col sm:flex-row items-start sm:items-center justify-between">
                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-3 sm:mb-0">Belum punya file CV? Biarkan sistem membuatkannya untuk Anda.</div>
                        <a href="{{ route('job_seeker.profile.resume') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a2 2 0 01.707.293l5.414 5.414a2 2 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Buat & Unduh CV Otomatis
                        </a>
                    </div>
                </div>
            </div>

            <!-- Keterampilan (Skills) -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4 mt-8">Keterampilan (Skills)</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($skills as $skill)
                        <div class="flex items-start">
                            <div class="flex h-5 items-center">
                                <input id="skill_{{ $skill->id }}" name="skills[]" value="{{ $skill->id }}" type="checkbox"
                                    {{ in_array($skill->id, old('skills', $userSkills)) ? 'checked' : '' }}
                                    class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-[#e60278] focus:ring-[#e60278] focus:ring-offset-gray-800">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="skill_{{ $skill->id }}" class="font-medium text-gray-700 dark:text-gray-300">{{ $skill->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button type="submit" class="bg-[#e60278] hover:bg-[#c20265] text-white px-8 py-3 rounded-md shadow-sm font-bold transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection