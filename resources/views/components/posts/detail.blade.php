<div class="max-w-4xl mx-auto my-12 px-4">
    <!-- Kategori -->
    <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="flex justify-end mb-4">
        <span
            class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded dark:bg-blue-900 dark:text-blue-300">
            {{ $post->category->name ?? 'Uncategorized' }}
        </span>
    </a>

    <!-- Judul -->
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
        {{ $post->title }}
    </h1>

    <!-- Penulis & Tanggal -->
    <a href="{{ route('blog.index', ['author' => $post->author->username]) }}"
        class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 hover:text-primary-500 transition-colors duration-200 mb-6">
        <span class="text-gray-400">By</span>
        <img class="w-7 h-7 rounded-full ring-2 ring-gray-200 dark:ring-gray-700"
            src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.jpg') }}"
            alt="{{ $post->author->name }}">
        <span class="font-semibold text-gray-800 dark:text-gray-200 hover:underline">
            {{ $post->author->name }}
        </span>
        <span class="text-gray-400">•</span>
        <span class="text-gray-500 dark:text-gray-400">
            {{ $post->created_at->diffForHumans() }}
        </span>
    </a>

    <!-- Gambar utama -->
    <img src="https://picsum.photos/1200/500?random={{ $post->id }}" alt="{{ $post->title }}"
        class="w-full rounded-lg shadow-md mb-6" />

    <!-- Konten -->
    <div class="prose max-w-none dark:prose-invert">
        {!! nl2br(e($post->body)) !!}
    </div>

    <!-- Tombol back -->
    <div class="mt-8 flex items-center space-x-4">
        <a href="{{ url('/posts') }}"
            class="px-4 py-2 text-sm font-medium text-white bg-black rounded-lg hover:bg-gray-700">
            ← Back to Blog
        </a>
        @auth
            {{-- @if (auth()->id() === $post->author_id)  --}}
            <!-- Tombol Edit -->
            <a {{-- href="{{ route('posts.edit', $post) }}" --}}
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-500">
                Edit
            </a>

            <!-- Tombol Delete -->
            <form {{-- action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin hapus post ini?');" --}}>
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-500">
                    Delete
                </button>
            </form>
            {{-- @endif --}}
        @endauth
        </>
    </div>
