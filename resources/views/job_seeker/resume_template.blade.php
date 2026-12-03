<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $user->name }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #222; margin: 0; padding: 0; font-size: 10pt; line-height: 1.4; }
        .cv-container { width: 100%; border-collapse: collapse; }
        .col-left { width: 35%; background-color: #f4f7f6; padding: 25px; vertical-align: top; }
        .col-right { width: 65%; padding: 25px; vertical-align: top; }
        
        .name-title { font-size: 20pt; font-weight: bold; color: #1e3a8a; text-transform: uppercase; margin-bottom: 5px; line-height: 1.1; }
        
        .section-title-left { font-size: 12pt; font-weight: bold; color: #1e3a8a; border-bottom: 2px solid #1e3a8a; margin-top: 20px; margin-bottom: 10px; padding-bottom: 4px; text-transform: uppercase; }
        .section-title-right { font-size: 13pt; font-weight: bold; color: #1e3a8a; border-bottom: 2px solid #1e3a8a; margin-top: 0; margin-bottom: 15px; padding-bottom: 4px; text-transform: uppercase; }
        .section-title-right-mt { margin-top: 25px; }

        .text-justify { text-align: justify; }
        
        .item-title { font-weight: bold; font-size: 11pt; color: #000; margin-top: 12px; }
        .item-subtitle { font-size: 9.5pt; color: #555; font-style: italic; margin-bottom: 5px; }
        
        ul { padding-left: 15px; margin-top: 5px; margin-bottom: 5px; }
        li { margin-bottom: 4px; }
        
        .contact-table { width: 100%; font-size: 9.5pt; margin-top: 10px; }
        .contact-table td { padding-bottom: 8px; vertical-align: top; }
        .contact-icon { width: 20px; font-weight: bold; color: #1e3a8a; }
    </style>
</head>
<body>

<table class="cv-container">
    <tr>
        <!-- KOLOM KIRI -->
        <td class="col-left">
            @if($profile->photo_path)
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="{{ public_path('storage/' . $profile->photo_path) }}" style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 3px solid #1e3a8a;">
                </div>
            @endif

            <div class="name-title" style="font-size: 18pt;">{{ $user->name }}</div>

            <div class="section-title-left">Tentang Saya</div>
            <div class="text-justify">
                {{ $profile->about_me ?? '-' }}
            </div>

            <div class="section-title-left">Kemampuan</div>
            <ul>
                @foreach($skills as $skill)
                    <li>{{ $skill->name }}</li>
                @endforeach
            </ul>

            <div class="section-title-left">Pendidikan</div>
            <div style="font-weight: bold; margin-top: 10px;">{{ $profile->education_level }} @if($profile->major) - {{ $profile->major }} @endif</div>
            <div style="font-size: 9pt; color: #555;">Tahun Lulus / Aktif</div>
        </td>

        <!-- KOLOM KANAN -->
        <td class="col-right">
            
            <div class="section-title-right">Pengalaman Kerja</div>
            @forelse($user->workExperiences as $work)
                <div class="item-title">{{ $work->position }}</div>
                <div class="item-subtitle">{{ $work->company_name }} | {{ $work->duration }}</div>
                <!-- Jika di masa depan Anda menambahkan field 'deskripsi_pekerjaan', letakkan loop li nya disini -->
            @empty
                <div class="text-justify color-gray">Belum ada pengalaman kerja.</div>
            @endforelse

            <div class="section-title-right section-title-right-mt">Pengalaman Organisasi</div>
            @forelse($user->organizationExperiences as $org)
                <div class="item-title">{{ $org->role }}</div>
                <div class="item-subtitle">{{ $org->organization_name }} | {{ $org->duration }}</div>
            @empty
                <div class="text-justify color-gray">Belum ada pengalaman organisasi.</div>
            @endforelse

            <div class="section-title-right section-title-right-mt">Sertifikasi</div>
            <div class="text-justify" style="padding-left: 15px;">
                {!! nl2br(e($profile->certifications ?? '-')) !!}
            </div>

            <div class="section-title-right section-title-right-mt">Kontak & Media Sosial</div>
            <table class="contact-table">
                <tr>
                    <td style="font-weight: bold; width: 70px;">Telp</td>
                    <td>: {{ $profile->phone_number ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Email</td>
                    <td>: {{ $user->email }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Alamat</td>
                    <td>: {{ $profile->address ?? $profile->preferred_location ?? '-' }}</td>
                </tr>
                @if($profile->instagram)
                <tr>
                    <td style="font-weight: bold;">Instagram</td>
                    <td>: {{ $profile->instagram }}</td>
                </tr>
                @endif
                @if($profile->github)
                <tr>
                    <td style="font-weight: bold;">GitHub</td>
                    <td>: {{ $profile->github }}</td>
                </tr>
                @endif
            </table>

        </td>
    </tr>
</table>

</body>
</html>