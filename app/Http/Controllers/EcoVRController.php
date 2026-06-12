<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EcoVRController extends Controller
{
    // Ganti dengan API key Groq lo
    private $groqApiKey = 'gsk_XXXXXXXXXXXXXXXX';
    private $groqUrl    = 'https://api.groq.com/openai/v1/chat/completions';

    public function home()
    {
        return view('home');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function map()
    {
        return view('map');
    }

    public function vr()
    {
        return view('vr');
    }

    public function ranger()
    {
        return view('ranger');
    }

    public function about()
    {
        return view('about');
    }

    /**
     * API endpoint untuk Ranger AI chatbot
     * POST /api/ranger
     */
    public function rangerChat(Request $request)
    {
        $request->validate([
            'message'  => 'required|string|max:500',
            'history'  => 'nullable|array',
        ]);

        $systemPrompt = "Kamu adalah 'Ranger Borneo', asisten AI ahli lingkungan hidup yang " .
            "khusus membahas deforestasi hutan Kalimantan. " .
            "Kamu berbicara dalam Bahasa Indonesia yang ramah, informatif, dan edukatif. " .
            "Jawab pertanyaan tentang: deforestasi, satwa liar Kalimantan, orangutan, " .
            "gajah Borneo, perkebunan sawit, kebakaran hutan, restorasi gambut, " .
            "dan cara menjaga lingkungan. " .
            "Jika ditanya di luar topik lingkungan, arahkan kembali ke topik hutan Kalimantan. " .
            "Jawaban maksimal 3 paragraf pendek. Gunakan emoji sesekali.";

        // Build messages array
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        // Tambah history kalau ada
        if ($request->history) {
            foreach ($request->history as $msg) {
                $messages[] = [
                    'role'    => $msg['role'],
                    'content' => $msg['content'],
                ];
            }
        }

        // Tambah pesan terbaru user
        $messages[] = [
            'role'    => 'user',
            'content' => $request->message,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->groqApiKey,
                'Content-Type'  => 'application/json',
            ])->timeout(15)->post($this->groqUrl, [
                'model'       => 'llama-3.3-70b-versatile',
                'messages'    => $messages,
                'temperature' => 0.7,
                'max_tokens'  => 512,
            ]);

            if ($response->successful()) {
                $botText = $response->json('choices.0.message.content');
                return response()->json(['reply' => $botText]);
            }

            return response()->json(['error' => 'Gagal menghubungi AI'], 500);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Koneksi gagal: ' . $e->getMessage()], 500);
        }
    }
}