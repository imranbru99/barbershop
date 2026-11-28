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

        return back()->with('success', 'Thanks! Ridgefade will confirm your chair shortly.');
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
            'skin-taper-fade' => [
                'title' => 'Skin / Taper Fade',
                'summary' => 'Precision fades with guard maps saved.',
                'body' => 'Ridgefade documents blend points so your next fade matches how you grow — not a new guess.',
                'image' => 'https://images.unsplash.com/photo-1585747860715-2ba37e789b80?auto=format&fit=crop&w=1600&q=80',
            ],
            'classic-cut' => [
                'title' => 'Classic Cut',
                'summary' => 'Scissor-forward cuts with clean necklines.',
                'body' => 'Classic work favors shape and texture over trendy extremes that fight your hair type.',
                'image' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'beard-trim' => [
                'title' => 'Beard Trim',
                'summary' => 'Shape, density balance, and cheek/neck lines.',
                'body' => 'Beard tickets note length goals so monthly visits stay consistent.',
                'image' => 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80',
            ],
            'hot-towel-shave' => [
                'title' => 'Hot-Towel Shave',
                'summary' => 'Traditional shave with prep and aftercare.',
                'body' => 'Hot-towel service includes prep oil, towel cycles, and calm aftercare — not a rushed blade pass.',
                'image' => 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1600&q=80',
            ],
            'kids-cut' => [
                'title' => 'Kids Cut',
                'summary' => 'Patient kids cuts with simple style notes.',
                'body' => 'We keep kids visits paced and calm with clear parent notes for next time.',
                'image' => 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=1600&q=80',
            ],
            'lineup-cleanup' => [
                'title' => 'Lineup Cleanup',
                'summary' => 'Edge-ups and shape-ups between full cuts.',
                'body' => 'Lineups keep the silhouette sharp when you are not due for a full fade.',
                'image' => 'https://images.unsplash.com/photo-1493256338651-d82f7acb2b38?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
