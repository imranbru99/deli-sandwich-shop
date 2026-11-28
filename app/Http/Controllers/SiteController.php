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

        return back()->with('success', 'Thanks! Ryehold will follow up within one business day.');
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
            'counter-sandwich' => [
                'title' => 'Counter Sandwich',
                'summary' => 'Made-to-order sandwiches with daily bread and sliced meats.',
                'body' => 'Ryehold timestamps rush tickets so guests know when the board clears — not a vague wait.',
                'image' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=1600&q=80',
            ],
            'catering-platter' => [
                'title' => 'Catering Platter',
                'summary' => 'Party platters with protein counts locked before morning slice.',
                'body' => 'Platters include allergen cards and pickup windows on one job record.',
                'image' => 'https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=1600&q=80',
            ],
            'boxed-lunch' => [
                'title' => 'Boxed Lunch',
                'summary' => 'Individual boxes for offices and crews with dietary flags.',
                'body' => 'Boxed lunches batch against headcount so you are not short at noon.',
                'image' => 'https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1600&q=80',
            ],
            'specialty-rye-build' => [
                'title' => 'Specialty Rye Build',
                'summary' => 'Signature rye sandwiches with house pickles and mustard.',
                'body' => 'Specialty builds use the same slice log as the counter for consistency.',
                'image' => 'https://images.unsplash.com/photo-1603048297172-c92544798d5a?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cold-cuts' => [
                'title' => 'Wholesale Cold Cuts',
                'summary' => 'Sliced meats and cheeses for nearby cafes by the pound.',
                'body' => 'Wholesale orders include lot notes and pickup windows for cafe kitchens.',
                'image' => 'https://images.unsplash.com/photo-1550507992-205951d6754a?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-lunch-drop' => [
                'title' => 'Private Lunch Drop',
                'summary' => 'Scheduled drops for studios and offices with recurring invoices.',
                'body' => 'Routes and door codes live on the order — not a last-minute call.',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
