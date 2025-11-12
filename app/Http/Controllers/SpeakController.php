<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class SpeakController extends Controller
{
    public function index()
    {
        return view('speak');
    }

    public function speak(Request $request)
    {
        $apiKey = env('ELEVENLABS_API_KEY');
        
        $voiceId = '21m00Tcm4TlvDq8ikWAM'; 

        $textToSpeak = $request->input('text');

        $response = Http::withoutVerifying()->withHeaders([
            'xi-api-key' => $apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'audio/mpeg',
        ])->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
            'text' => $textToSpeak,
            'model_id' => 'eleven_multilingual_v2',
            'voice_settings' => [
                'stability' => 0.75,
                'similarity_boost' => 0.75,
            ],
        ]);

        if ($response->successful()) {
            $audioData = $response->body();

            $audioBase64 = base64_encode($audioData);

            return view('speak', [
                'audioBase64' => $audioBase64,
            ]);
        } else {
            return back()->with('error', 'Erro ao gerar áudio.');
        }
        
        dd($response->body());
    }
}