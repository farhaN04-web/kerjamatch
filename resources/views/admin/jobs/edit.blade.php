@extends('layouts.admin')
@section('title', 'Edit Lowongan - CareerMatch')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Edit Lowongan Pekerjaan</h2>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi posisi: <span class="font-semibold text-blue-700">{{ $job->title }}</span></p>
    </div>
    <a href="{{ route('admin.jobs.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Kembali</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 p-6">
    <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Posisi</label>
                <input type="text" name="title" value="{{ old('title', $job->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <!-- Mengganti dropdown company_id menjadi input teks manual -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name', $job->company_name) }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('company_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Tambahan input untuk upload logo perusahaan dengan preview -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Perusahaan (Opsional)</label>
                @if($job->company_logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $job->company_logo) }}" alt="Logo {{ $job->company_name }}" class="h-12 object-contain border rounded p-1 bg-white">
                    </div>
                @endif
                <input type="file" name="company_logo" accept="image/jpeg,image/png,image/jpg" class="block w-full rounded-md border-gray-300 p-1.5 border shadow-sm bg-white text-sm">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah logo saat ini.</p>
                @error('company_logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori Pekerjaan</label>
                <select name="job_category_id" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('job_category_id', $job->job_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $job->location) }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Pendidikan Minimum</label>
                <select name="min_education" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach(['SMA/SMK', 'D3', 'S1/D4', 'S2', 'S3'] as $edu)
                        <option value="{{ $edu }}" {{ old('min_education', $job->min_education) == $edu ? 'selected' : '' }}>
                            {{ $edu }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Pengalaman Minimum (Tahun)</label>
                <input type="number" name="min_experience_years" value="{{ old('min_experience_years', $job->min_experience_years) }}" min="0" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Gaji Minimum (Rp)</label>
                <input type="number" name="min_salary" value="{{ old('min_salary', $job->min_salary) }}" min="0" class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Gaji Maksimum (Rp)</label>
                <input type="number" name="max_salary" value="{{ old('max_salary', $job->max_salary) }}" min="0" class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Pekerjaan</label>
                <select name="job_type" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach(['Full-time', 'Part-time', 'Magang', 'Freelance'] as $type)
                        <option value="{{ $type }}" {{ old('job_type', $job->job_type) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi Pekerjaan</label>
            <textarea name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $job->description) }}</textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Persyaratan Tambahan</label>
            <textarea name="requirements" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('requirements', $job->requirements) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Keterampilan yang Dibutuhkan (Skills)</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-gray-50 p-4 rounded-md border border-gray-200">
                @foreach($skills as $skill)
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" 
                            {{ in_array($skill->id, old('skills', $jobSkills)) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center bg-gray-50 p-4 rounded-md border border-gray-200">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $job->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
            <label for="is_active" class="ml-2 block text-sm font-medium text-gray-900">Lowongan Aktif (Centang agar dapat dilihat oleh pencari kerja)</label>
        </div>

        <div class="flex justify-end pt-5 border-t border-gray-200 space-x-3">
            <a href="{{ route('admin.jobs.index') }}" class="bg-white border border-gray-300 text-gray-700 px-6 py-2 rounded-md shadow-sm hover:bg-gray-50 font-medium">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md shadow-sm hover:bg-blue-700 font-medium">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection