<x-home.layout :title="$title">
    @php
        $colors = ['bg-red-100', 'bg-blue-100', 'bg-green-100', 'bg-yellow-100', 'bg-purple-100'];
    @endphp

    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-sm text-center lg:mb-16 mb-8">
                <h2 class="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                    Our Blog
                </h2>
                <p class="font-light text-gray-500 sm:text-xl dark:text-gray-400">
                    We use an agile approach to test assumptions and connect with the needs of your
                    audience early and often.
                </p>
            </div>

            <!-- Search Form -->
            <form class="mb-8 max-w-md mx-auto">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}" />
                @endif

                @if (request('author'))
                    <input type="hidden" name="author" value="{{ request('author') }}" />
                @endif

                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="search" id="default-search" name="search" value="{{ request('search') }}"
                        class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                        placeholder="Search posts..." />
                    <button type="submit"
                        class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
                        Search
                    </button>
                </div>
            </form>

            <!-- Posts Grid -->
            <div class="grid gap-8 lg:grid-cols-3">
                @forelse ($posts as $post)
                    <article
                        class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                        @php
                            $colorClass = $colors[$post->category->id % count($colors)] ?? 'bg-gray-100';
                        @endphp

                        <div class="flex justify-between items-center mb-5 text-gray-500">
                            <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"
                                class="{{ $colorClass }} text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded">
                                <svg class="mr-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1
                                             1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1
                                             1 0 00-1.447-.894l-2 1z"></path>
                                </svg>
                                {{ $post->category->name ?? 'Uncategorized' }}
                            </a>
                            <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                            <a href="{{ route('blog.detail', $post) }}">
                                {{ Str::limit($post->title, 30) }}
                            </a>
                        </h2>
                        <a href="{{ route('blog.index', ['author' => $post->author->username]) }}"
                            class="flex items-center space-x-2 mb-2">
                            <img class="w-6 h-6 rounded-full"
                                src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.jpg') }}"
                                alt="{{ $post->author->name }}">
                            <span class="text-sm font-medium dark:text-white underline">
                                {{ $post->author->name }}
                            </span>
                        </a>
                        <div class="mb-5 font-light text-gray-500 dark:text-gray-400">
                            {!! Str::limit($post->body, 100) !!}
                        </div>

                        <div class="flex justify-end">
                            <a href="{{ route('blog.detail', $post) }}"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-black rounded-lg hover:bg-gray-700">
                                Read More
                                <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6
                                        6a1 1 0 010 1.414l-6 6a1 1 0
                                        01-1.414-1.414L14.586 11H3a1 1
                                        0 110-2h11.586l-4.293-4.293a1 1
                                        0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 flex flex-col items-center justify-center py-20 text-center">
                        <svg class="w-16 h-16 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15
                                   10h.01M21 12a9 9 0 11-18 0 9 9
                                   0 0118 0z"></path>
                        </svg>
                        <p class="mt-4 text-lg font-bold text-gray-800 dark:text-white">
                            No posts found
                        </p>
                        <p class="mt-2 text-gray-500 dark:text-gray-400">
                            Try adjusting your search or filter to find what you’re looking for.
                        </p>
                        <a href="{{ route('blog.index') }}"
                            class="mt-6 px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            ← Back to Blog
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
</x-home.layout>
