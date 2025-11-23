<x-layouts.app :title="__('Genres')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <!-- Success/Error Notifications -->
        @if (session('success'))
            <div id="success-message" class="relative overflow-hidden rounded-lg bg-gradient-to-r from-green-500 to-emerald-600 text-white p-4 mb-4 shadow-lg border-l-4 border-green-300" role="alert">
                <div class="flex items-center gap-3">
                    <svg class="h-6 w-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            </div>
        @endif
        <script>
            setTimeout(() => {
                const msg = document.getElementById('success-message');
                if (msg) {
                    msg.style.transition = 'opacity 0.5s ease-out';
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500);
                }
            }, 3000);
        </script>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-lg shadow-md" role="alert">
                <p class="font-semibold mb-2">Please fix the errors below:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Cinematic Header Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-900 via-purple-900 to-pink-900 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djJoLTJ2LTJoMnptMCA0djJoLTJ2LTJoMnptLTQtNHYyaC0ydi0yaDJ6bTAgNHYyaC0ydi0yaDJ6bTQtNHYyaC0ydi0yaDJ6bTAgNHYyaC0ydi0yaDJ6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-20"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">🎭 Movie Genres</h1>
                    <p class="text-purple-200 text-lg">Organize your collection by category</p>
                </div>
                <div class="hidden md:block">
                    <svg class="w-32 h-32 text-white/10" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-6 md:grid-cols-3">
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-800 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-indigo-100 uppercase tracking-wide">Total Genres</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $genres->count() }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-purple-600 to-pink-600 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-purple-100 uppercase tracking-wide">Total Movies</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $genres->sum('movies_count') }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-rose-600 to-orange-600 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-rose-100 uppercase tracking-wide">Avg Movies/Genre</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $genres->count() > 0 ? round($genres->sum('movies_count') / $genres->count(), 1) : 0 }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Genre Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-2xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800 shadow-xl">
            <div class="flex h-full flex-col p-6">
                <!-- Add New Genre Form -->
                <div class="mb-8 rounded-xl border border-neutral-200 bg-gradient-to-br from-neutral-50 to-neutral-100 p-6 dark:border-neutral-700 dark:from-neutral-900/50 dark:to-neutral-800/50 shadow-lg">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 p-2">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100">Add New Genre</h2>
                    </div>
                    <form method="POST" action="{{ route('genres.store') }}" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎭 Genre Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g., Action, Comedy, Drama" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="description" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">📝 Description</label>
                            <input type="text" name="description" id="description" value="{{ old('description') }}" placeholder="Optional description" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('description')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" class="rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:from-indigo-700 hover:to-purple-700 hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-4 focus:ring-indigo-500/20">
                                ✨ Add Genre
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Genre Collection Grid -->
                <div class="flex-1 overflow-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100 flex items-center gap-2">
                            <span class="text-3xl">🏷️</span>
                            <span>Genre Collection</span>
                        </h2>
                        <span class="text-sm text-neutral-500 dark:text-neutral-400 font-medium">{{ $genres->count() }} {{ Str::plural('genre', $genres->count()) }}</span>
                    </div>
                    
                    @if($genres->count() > 0)
                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach ($genres as $genre)
                                <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-neutral-800 dark:to-neutral-900 border-2 border-neutral-200 dark:border-neutral-700 shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-indigo-500">
                                    <!-- Genre Header with Gradient -->
                                    <div class="relative h-32 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 overflow-hidden">
                                        <div class="absolute inset-0 bg-black/20"></div>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <svg class="w-16 h-16 text-white/30" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                                            <h3 class="text-white font-bold text-xl">{{ $genre->name }}</h3>
                                        </div>
                                    </div>
                                    
                                    <!-- Genre Details -->
                                    <div class="p-4">
                                        @if($genre->description)
                                            <p class="text-sm text-neutral-600 dark:text-neutral-400 mb-3 line-clamp-2">{{ $genre->description }}</p>
                                        @else
                                            <p class="text-sm text-neutral-400 dark:text-neutral-500 italic mb-3">No description</p>
                                        @endif
                                        
                                        <div class="flex items-center justify-between mb-4 p-3 rounded-lg bg-indigo-50 dark:bg-indigo-900/20">
                                            <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300 uppercase tracking-wide">Movies</span>
                                            <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">{{ $genre->movies_count }}</span>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="flex gap-2 pt-4 border-t border-neutral-200 dark:border-neutral-700">
                                            <button onclick="editGenre({{ $genre->id }}, '{{ addslashes($genre->name) }}', '{{ addslashes($genre->description ?? '') }}')" class="flex-1 rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 px-4 py-2 text-xs font-semibold text-white transition-all hover:from-indigo-600 hover:to-indigo-700 hover:shadow-md">
                                                ✏️ Edit
                                            </button>
                                            <form method="POST" action="{{ route('genres.destroy', $genre) }}" onsubmit="return confirm('Are you sure you want to delete {{ addslashes($genre->name) }}? This will set all associated movies\' genre to null.')" class="flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-red-500 to-red-600 px-4 py-2 text-xs font-semibold text-white transition-all hover:from-red-600 hover:to-red-700 hover:shadow-md">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <div class="rounded-full bg-neutral-100 dark:bg-neutral-800 p-6 mb-4">
                                <svg class="w-16 h-16 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-neutral-700 dark:text-neutral-300 mb-2">No Genres Yet</h3>
                            <p class="text-neutral-500 dark:text-neutral-400">Start organizing your movies by adding your first genre!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Genre Modal -->
    <div id="editGenreModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
        <div class="w-full max-w-2xl rounded-2xl border border-neutral-200 bg-white p-8 shadow-2xl dark:border-neutral-700 dark:bg-neutral-800 animate-in fade-in zoom-in duration-200">
            <div class="flex items-center gap-3 mb-6">
                <div class="rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 p-2">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100">Edit Genre</h2>
            </div>

            <form id="editGenreForm" method="POST">
                @csrf
                @method('PUT')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="edit_name" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎭 Genre Name</label>
                        <input type="text" id="edit_name" name="name" required
                               class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit_description" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">📝 Description</label>
                        <input type="text" id="edit_description" name="description"
                               class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        @error('description')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeEditGenreModal()"
                            class="rounded-lg border-2 border-neutral-300 px-6 py-3 text-sm font-semibold text-neutral-700 transition-all hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">
                        Cancel
                    </button>

                    <button type="submit"
                            class="rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:from-indigo-700 hover:to-purple-700 hover:shadow-xl">
                        ✨ Update Genre
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editGenre(id, name, description) {
            const modal = document.getElementById('editGenreModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('editGenreForm').action = `{{ url('genres') }}/${id}`;

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description ?? '';
        }

        function closeEditGenreModal() {
            const modal = document.getElementById('editGenreModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modal when clicking outside
        document.getElementById('editGenreModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditGenreModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditGenreModal();
            }
        });
    </script>

</x-layouts.app>
