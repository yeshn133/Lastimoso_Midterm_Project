<x-layouts.app :title="__('Dashboard')">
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
                <p class="font-semibold">Please fix the errors below:</p>
            </div>
        @endif

        <!-- Cinematic Header Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-purple-900 to-slate-900 p-8 shadow-2xl">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djJoLTJ2LTJoMnptMCA0djJoLTJ2LTJoMnptLTQtNHYyaC0ydi0yaDJ6bTAgNHYyaC0ydi0yaDJ6bTQtNHYyaC0ydi0yaDJ6bTAgNHYyaC0ydi0yaDJ6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-20"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">🎬 Movie Collection</h1>
                    <p class="text-purple-200 text-lg">Manage your cinematic library</p>
                </div>
                <div class="hidden md:block">
                    <svg class="w-32 h-32 text-white/10" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stats Cards with Movie Theme -->
        <div class="grid auto-rows-min gap-6 md:grid-cols-3">
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100 uppercase tracking-wide">Total Movies</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $totalMovies }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-purple-600 to-pink-600 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-purple-100 uppercase tracking-wide">Total Genres</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $totalGenres }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-amber-600 to-orange-600 p-6 shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-amber-100 uppercase tracking-wide">Target Count</p>
                        <h3 class="mt-3 text-4xl font-bold text-white">{{ $targetCount }}</h3>
                    </div>
                    <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Movie Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-2xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800 shadow-xl">
            <div class="flex h-full flex-col p-6">

            <div class="mb-4 flex justify-end">
                <form method="GET" action="{{ route('movies.export') }}" class="inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    
                    <input type="hidden" name="genre_id" value="{{ request('genre_id') }}">
                
                    <button type="submit"
                            class="flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700 shadow-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export to PDF
                    </button>
                </form>
            </div>
                <!-- Add New Movie Form -->
                <div class="mb-8 rounded-xl border border-neutral-200 bg-gradient-to-br from-neutral-50 to-neutral-100 p-6 dark:border-neutral-700 dark:from-neutral-900/50 dark:to-neutral-800/50 shadow-lg">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 p-2">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100">Add New Movie</h2>
                    </div>
                    <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        <div>
                            <label for="title" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎬 Movie Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Enter movie name" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="runtime" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">⏱️ Runtime (minutes)</label>
                            <input type="number" name="runtime" id="runtime" value="{{ old('runtime') }}" placeholder="Enter Runtime" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('runtime')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="release_year" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">📅 Release Year</label>
                            <input type="number" name="release_year" id="release_year" value="{{ old('release_year') }}" placeholder="Enter release year" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            @error('release_year')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="genre_id" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎭 Genre</label>
                            <select name="genre_id" id="genre_id" class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                                <option value="">-- Select a Genre (Optional) --</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                                Movie Poster
                            </label>
                        
                            <div id="addPhotoPreview" class="mb-3"></div>
                        
                            <input
                                type="file"
                                id="add_photo"
                                name="photo"
                                accept="image/jpeg,image/png,image/jpg"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                            >
                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                                JPG, PNG or JPEG. Max 2MB.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:from-blue-700 hover:to-purple-700 hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                                ✨ Add Movie
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-xl border mb-10 border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                    <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">Search & Filter Movies</h2>
                
                    <form action="{{ route('dashboard') }}" method="GET" class="grid gap-4 md:grid-cols-3">

                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Search</label>
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Search by title or runtime..." 
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                    
                        <div class="md:col-span-1">
                            <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Filter by Genre</label>
                            <select 
                                name="genre_id" 
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                                <option value="">All Genres</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->id }}" {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    
                        <div class="md:col-span-1 flex items-end gap-3">
                            <button 
                                type="submit"
                                class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                            >
                                Apply Filters
                            </button>
                            <a href="{{ route('dashboard') }}" class="flex w-full items-center justify-center rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-50 focus:outline-none focus:ring-2 focus:ring-neutral-500/50 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-neutral-700">Clear</a>
                        </div>
                    
                    </form>
                </div>

                <!-- Movie Collection Grid -->
                <div class="flex-1 overflow-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100 flex items-center gap-2">
                            <span class="text-3xl">🎞️</span>
                            <span>Movie Collection</span>
                        </h2>
                        <span class="text-sm text-neutral-500 dark:text-neutral-400 font-medium">{{ $movies->count() }} {{ Str::plural('movie', $movies->count()) }}</span>
                    </div>

                    @if($movies->count() > 0)
                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach ($movies as $movie)
                                <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-neutral-50 to-neutral-100 dark:from-neutral-800 dark:to-neutral-900 border-2 border-neutral-200 dark:border-neutral-700 shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-blue-500">

                                    <div class="relative h-64 overflow-hidden bg-neutral-200 dark:bg-neutral-800">
                                        @if($movie->photo)
                                            <img 
                                                src="{{ asset('storage/' . $movie->photo) }}" 
                                                alt="{{ $movie->title }}" 
                                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                                            >
                                        @else
                                            <div class="absolute inset-0 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                                <span class="text-8xl font-black text-white/30 select-none uppercase">
                                                    {{ Str::upper(Str::substr($movie->title, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                        
                                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-4 pt-12">
                                            <h3 class="text-white font-bold text-lg line-clamp-2 drop-shadow-md">{{ $movie->title }}</h3>
                                        </div>
                                        <div class="absolute top-2 right-2">
                                            <span class="bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-2 py-1 rounded shadow-sm">{{ $movie->release_year }}</span>
                                        </div>
                                    </div>

                                    <div class="p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                                </svg>
                                                {{ $movie->genre->name }}
                                            </span>
                                            @if($movie->runtime)
                                                <span class="text-xs text-neutral-500 dark:text-neutral-400 font-medium">{{ $movie->runtime }} min</span>
                                            @endif
                                        </div>

                                        <div class="flex gap-2 mt-4 pt-4 border-t border-neutral-200 dark:border-neutral-700">
                                            <button onclick="editMovie({{ $movie->id }}, '{{ addslashes($movie->title) }}', {{ $movie->runtime ?? 'null' }}, {{ $movie->release_year }}, {{ $movie->genre_id ?? 'null' }}, '{{ $movie->photo }}')" class="flex-1 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-2 text-xs font-semibold text-white transition-all hover:from-blue-600 hover:to-blue-700 hover:shadow-md">
                                                ✏️ Edit
                                            </button>

                                            <form method="POST" action="{{ route('movies.destroy', $movie) }}" onsubmit="return confirm('Are you sure you want to trash {{ addslashes($movie->title) }}?')" class="flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-red-500 to-red-600 px-4 py-2 text-xs font-semibold text-white transition-all hover:from-red-600 hover:to-red-700 hover:shadow-md">
                                                    🗑️ Trash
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-neutral-700 dark:text-neutral-300 mb-2">No Movies Yet</h3>
                            <p class="text-neutral-500 dark:text-neutral-400">Start building your collection by adding your first movie!</p>
                        </div>
                    @endif
                </div>



            </div>
        </div>
    </div>

    <!-- Edit Movie Modal -->
    <div id="editMovieModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
        <div class="w-full max-w-2xl rounded-2xl border border-neutral-200 bg-white p-8 shadow-2xl dark:border-neutral-700 dark:bg-neutral-800 animate-in fade-in zoom-in duration-200">
            <div class="flex items-center gap-3 mb-6">
                <div class="rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 p-2">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-neutral-900 dark:text-neutral-100">Edit Movie</h2>
            </div>

            <form id="editMovieForm" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="edit_title" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎬 Movie Title</label>
                        <input type="text" id="edit_title" name="title" required
                               class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit_runtime" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">⏱️ Runtime (minutes)</label>
                        <input type="number" id="edit_runtime" name="runtime"
                               class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        @error('runtime')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit_release_year" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">📅 Release Year</label>
                        <input type="number" id="edit_release_year" name="release_year" required
                               class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                        @error('release_year')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit_genre_id" class="mb-2 block text-sm font-semibold text-neutral-700 dark:text-neutral-300">🎭 Genre</label>
                        <select id="edit_genre_id" name="genre_id"
                                class="w-full rounded-lg border-2 border-neutral-300 bg-white px-4 py-3 text-sm transition-all focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100">
                            <option value="">-- Select a Genre (Optional) --</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                            @endforeach
                        </select>
                        @error('genre_id')
                            <p class="mt-1 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Movie Poster
                    </label>
                
                    <div id="editPhotoPreview" class="mb-3"></div>
                    
                    <input
                        type="file"
                        id="edit_photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/jpg"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:file:bg-blue-900/20 dark:file:text-blue-400"
                    >
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">
                        Leave empty to keep current poster. JPG, PNG or JPEG. Max 2MB.
                    </p>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeEditMovieModal()"
                            class="rounded-lg border-2 border-neutral-300 px-6 py-3 text-sm font-semibold text-neutral-700 transition-all hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700">
                        Cancel
                    </button>

                    <button type="submit"
                            class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:from-blue-700 hover:to-purple-700 hover:shadow-xl">
                        ✨ Update Movie
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Function to show image preview
        function showImagePreview(input, previewContainer) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <div class="relative h-48 w-32 overflow-hidden rounded-lg border border-neutral-200 dark:border-neutral-700 shadow-md">
                            <img src="${e.target.result}" alt="Preview" class="h-full w-full object-cover">
                        </div>
                        <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Preview</p>
                    `;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Handle file input for Add Movie form
        document.getElementById('add_photo')?.addEventListener('change', function(e) {
            const previewContainer = document.getElementById('addPhotoPreview');
            showImagePreview(e.target, previewContainer);
        });

        // Handle file input for Edit Movie form
        document.getElementById('edit_photo')?.addEventListener('change', function(e) {
            const previewContainer = document.getElementById('editPhotoPreview');
            showImagePreview(e.target, previewContainer);
        });

        // Updated function signature to accept 'photo'
        function editMovie(id, title, runtime, releaseYear, genreId, photo) {
            const modal = document.getElementById('editMovieModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        
            // Update Form Action URL
            document.getElementById('editMovieForm').action = `{{ url('movies') }}/${id}`;
        
            // Populate Text Inputs
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_runtime').value = runtime ?? '';
            document.getElementById('edit_release_year').value = releaseYear;
            document.getElementById('edit_genre_id').value = genreId ?? '';
        
            // Reset file input
            document.getElementById('edit_photo').value = '';
        
            // Handle Photo Preview - use editPhotoPreview (modal's preview container)
            const previewContainer = document.getElementById('editPhotoPreview');
            
            // Check if photo exists and isn't the string "null"
            if (photo && photo !== 'null' && photo !== '') {
                previewContainer.innerHTML = `
                    <div class="relative h-60 w-80 overflow-hidden rounded-lg border border-neutral-200 dark:border-neutral-700 shadow-md">
                        <img src="/storage/${photo}" alt="Current Poster" class="h-full w-full object-cover">
                    </div>
                    <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-400">Current Poster</p>
                `;
            } else {
                previewContainer.innerHTML = `
                    <div class="flex h-32 w-24 items-center justify-center rounded-lg border border-dashed border-neutral-300 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800">
                        <span class="text-xs text-neutral-400 text-center px-2">No Poster Set</span>
                    </div>
                `;
            }
        }
    
        function closeEditMovieModal() {
            const modal = document.getElementById('editMovieModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            
            // Clear the preview when closing so it doesn't flash the old one next time
            const previewContainer = document.getElementById('editPhotoPreview');
            if(previewContainer) previewContainer.innerHTML = '';
            
            // Reset file input
            const fileInput = document.getElementById('edit_photo');
            if(fileInput) fileInput.value = '';
        }
    
        // Close modal when clicking outside
        document.getElementById('editMovieModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditMovieModal();
            }
        });
    
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditMovieModal();
            }
        });
    </script>

</x-layouts.app>
