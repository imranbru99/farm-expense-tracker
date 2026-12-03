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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Farm Expense Tracker',
                'category' => 'Agriculture',
                'blurb' => 'Field, Crop or herd, Irrigated, Channel, Handler, External reference',
                'body' => 'Lumenpost records Farm Expense Tracker for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Farm Expense Tracker',
                'category' => 'Agriculture',
                'blurb' => 'Account, Contact, Credit ok, Quantity, Amount, Tax',
                'body' => 'Lumenpost records Accounts · Farm Expense Tracker for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Lumenpost',
                'category' => 'Agriculture',
                'blurb' => 'Money record, Payer, Paid, Method, Chase on, Currency',
                'body' => 'Lumenpost records Money · Lumenpost for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Manila',
                'category' => 'Agriculture',
                'blurb' => 'Person, Role title, Station, Skill, Overtime ok, Badge',
                'body' => 'Lumenpost records Crew · Manila for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Farm Expense Tracker',
                'category' => 'Agriculture',
                'blurb' => 'Supplier, Supplier SKU, Pack quantity, Lead days, Preferred, Contract until',
                'body' => 'Lumenpost records Suppliers · Farm Expense Tracker for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Lumenpost',
                'category' => 'Agriculture',
                'blurb' => 'Entry, Time, Owner, Witness, Visible to the team, Next step',
                'body' => 'Lumenpost records Diary · Lumenpost for Farm Expense Tracker in Manila.',
                'image' => '',
            ],
        ];
    }
}
