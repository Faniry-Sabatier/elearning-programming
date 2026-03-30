@extends('layouts.app')

@section('title', $video->title . ' - CodeLearn')

@section('content')
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center text-sm text-gray-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Accueil</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('videos.index') }}" class="hover:text-primary-600">Vidéos</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-900">{{ $video->title }}</span>
            </nav>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Video Player -->
                    <div class="bg-black rounded-xl overflow-hidden mb-6">
                        @if (str_contains($video->video_file, 'youtube.com') || str_contains($video->video_file, 'youtu.be'))
                            @php
                                // Extraction de l'ID YouTube
preg_match(
    '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                                    $video->video_file,
                                    $matches,
                                );
                                $youtubeId = $matches[1] ?? $video->video_file;
                            @endphp
                            <div class="aspect-video">
                                <div id="youtube-player" class="w-full h-full" data-video-id="{{ $video->id }}"
                                    data-youtube-id="{{ $youtubeId }}"
                                    @if ($progress) data-current-time="{{ $progress->current_time }}" @endif>
                                </div>
                            </div>
                        @else
                            <video id="video-player" class="w-full aspect-video" controls
                                poster="{{ $video->thumbnail_url }}">
                                <source src="{{ route('videos.stream', $video) }}" type="video/mp4">
                            </video>
                        @endif
                    </div>

                    <!-- Video Info -->
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="badge badge-{{ $video->level_badge_color }}">
                                        {{ $video->level_display }}
                                    </span>
                                    @if ($video->access_level == 'subscribed')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-crown mr-1"></i> Premium
                                        </span>
                                    @endif
                                </div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $video->title }}</h1>
                            </div>
                        </div>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <span class="mr-4"><i class="fas fa-eye mr-1"></i> {{ $video->views_count }} vues</span>
                            @if ($video->duration)
                                <span class="mr-4"><i class="fas fa-clock mr-1"></i>
                                    {{ $video->duration_display }}</span>
                            @endif
                        </div>

                        <p class="text-gray-600">{{ $video->description }}</p>
                    </div>

                    <!-- Progress -->
                    @if ($progress)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="font-bold text-gray-900 mb-4">Votre progression</h3>
                            <div class="flex items-center">
                                <div class="flex-1 mr-4">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-primary-500 h-2 rounded-full transition-all duration-300"
                                            style="width: {{ $progress->progress_percentage }}%"></div>
                                    </div>
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-700">{{ $progress->progress_percentage }}%</span>
                            </div>
                            @if ($progress->is_completed)
                                <div class="mt-4 p-4 bg-success-50 border-l-4 border-success-500 rounded-lg">
                                    <p class="text-success-700">
                                        <i class="fas fa-check-circle mr-2"></i> Vidéo terminée !
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Video Info -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Informations</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Niveau</span>
                                <span class="font-medium">{{ $video->level_display }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Durée</span>
                                <span class="font-medium">{{ $video->duration_display ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Vues</span>
                                <span class="font-medium">{{ $video->views_count }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Related Videos -->
                    @if ($relatedVideos->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="font-bold text-gray-900 mb-4">Vidéos similaires</h3>
                            <div class="space-y-3">
                                @foreach ($relatedVideos as $related)
                                    <a href="{{ route('videos.show', $related->slug) }}" class="block">
                                        <div class="flex space-x-3">
                                            <div class="w-24 h-16 bg-gray-900 rounded-lg overflow-hidden flex-shrink-0">
                                                @if ($related->thumbnail)
                                                    <img src="{{ $related->thumbnail_url }}" alt="{{ $related->title }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div
                                                        class="w-full h-full bg-gradient-to-br from-primary-500 to-secondary-600 flex items-center justify-center">
                                                        <i class="fas fa-play text-white/50"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900 text-sm line-clamp-2">
                                                    {{ $related->title }}</div>
                                                @if ($related->duration)
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        {{ $related->duration_display }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Author -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Auteur</h3>
                        <div class="flex items-center">
                            <div
                                class="w-12 h-12 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                {{ substr($video->user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <div class="font-medium text-gray-900">{{ $video->user->name }}</div>
                                <div class="text-sm text-gray-500">Formateur</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://www.youtube.com/iframe_api"></script>
    <script>
        let player;
        let lastUpdate = 0;
        const playerContainer = document.getElementById('youtube-player');

        // Cette fonction est appelée automatiquement par l'API YouTube
        function onYouTubeIframeAPIReady() {
            if (!playerContainer) return;

            const youtubeId = playerContainer.dataset.youtubeId;
            const startTime = Math.floor(parseFloat(playerContainer.dataset.currentTime)) || 0;

            player = new YT.Player('youtube-player', {
                height: '100%',
                width: '100%',
                videoId: youtubeId,
                playerVars: {
                    'start': startTime,
                    'modestbranding': 1,
                    'rel': 0
                },
                events: {
                    'onStateChange': onPlayerStateChange
                }
            });
        }

        function onPlayerStateChange(event) {
            // Si la vidéo joue (YT.PlayerState.PLAYING = 1)
            if (event.data == YT.PlayerState.PLAYING) {
                setInterval(() => {
                    const currentTime = player.getCurrentTime();
                    const now = Date.now();

                    if (now - lastUpdate > 5000) { // Sauvegarde toutes les 5 secondes
                        updateProgress(currentTime, currentTime);
                        lastUpdate = now;
                    }
                }, 1000);
            }

            // Si la vidéo est finie (YT.PlayerState.ENDED = 0)
            if (event.data == YT.PlayerState.ENDED) {
                markCompleted();
            }
        }

        async function updateProgress(currentTime, watchedDuration) {
            try {
                await fetch('{{ route('videos.progress', $video) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        current_time: Math.floor(currentTime),
                        watched_duration: Math.floor(watchedDuration)
                    })
                });
            } catch (error) {
                console.error('Erreur progression:', error);
            }
        }

        async function markCompleted() {
            try {
                await fetch('{{ route('videos.complete', $video) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
            } catch (error) {
                console.error('Erreur complétion:', error);
            }
        }
    </script>
@endpush
