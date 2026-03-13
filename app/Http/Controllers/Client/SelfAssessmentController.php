<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\SelfAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SelfAssessmentController extends Controller
{
    // Definisi pertanyaan dan konfigurasi tes (Hardcoded untuk kesederhanaan)
    private $tests = [
        'depression' => [
            'title' => 'Tes Tingkat Depresi (PHQ-9)',
            'description' => 'Kuesioner singkat untuk mendeteksi gejala depresi dan keparahannya.',
            'questions' => [
                'Kurang berminat atau bergairah dalam melakukan apapun',
                'Merasa murung, sedih, atau putus asa',
                'Sulit tidur atau tidur nyenyak, atau terlalu banyak tidur',
                'Merasa lelah atau kurang bertenaga',
                'Kurang nafsu makan atau terlalu banyak makan',
                'Kurang percaya diri — atau merasa bahwa Anda adalah orang yang gagal atau telah mengecewakan diri sendiri atau keluarga',
                'Sulit berkonsentrasi pada sesuatu, misalnya membaca koran atau menonton televisi',
                'Bergerak atau berbicara sangat lambat sehingga orang lain memperhatikannya. Atau sebaliknya - menjadi sangat gelisah atau tidak bisa diam',
                'Merasa lebih baik mati atau ingin melukai diri sendiri dengan cara apapun'
            ]
        ],
        'anxiety' => [
            'title' => 'Tes Tingkat Kecemasan (GAD-7)',
            'description' => 'Alat skrining untuk mengukur tingkat keparahan gangguan kecemasan umum.',
            'questions' => [
                'Merasa gugup, cemas, atau gelisah',
                'Tidak mampu menghentikan atau mengendalikan kekhawatiran',
                'Terlalu mengkhawatirkan berbagai hal',
                'Sulit santai',
                'Sangat gelisah sehingga sulit duduk diam',
                'Mudah jengkel atau uring-uringan',
                'Merasa takut seolah-olah sesuatu yang mengerikan akan terjadi'
            ]
        ]
    ];

    public function index()
    {
        $history = SelfAssessment::where('user_id', Auth::id())
            ->orderBy('taken_at', 'desc')
            ->paginate(5);
            
        return view('client.self_assessments.index', [
            'tests' => $this->tests,
            'history' => $history
        ]);
    }

    public function show($type)
    {
        if (!array_key_exists($type, $this->tests)) {
            abort(404);
        }

        return view('client.self_assessments.take', [
            'type' => $type,
            'test' => $this->tests[$type]
        ]);
    }

    public function store(Request $request, $type)
    {
        if (!array_key_exists($type, $this->tests)) {
            abort(404);
        }

        $questions = $this->tests[$type]['questions'];
        
        // Validasi input (0-3 untuk setiap pertanyaan)
        $rules = [];
        foreach ($questions as $index => $q) {
            $rules["q_$index"] = 'required|integer|min:0|max:3';
        }
        $request->validate($rules);

        // Hitung Skor Total
        $score = 0;
        foreach ($questions as $index => $q) {
            $score += $request->input("q_$index");
        }

        // Tentukan Hasil & Rekomendasi
        $result = '';
        $recommendation = '';

        if ($type === 'depression') {
            if ($score <= 4) {
                $result = 'Minimal / Tidak Ada Depresi';
                $recommendation = 'Kondisi mental Anda tampak stabil. Pertahankan gaya hidup sehat.';
            } elseif ($score <= 9) {
                $result = 'Depresi Ringan';
                $recommendation = 'Anda mungkin mengalami gejala ringan. Pantau suasana hati Anda dan pertimbangkan untuk berbicara dengan teman dekat.';
            } elseif ($score <= 14) {
                $result = 'Depresi Sedang';
                $recommendation = 'Gejala Anda cukup signifikan. Disarankan untuk berkonsultasi dengan psikolog untuk evaluasi lebih lanjut.';
            } elseif ($score <= 19) {
                $result = 'Depresi Agak Berat';
                $recommendation = 'Sangat disarankan untuk mencari bantuan profesional segera.';
            } else {
                $result = 'Depresi Berat';
                $recommendation = 'Segera hubungi profesional kesehatan mental atau layanan darurat jika Anda merasa tidak aman.';
            }
        } elseif ($type === 'anxiety') {
            if ($score <= 4) {
                $result = 'Kecemasan Minimal';
                $recommendation = 'Tingkat kecemasan Anda dalam batas wajar.';
            } elseif ($score <= 9) {
                $result = 'Kecemasan Ringan';
                $recommendation = 'Lakukan teknik relaksasi dan manajemen stres.';
            } elseif ($score <= 14) {
                $result = 'Kecemasan Sedang';
                $recommendation = 'Pertimbangkan konsultasi dengan profesional untuk strategi coping.';
            } else {
                $result = 'Kecemasan Berat';
                $recommendation = 'Disarankan untuk segera berkonsultasi dengan psikolog atau psikiater.';
            }
        }

        SelfAssessment::create([
            'user_id' => Auth::id(),
            'title' => $this->tests[$type]['title'],
            'score' => $score,
            'result' => $result,
            'recommendation' => $recommendation,
            'taken_at' => now(),
        ]);

        return redirect()->route('client.self_assessments.index')->with('success', 'Tes berhasil diselesaikan. Lihat hasil Anda di bawah.');
    }

    public function download(SelfAssessment $selfAssessment)
    {
        // Pastikan user hanya bisa download hasil miliknya sendiri
        if ($selfAssessment->user_id !== Auth::id()) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('client.self_assessments.download', [
            'assessment' => $selfAssessment,
            'user' => Auth::user()
        ]);

        return $pdf->download('Hasil-Tes-' . str_replace(' ', '-', $selfAssessment->title) . '-' . $selfAssessment->created_at->format('Ymd') . '.pdf');
    }
}