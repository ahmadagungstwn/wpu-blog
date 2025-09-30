@push('styles')
    <!-- Include stylesheet for Quill -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
@endpush
<!-- Modal content -->
<div class="max-w-4xl relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
    <!-- Modal header -->
    <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add Post</h3>
        <a href="{{ route('posts.index') }}"
            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0
                         111.414 1.414L11.414 10l4.293 4.293a1 1 0
                         01-1.414 1.414L10 11.414l-4.293
                         4.293a1 1 0 01-1.414-1.414L8.586 10
                         4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
            <span class="sr-only">Close modal</span>
        </a>
    </div>

    <!-- Modal body -->
    <form action="{{ route('posts.store') }}" method="POST" id="post-form">
        @csrf
        {{-- Title --}}
        <div class="mb-4">
            <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title</label>
            <input type="text" name="title" id="title"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                       focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 
                       dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
                       dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500
                       @error('title') border-red-500 @enderror"
                autofocus placeholder="Title" value="{{ old('title') }}">
            @error('title')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div class="mb-4">
            <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Category</label>
            <select name="category_id" id="category"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                       focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 
                       dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
                       dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500
                       @error('category_id') border-red-500 @enderror">
                <option value="">-- Select post category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Body --}}
        <div class="mb-4">
            <label for="body" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Body</label>

            <textarea name="body" id="body" rows="4"
                class="hidden block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 
                       focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 
                       dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 
                       dark:focus:border-primary-500 @error('body') border-red-500 @enderror"
                placeholder="Write post body here">{{ old('body') }}</textarea>
            <!-- Create the editor container -->
            <div id="editor">{!! old('body') !!}
            </div>
            @error('body')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 
                       focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg 
                       text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 
                       dark:focus:ring-primary-800">
            <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0
                         110 2h-3v3a1 1 0 11-2 0v-3H6a1
                         1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Add new post
        </button>
    </form>
</div>

@push('scripts')
    <!-- Include the Quill library -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <!-- Initialize Quill editor -->
    <script>
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write post body here...',
        });

        const postForm = document.getElementById('post-form');
        const postBody = document.getElementById('body');
        const quillEditor = document.querySelector('#editor');

        postForm.addEventListener('submit', function(event) {
            event.preventDefault();
            // Get HTML content from Quill editor   
            const content = quillEditor.children[0].innerHTML;
            postBody.value = content;
            postForm.submit();
        })
    </script>
@endpush
