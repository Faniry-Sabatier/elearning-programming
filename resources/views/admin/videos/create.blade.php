@extends('layouts.app')

@section('title', 'Ajouter une vidéo - Admin')

@section('content')
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Ajouter une vidéo</h1>
                        <p class="text-gray-600 mt-2">Créez une nouvelle vidéo de formation via YouTube.</p>
                    </div>
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data"
                    id="videoForm">
                    @csrf

                    <div class="p-6 space-y-6">
                        <div class="space-y-6">
                            <h3 class="text-lg font-medium text-gray-900 border-b pb-4">Informations générales</h3>

                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Titre de la vidéo *
                                </label>
                                <input type="text" name="title" id="title"
                                    class="form-input w-full @error('title') border-red-500 @enderror"
                                    value="{{ old('title') }}" placeholder="Ex: Introduction à PHP" required>
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Description *
                                </label>
                                <textarea name="description" id="description" rows="4"
                                    class="form-textarea w-full @error('description') border-red-500 @enderror"
                                    placeholder="Décrivez le contenu de la vidéo..." required>{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Niveau *
                                    </label>
                                    <select name="level" id="level"
                                        class="form-select w-full @error('level') border-red-500 @enderror" required>
                                        <option value="">Sélectionnez un niveau</option>
                                        <option value="debutant" {{ old('level') == 'debutant' ? 'selected' : '' }}>Débutant
                                        </option>
                                        <option value="intermediaire"
                                            {{ old('level') == 'intermediaire' ? 'selected' : '' }}>Intermédiaire</option>
                                        <option value="avance" {{ old('level') == 'avance' ? 'selected' : '' }}>Avancé
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label for="access_level" class="block text-sm font-medium text-gray-700 mb-2">
                                        Niveau d'accès *
                                    </label>
                                    <select name="access_level" id="access_level"
                                        class="form-select w-full @error('access_level') border-red-500 @enderror" required>
                                        <option value="">Sélectionnez un accès</option>
                                        <option value="free" {{ old('access_level') == 'free' ? 'selected' : '' }}>Gratuit
                                        </option>
                                        <option value="subscribed"
                                            {{ old('access_level') == 'subscribed' ? 'selected' : '' }}>Premium</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6 pt-6 border-t">
                            <h3 class="text-lg font-medium text-gray-900">Contenu multimédia</h3>

                            {{-- CHAMP LIEN YOUTUBE (OBLIGATOIRE) --}}
                            <div>
                                <label for="video_file" class="block text-sm font-medium text-gray-700 mb-2">
                                    Lien de la vidéo YouTube *
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span
                                        class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                                        <i class="fab fa-youtube text-red-600"></i>
                                    </span>
                                    <input type="url" name="video_file" id="video_file"
                                        class="form-input flex-1 block w-full rounded-none rounded-r-md @error('video_file') border-red-500 @enderror"
                                        value="{{ old('video_file') }}" placeholder="https://www.youtube.com/watch?v=..."
                                        required>
                                </div>
                                @error('video_file')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- CHAMP MINIATURE --}}
                            <div>
                                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">
                                    Miniature (Image)
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary-500 transition-colors relative"
                                    id="thumbnailDropZone">
                                    <div class="space-y-1 text-center" id="thumbnailPreviewContainer">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                            viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 justify-center">
                                            <label for="thumbnail"
                                                class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500">
                                                <span id="thumbnailFileName">Télécharger une image</span>
                                                <input id="thumbnail" name="thumbnail" type="file" class="sr-only"
                                                    accept="image/*">
                                            </label>
                                            <p class="pl-1">ou glisser-déposer</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG jusqu'à 5MB</p>
                                    </div>
                                    <img id="thumbnailPreview" class="hidden max-h-48 rounded-lg object-cover"
                                        alt="Preview">
                                </div>
                                @error('thumbnail')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-6 pt-6 border-t">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="lesson_id" class="block text-sm font-medium text-gray-700 mb-2">Leçon
                                        associée</label>
                                    <select name="lesson_id" id="lesson_id" class="form-select w-full">
                                        <option value="">Aucune leçon</option>
                                        @foreach ($lessons as $lesson)
                                            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Ordre
                                        d'affichage</label>
                                    <input type="number" name="order" id="order" class="form-input w-full"
                                        value="{{ old('order', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active"
                                    class="h-4 w-4 text-primary-600 border-gray-300 rounded" checked>
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">Vidéo active</label>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t flex justify-end space-x-3">
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save mr-2"></i> Créer la vidéo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Gestion de la miniature uniquement
        const thumbnailInput = document.getElementById('thumbnail');
        const thumbnailFileName = document.getElementById('thumbnailFileName');
        const thumbnailPreview = document.getElementById('thumbnailPreview');
        const thumbnailPreviewContainer = document.getElementById('thumbnailPreviewContainer');
        const thumbnailDropZone = document.getElementById('thumbnailDropZone');

        thumbnailInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                thumbnailFileName.textContent = file.name;
                const url = URL.createObjectURL(file);
                thumbnailPreview.src = url;
                thumbnailPreview.classList.remove('hidden');
                thumbnailPreviewContainer.classList.add('hidden');
            }
        });

        // Drag and drop miniature
        thumbnailDropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            thumbnailDropZone.classList.add('border-primary-500');
        });
        thumbnailDropZone.addEventListener('dragleave', () => {
            thumbnailDropZone.classList.remove('border-primary-500');
        });
        thumbnailDropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            thumbnailDropZone.classList.remove('border-primary-500');
            const files = e.dataTransfer.files;
            if (files.length > 0 && files[0].type.startsWith('image/')) {
                thumbnailInput.files = files;
                thumbnailInput.dispatchEvent(new Event('change'));
            }
        });

        document.getElementById('videoForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Enregistrement...';
        });
    </script>
@endpush
