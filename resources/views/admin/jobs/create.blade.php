@extends('layouts.admin')
@section('title', 'Tambah Lowongan - CareerMatch')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Tambah Lowongan Baru</h2>
    </div>
    <a href="{{ route('admin.jobs.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Kembali</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 p-6">
    <form action="{{ route('admin.jobs.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Posisi</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <!-- Mengganti dropdown company_id menjadi input teks manual -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('company_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Tambahan input untuk upload logo perusahaan -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Logo Perusahaan (Opsional)</label>
                <input type="file" name="company_logo" accept="image/jpeg,image/png,image/jpg" class="mt-1 block w-full rounded-md border-gray-300 p-1.5 border shadow-sm bg-white">
                @error('company_logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori Pekerjaan</label>
                <select name="job_category_id" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('job_category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                <input type="text" name="location" value="{{ old('location') }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('location') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Pendidikan Minimum</label>
                <select name="min_education" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                    @foreach(['SMA/SMK', 'D3', 'S1/D4', 'S2', 'S3'] as $edu)
                        <option value="{{ $edu }}">{{ $edu }}</option>
                    @endforeach
                </select>
                @error('min_education') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Pengalaman Minimum (Tahun)</label>
                <input type="number" name="min_experience_years" value="{{ old('min_experience_years', 0) }}" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('min_experience_years') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gaji Minimum (Rp)</label>
                <input type="number" name="min_salary" value="{{ old('min_salary') }}" class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('min_salary') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gaji Maksimum (Rp)</label>
                <input type="number" name="max_salary" value="{{ old('max_salary') }}" class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                @error('max_salary') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe Pekerjaan</label>
                <select name="job_type" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">
                    @foreach(['Full-time', 'Part-time', 'Magang', 'Freelance'] as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
                @error('job_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi Pekerjaan</label>
            <textarea name="description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Persyaratan Tambahan</label>
            <textarea name="requirements" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 p-2 border shadow-sm">{{ old('requirements') }}</textarea>
            @error('requirements') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Keterampilan yang Dibutuhkan (Skills)</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                @foreach($skills as $skill)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">{{ $skill->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('skills') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded border-gray-300 text-blue-600 shadow-sm">
            <label for="is_active" class="ml-2 block text-sm text-gray-900">Lowongan Aktif (Dapat dilihat pencari kerja)</label>
        </div>

        <div class="flex justify-end pt-4 border-t">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md shadow hover:bg-blue-700">Simpan Lowongan</button>
        </div>
    </form>
</div>
@endsection