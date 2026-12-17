<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Default Unsplash fallback image URL when no image is provided.
     */
    private const DEFAULT_IMAGE_URL = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80';

    /**
     * Display the news portal homepage with optional category filter and search.
     */
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('category', 'Semua'));
        if ($category === '' || $category === 'Beranda') {
            $category = 'Semua';
        }

        $search = trim((string) $request->query('q', ''));
        $isHome = in_array($category, ['Semua', 'Beranda'], true);

        $query = Article::query()->latest();

        if (! $isHome) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $articles = $query->get();

        if ($isHome && $search === '') {
            $featured = Article::query()
                ->where('featured', true)
                ->latest()
                ->take(3)
                ->get();

            if ($featured->count() < 3) {
                $fallbackFeatured = Article::query()
                    ->whereNotIn('id', $featured->pluck('id'))
                    ->latest()
                    ->take(3 - $featured->count())
                    ->get();

                $featured = $featured->concat($fallbackFeatured);
            }

            $rubrikHighlights = Article::query()
                ->whereIn('category', ['Investigasi', 'Perspektif', 'Humaniora', 'Lingkungan', 'Sastra', 'Opini'])
                ->latest()
                ->take(3)
                ->get();
        } else {
            $featured = collect();
            $rubrikHighlights = collect();
        }

        $trending = Article::query()
            ->orderByDesc('views')
            ->latest()
            ->take(5)
            ->get();

        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        $adminUsers = $isAdmin
            ? User::query()
                ->where('role', 'admin')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'created_at'])
            : collect();

        $adminArticles = $isAdmin
            ? Article::query()->latest()->get()
            : collect();

        return view('home', compact(
            'articles',
            'featured',
            'trending',
            'rubrikHighlights',
            'adminUsers',
            'adminArticles',
            'category',
            'search'
        ));
    }

    /**
     * Validate and store a newly created article in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);
        $paragraphs = $this->formatParagraphs($validated['content']);
        $author = trim((string) ($validated['author'] ?? ''));

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('articles', 'public');
            $image = asset('storage/'.$path);
        } elseif (! empty($validated['image_url'])) {
            $image = $validated['image_url'];
        } else {
            $image = self::DEFAULT_IMAGE_URL;
        }

        Article::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'author' => $author !== '' ? $author : 'Redaksi Talamau Press',
            'image' => $image,
            'excerpt' => $validated['excerpt'],
            'content' => $paragraphs,
            'featured' => $request->boolean('featured'),
            'views' => 0,
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Berita baru berhasil diterbitkan!');
    }

    /**
     * Validate and update the specified article in the database.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $this->validateArticle($request);
        $paragraphs = $this->formatParagraphs($validated['content']);
        $author = trim((string) ($validated['author'] ?? ''));

        if ($request->hasFile('image_file')) {
            $this->deleteLocalImage($article->image);
            $path = $request->file('image_file')->store('articles', 'public');
            $image = asset('storage/'.$path);
        } elseif (! empty($validated['image_url'])) {
            if ($validated['image_url'] !== $article->image) {
                $this->deleteLocalImage($article->image);
            }
            $image = $validated['image_url'];
        } else {
            $image = $article->image;
        }

        $article->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'author' => $author !== '' ? $author : 'Redaksi Talamau Press',
            'image' => $image,
            'excerpt' => $validated['excerpt'],
            'content' => $paragraphs,
            'featured' => $request->boolean('featured'),
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Delete the specified article from the database and clean up any local image file.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteLocalImage($article->image);
        $article->delete();

        return redirect()
            ->route('home')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Validate incoming article form data.
     *
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'featured' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Convert newline-separated plain text content into escaped HTML paragraphs.
     */
    private function formatParagraphs(string $content): string
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($content)) ?: [];
        $paragraphs = collect($lines)
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(fn (string $line): string => '<p>'.e($line).'</p>')
            ->implode('');

        if ($paragraphs === '') {
            return '<p>'.e($content).'</p>';
        }

        return $paragraphs;
    }

    /**
     * Delete an uploaded article image from the public storage disk if stored locally.
     */
    private function deleteLocalImage(?string $imageUrl): void
    {
        if ($imageUrl === null || $imageUrl === '') {
            return;
        }

        $urlPath = parse_url($imageUrl, PHP_URL_PATH);
        if (! is_string($urlPath)) {
            return;
        }

        $storagePrefix = '/storage/';
        $prefixPosition = strpos($urlPath, $storagePrefix);
        if ($prefixPosition === false) {
            return;
        }

        $relativePath = substr($urlPath, $prefixPosition + strlen($storagePrefix));
        if (str_starts_with($relativePath, 'articles/') && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
