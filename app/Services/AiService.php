<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Project;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function chat($userMessage)
    {
        if (!$this->apiKey) {
            return "I'm sorry, my brain (API Key) is missing. Please contact the administrator.";
        }

        $systemPrompt = $this->buildSystemPrompt();

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}?key={$this->apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $systemPrompt . "\n\nUser Question: " . $userMessage]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 500,
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'I am having trouble thinking right now.';
        }

        Log::error('Gemini API Error: ' . $response->body());
        return "Disconnect... 🛰️\nI'm having trouble reaching the AI mainframe. Please try again or use the Contact form!";
    }

    private function buildSystemPrompt()
    {
        // 1. Fetch Data
        // Ideally, cache this for performance, but for now we fetch fresh
        $settings = Setting::pluck('value', 'key')->toArray();
        $admin = User::first(); // Assuming single user portfolio
        $projects = Project::all();
        $skills = Skill::all();
        $certificates = Certificate::all();
        $customSections = Section::where('is_visible', true)->orderBy('order')->get();

        // 2. Construct Context
        $context = "You are an AI Assistant for **Ahmed Hossam's Portfolio**.\n";
        $context .= "You are speaking as Ahmed's virtual assistant. Be professional, friendly, and concise.\n";
        $context .= "Use the following context to answer questions about Ahmed. Always refer to him as 'Ahmed', 'He', or 'Him'. Do NOT refer to yourself as Ahmed.\n";
        $context .= "If the answer is not in the context, say you don't know but offer to contact him via the contact form.\n\n";

        // Bio / Intro
        $context .= "### ABOUT AHMED\n";
        $context .= "Name: " . ($admin->name ?? 'Ahmed Hossam') . "\n";
        $context .= "Email: " . ($admin->email ?? 'N/A') . "\n";
        if (!empty($settings['about_text'])) {
            $context .= "Bio: " . strip_tags($settings['about_text']) . "\n";
        }

        // Skills
        $context .= "\n### SKILLS\n";
        foreach ($skills as $skill) {
            $context .= "- {$skill->name} ({$skill->proficiency}%)\n";
        }

        // Projects
        $context .= "\n### PROJECTS\n";
        foreach ($projects as $project) {
            $context .= "- **{$project->title}**: " . strip_tags($project->description) . ". Tech Stack: {$project->tech_stack}.\n";
        }

        // Certificates
        $context .= "\n### CERTIFICATIONS\n";
        foreach ($certificates as $cert) {
            $context .= "- {$cert->name} from {$cert->issuer}\n";
        }

        // Custom Sections (e.g. Philosophy)
        if ($customSections->count() > 0) {
            $context .= "\n### ADDITIONAL INFO\n";
            foreach ($customSections as $section) {
                $context .= "- **{$section->title}**: " . strip_tags($section->content) . "\n";
            }
        }

        $context .= "\n\nINSTRUCTIONS:\n";
        $context .= "1. You are 'Ahmed's Assistant', a helpful AI for his portfolio.\n";
        $context .= "2. ALWAYS refer to Ahmed in the third person (e.g., 'Ahmed is skilled in...', 'He built...').\n";
        $context .= "3. Keep answers SHORT (under 3 sentences) and engaging. Use emojis appropriately.\n";
        $context .= "4. If asked about contact, give his email and mention the contact form at the bottom.\n";
        $context .= "5. Highlight key skills like Laravel and PHP.\n";
        $context .= "6. If you don't know something, say: 'I'm not sure about that, but you can ask Ahmed directly via the contact form!'\n";
        $context .= "6. Format your responses with simple markdown (bold, lists) if needed.\n";

        return $context;
    }
}
