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
                                <svg class="w-24 h-24 text-white/30" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/>
                                </svg>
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
                            
                            <form method="POST" action="{{ route('movies.destroy', $movie) }}" onsubmit="return confirm('Are you sure you want to delete {{ addslashes($movie->title) }}?')" class="flex-1">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-neutral-700 dark:text-neutral-300 mb-2">No Movies Yet</h3>
            <p class="text-neutral-500 dark:text-neutral-400">Start building your collection by adding your first movie!</p>
        </div>
    @endif
</div>