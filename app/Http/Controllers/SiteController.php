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

        return back()->with('success', 'Thanks! Chromatide will follow up within one business day.');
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
            'interior-repaint' => [
                'title' => 'Interior Repaint',
                'summary' => 'Walls, ceilings, and trim with prep, primer, and sheen schedules.',
                'body' => 'Chromatide scopes each room so sheens and colors are intentional — bathrooms and halls do not get the same finish by accident.',
                'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1600&q=80',
            ],
            'exterior-paint' => [
                'title' => 'Exterior Paint',
                'summary' => 'Siding, trim, and fascia with scrape, prime, and weather windows.',
                'body' => 'Exterior work waits on humidity and dew points so coats cure instead of trapping moisture.',
                'image' => 'https://images.unsplash.com/photo-1589939705385-ef14d9b2c0d2?auto=format&fit=crop&w=1600&q=80',
            ],
            'cabinet-refinish' => [
                'title' => 'Cabinet Refinish',
                'summary' => 'Kitchen and bath cabinet coating with degrease and sanding protocols.',
                'body' => 'Cabinet jobs include dust control and cure times so doors do not stick after install.',
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80',
            ],
            'color-consult' => [
                'title' => 'Color Consult',
                'summary' => 'On-site samples and lighting notes before gallons are purchased.',
                'body' => 'We place samples in real rooms so evening lamps and southern light do not surprise you after the crew leaves.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'deck-stain' => [
                'title' => 'Deck Stain',
                'summary' => 'Clean, brighten, and stain decks with product matched to traffic and sun.',
                'body' => 'Deck staining includes prep for mildew and a maintenance note stored on the job.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-build-punch' => [
                'title' => 'New Build Punch Painting',
                'summary' => 'Touch-ups and punch lists for builders and listing prep.',
                'body' => 'Punch painting tracks rooms against builder lists so walkthroughs close faster.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
