<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'ice cream portland alberta scoops',
            'a' => 'Scoopnest serves counter scoops and pints on Alberta Street. Call (503) 555-0261 or use the contact form.',
        ],
        [
            'q' => 'party catering scoop bar portland',
            'a' => 'Catering includes scoop bars, toppings, and staffing hours on one job record.',
        ],
        [
            'q' => 'wholesale ice cream cases cafes',
            'a' => 'Wholesale cases ship cold with lot codes for cafes and markets.',
        ],
        [
            'q' => 'gelato flight tasting portland',
            'a' => 'Gelato flights are portioned against case capacity for tasting seasonal runs.',
        ],
        [
            'q' => 'custom flavor development churn',
            'a' => 'Flavor R&D pilots capture dairy base, inclusions, and overrun before scaling.',
        ],
        [
            'q' => 'cost price catering ice cream',
            'a' => 'Catering quotes depend on guest count and staffing. Ask via contact for a scoop consult.',
        ],
        [
            'q' => 'hawthorne sellwood delivery area',
            'a' => 'We serve Portland neighborhoods including Alberta, Hawthorne, Sellwood, and Multnomah County.',
        ],
        [
            'q' => 'pint lot code allergen notes',
            'a' => 'Every pint logs churn day and allergens before it hits the case.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Scoopnest Creamery. We scoop small-batch ice cream in Portland, OR. Ask about catering, wholesale, or flavors — or call (503) 555-0261.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Scoopnest Creamery assistant for a Portland, OR ice cream shop. Be concise about scoops, catering, and wholesale. Never invent food-safety certifications.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Scoopnest Creamery assistant for a Portland, OR ice cream shop. Be concise about scoops, catering, and wholesale. Never invent food-safety certifications.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
