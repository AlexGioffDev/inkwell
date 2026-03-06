<x-layout>
    @php
        $colors = ['bg-red-600', 'bg-blue-600', 'bg-yellow-600', 'bg-purple-600', 'bg-indigo-600'];
    @endphp
    <div class="flex flex-col h-full space-y-2">
        <p class="font-black text-2xl uppercase">{{ $post->title }}</p>
        <div class="flex items-center gap-2">
            <p class="text-stone-500 capitalize font-black text-sm">{{ $post->user->name }}</p>
            <p class="text-stone-500 text-sm">{{ $post->created_at->format('d M Y') }}</p>
        </div>
        <div class="flex gap-2">
            @foreach ($post->categories as $category)
                @php
                    $randomColor = $colors[array_rand($colors)];
                @endphp
                <p class="{{ $randomColor }} text-stone-100 py-0.5 px-3 rounded-xl text-[12px]">{{ $category->name }}
                </p>
            @endforeach
        </div>
        <div class="max-h-[42%] overflow-y-auto">
            <p class="text-stone-800 text-justify text-xl leading-8 wrap-break-words">{{ $post->body }}</p>
        </div>
        <hr />

        <div class="flex flex-col flex-1 min-h-0 gap-4">
            @auth
                <div>
                    <form class="flex flex-col justify-center gap-2" action="{{ route('comments.store', $post) }}"
                        method="POST">
                        @csrf
                        <textarea class="border border-indigo-300 p-1 text-sm text-stone-800 bg-stone-50 focus:outline-0 resize-none h-14"
                            type="text" name="body" id="body"></textarea>
                        <button class="bg-indigo-800 text-stone-50 rounded-lg py-0.5 px-2">Add Comment</button>
                    </form>
                </div>
            @endauth

            <div class="space-y-2 max-h-[90%]  overflow-y-auto">
                @foreach ($post->comments as $comment)
                    <x-comment :comment="$comment" :post="$post" />
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
