<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Scoopnest will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'counter-scoops' => [
                'title' => 'Counter Scoops',
                'summary' => 'Single and double scoops with seasonal toppings from the Alberta parlor case.',
                'body' => 'Scoopnest rotates flavors by freezer lane and publishes allergens so guests know what is in the cone before they order.',
                'image' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'pint-sales' => [
                'title' => 'Pint Sales',
                'summary' => 'Take-home pints with lot codes for fridge rotation at home.',
                'body' => 'Pints leave with churn date and flavor notes so you can restock favorites without guessing.',
                'image' => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1600&q=80',
            ],
            'gelato-flight' => [
                'title' => 'Gelato Flight',
                'summary' => 'Three-scoop flights for tasting seasonal and limited gelato runs.',
                'body' => 'Flights are portioned against case capacity so peak hours still get honest scoop sizes.',
                'image' => 'https://images.unsplash.com/photo-1501443762994-82bd026d4b70?auto=format&fit=crop&w=1600&q=80',
            ],
            'party-catering' => [
                'title' => 'Party Catering',
                'summary' => 'Scoop bars, toppings, and staffing for birthdays and office events.',
                'body' => 'Catering kits and crew hours live on one job so you are not hunting cups mid-party.',
                'image' => 'https://images.unsplash.com/photo-1557142046-c704a3adf364?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Cases',
                'summary' => 'Case packs for cafes and markets with cold-chain ship notes.',
                'body' => 'Wholesale buyers get lot codes and freezer guidance with every delivery.',
                'image' => 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1600&q=80',
            ],
            'flavor-rd' => [
                'title' => 'Flavor R&D',
                'summary' => 'Pilot churns for collaborations and limited drops.',
                'body' => 'Pilot notes capture dairy base, inclusions, and target overrun before scaling.',
                'image' => 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
