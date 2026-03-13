<!DOCTYPE html>
<html>
<head>
    <title>Surat Rujukan - MindCare</title>
    <style>
        body { font-family: sans-serif; line-height: 1.5; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #4f46e5; margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        
        .content { margin: 0 20px; }
        .section { margin-bottom: 20px; }
        .label { font-weight: bold; width: 180px; display: inline-block; }
        
        .box { border: 1px solid #ddd; padding: 15px; border-radius: 5px; background: #f9fafb; margin-bottom: 20px; }
        .box-title { font-weight: bold; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 10px; display: block; }

        .footer { margin-top: 50px; text-align: right; }
        .signature { margin-top: 60px; font-weight: bold; }
        .date { font-size: 14px; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MindCare</h1>
        <p>Platform Layanan Kesehatan Mental Terintegrasi</p>
        <p>Surat Rujukan Pasien</p>
    </div>

    <div class="content">
        <div class="section">
            <p>Kepada Yth,</p>
            <p><strong>{{ $referralLetter->destination_doctor ?? 'Dokter / Tenaga Medis' }}</strong></p>
            <p>di <strong>{{ $referralLetter->destination_facility }}</strong></p>
        </div>

        <div class="section">
            <p>Dengan hormat,</p>
            <p>Mohon pemeriksaan dan penanganan lebih lanjut untuk pasien berikut:</p>
        </div>

        <div class="box">
            <span class="box-title">Identitas Pasien</span>
            <div><span class="label">Nama Lengkap:</span> {{ $referralLetter->client->name }}</div>
            <div><span class="label">Jenis Kelamin:</span> {{ $referralLetter->client->clientProfile->gender == 'male' ? 'Laki-laki' : ($referralLetter->client->clientProfile->gender == 'female' ? 'Perempuan' : '-') }}</div>
            <div><span class="label">Usia:</span> {{ $referralLetter->client->clientProfile->tgl_lahir ? \Carbon\Carbon::parse($referralLetter->client->clientProfile->tgl_lahir)->age . ' Tahun' : '-' }}</div>
        </div>

        <div class="section">
            <p><strong>Diagnosis Sementara / Masalah Utama:</strong></p>
            <p>{{ $referralLetter->diagnosis }}</p>
        </div>

        <div class="section">
            <p><strong>Alasan Rujukan:</strong></p>
            <p>{{ $referralLetter->reason }}</p>
        </div>

        @if($referralLetter->notes)
        <div class="section">
            <p><strong>Catatan Tambahan / Tindakan Sebelumnya:</strong></p>
            <p>{{ $referralLetter->notes }}</p>
        </div>
        @endif

        <div class="section">
            <p>Demikian surat rujukan ini kami buat untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
        </div>

        <div class="footer">
            <div class="date">Jakarta, {{ $referralLetter->created_at->format('d F Y') }}</div>
            <div class="signature">
                <p>Hormat Kami,</p>
                <br><br>
                <p>{{ $referralLetter->professional->name }}</p>
                <p style="font-weight: normal; font-size: 12px;">SIP: {{ $referralLetter->professional->professionalProfile->no_sipp }}</p>
            </div>
        </div>
    </div>
</body>
</html>
```
