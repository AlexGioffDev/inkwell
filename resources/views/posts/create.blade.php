<x-layout>
    <x-slot:title>
        Inkwell | Create a new Post
    </x-slot:title>
    <div class="flex flex-col items-center gap-2">
        <h1 class="text-stone-800 font-black">Create a New Post</h1>
        <form class="flex flex-col gap-2 items-center" action="{{ route('posts.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex flex-col  gap-1 items-center">
                <label class="text-lg font-semibold text-stone-500 uppercase" for="title">Title</label>
                <input class="border border-indigo-500 focus:outline-0 rounded-sm px-2 py-0.5" type="text"
                    name="title" id="title" />
            </div>
            <div class="flex flex-col gap-1 items-center">
                <label class="text-lg font-semibold text-stone-500 uppercase" for="body">Content</label>
                <textarea class="border border-indigo-500 focus:outline-0 rounded-sm px-2 py-0.5 resize-none w-full h-24" name="body"
                    id="body" cols="30" rows="10"></textarea>
            </div>
            <p class="text-stone-800 font-black uppercase">Select a category</p>
            <div class="flex flex-wrap gap-2 items-center w-full">
                @foreach ($categories as $category)
                    <label class=" flex gap-2 items-center" for="">
                        <input class="category-checkbox " type="checkbox" name="categories[]"
                            value="{{ $category->id }}">
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
            <button class="bg-indigo-600 text-stone-50 px-2 py-0.5 rounded-lg w-full disabled:bg-stone-300 disabled:text-stone-900 disabled:cursor-not-allowed" id='submit-btn' type="submit" disabled>Create Post</button>
        </form>
    </div>
</x-layout>


<script>
    const checkboxes = document.querySelectorAll('.category-checkbox')
    const submitBtn = document.getElementById('submit-btn')

    const toggleButton = () => {
        submitBtn.disabled = !Array.from(checkboxes).some(cb => cb.checked)
    }

    checkboxes.forEach(cb => cb.addEventListener('change', toggleButton))
</script>
