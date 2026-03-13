<!DOCTYPE html>
<html>
<head>
    <title>Hasil Tes Kesehatan Mental</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0;
        }
        .meta-info {
            margin-bottom: 30px;
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
        }
        .meta-info table {
            width: 100%;
        }
        .meta-info td {
            padding: 5px;
        }
        .result-box {
            border: 1px solid #e5e7eb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .result-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #111827;
        }
        .score-badge {
            display: inline-block;
            background-color: #4f46e5;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Hasil Tes Kesehatan Mental</h1>
        <p>MindCare Platform</p>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td><strong>Nama Klien:</strong> {{ $user->name }}</td>
                <td style="text-align: right;"><strong>Tanggal Tes:</strong> {{ $assessment->taken_at->format('d F Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="result-box">
        <div class="result-title">{{ $assessment->title }}</div>
        <div class="score-badge">Skor: {{ $assessment->score }}</div>
        <p><strong>Hasil Interpretasi:</strong><br> {{ $assessment->result }}</p>
        <p><strong>Rekomendasi:</strong><br> {{ $assessment->recommendation }}</p>
    </div>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem MindCare pada {{ now()->format('d F Y H:i') }}.<br>
        Hasil ini merupakan skrining awal dan bukan diagnosis medis resmi.</p>
    </div>
</body>
</html>