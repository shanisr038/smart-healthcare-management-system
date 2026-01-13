<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SymptomController extends Controller
{
    public function index()
    {
        return view('symptoms.index');
    }

    public function check(Request $request)
    {
        $request->validate([
            'symptoms' => 'required|string|max:500'
        ]);

        $prompt = "Patient described these symptoms: " . $request->symptoms . 
                  ". Suggest possible medical conditions and advice (for educational purposes only).";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY')
            ])->post('https://api.openai.com/v1/completions', [
                'model' => 'text-davinci-003',
                'prompt' => $prompt,
                'temperature' => 0.7,
                'max_tokens' => 200
            ]);

            $result = $response->json();
            $advice = $result['choices'][0]['text'] ?? 'No suggestion available.';

        } catch (\Exception $e) {
            $advice = 'Error retrieving suggestion. Please try again later.';
        }

        return view('symptoms.result', [
            'advice' => trim($advice),
            'symptoms' => $request->symptoms
        ]);
    }
}
