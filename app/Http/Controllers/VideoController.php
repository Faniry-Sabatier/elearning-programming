<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Video;
use App\Models\VideoProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    /**
     * Liste des vidéos (Vue Utilisateur)
     */
    public function index(Request $request)
    {
        $query = Video::active();

        if ($request->has('level') && $request->level !== 'all') {
            $query->byLevel($request->level);
        }

        if (!auth()->check() || !auth()->user()->isSubscribed()) {
            $query->where('access_level', 'free');
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $videos = $query->orderBy('order', 'asc')->orderBy('created_at', 'desc')->paginate(12);
        return view('videos.index', compact('videos'));
    }

    /**
     * Détails d'une vidéo (Utilise maintenant l'ID YouTube stocké dans video_file)
     */
    public function show(string $slug)
    {
        $video = Video::where('slug', $slug)->with(['user', 'lesson'])->firstOrFail();

        if (!$video->isAccessibleBy(auth()->user())) {
            return redirect()->route('subscription.plans')
                ->with('info', 'Cette vidéo nécessite un abonnement.');
        }

        $video->incrementViews();
        $progress = auth()->check() ? $video->getUserProgress(auth()->user()) : null;

        $relatedVideos = Video::active()
            ->where('id', '!=', $video->id)
            ->where('level', $video->level)
            ->take(3)
            ->get();

        return view('videos.show', compact('video', 'progress', 'relatedVideos'));
    }

    /**
     * Mise à jour de la progression (Appelé par le script YouTube IFrame API)
     */
    public function updateProgress(Request $request, Video $video)
    {
        $validated = $request->validate([
            'current_time' => 'required|integer|min:0',
            'watched_duration' => 'required|integer|min:0',
        ]);

        $progress = VideoProgress::firstOrNew([
            'user_id' => auth()->id(),
            'video_id' => $video->id,
        ]);

        $progress->updateProgress($validated['current_time'], $validated['watched_duration']);
        return response()->json(['success' => true]);
    }

    public function markCompleted(Video $video)
    {
        $progress = VideoProgress::firstOrNew([
            'user_id' => auth()->id(),
            'video_id' => $video->id,
        ]);

        $progress->markAsCompleted();
        return response()->json(['success' => true]);
    }

    // --- ADMIN METHODS ---

    public function adminIndex(Request $request)
    {
        $query = Video::with('user');
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }
        $videos = $query->latest()->paginate(20);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        $lessons = Lesson::active()->orderBy('order')->get();
        return view('admin.videos.create', compact('lessons'));
    }

    /**
     * ENREGISTREMENT : On stocke l'URL YouTube directement dans video_file
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:debutant,intermediaire,avance',
            'access_level' => 'required|in:free,subscribed',
            'video_file' => 'required|url', // On valide que c'est bien une URL YouTube
            'thumbnail' => 'nullable|image|max:5120',
            'lesson_id' => 'nullable|exists:lessons,id',
            'order' => 'nullable|integer|min:0',
        ]);

        // Gestion de la miniature (toujours stockée localement)
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('videos/thumbnails', 'public');
        }

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($request->title) . '-' . time();
        $validated['is_active'] = $request->has('is_active');
        $validated['duration'] = null; // Optionnel : à remplir manuellement si besoin

        Video::create($validated);

        return redirect()->route('admin.videos.index')->with('success', 'Vidéo YouTube ajoutée avec succès.');
    }

    public function destroy(Video $video)
    {
        // On ne supprime que la miniature, video_file est juste un lien texte
        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Vidéo supprimée.');
    }
}