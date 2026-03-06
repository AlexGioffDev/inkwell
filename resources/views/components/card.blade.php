@props(['post'])
@php
    $colors = ['bg-red-600', 'bg-blue-600', 'bg-yellow-600', 'bg-purple-600', 'bg-indigo-600'];
@endphp
<div class="border border-stone-800 rounded-sm p-2 space-y-2">
    <div class="space-y-1">
        <h1 class="font-black text-stone-800 uppercase text-xl">{{ $post->title }}</h1>
        @auth
            @if (Auth::user()->hasRole('admin'))
                <div class="flex items-center gap-2">
                    <a class="px-2 py-1 bg-amber-400 text-stone-900 text-sm font-semibold rounded-lg" href="{{ route('posts.edit', $post) }}">Edit</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="px-2 py-1 bg-red-800 text-stone-50 text-sm font-semibold rounded-lg" type="submit">Delete</button>
                    </form>
                </div>
            @endif
        @endauth
        <div class="flex items-center justify-between pr-2">
            <div class="gap-2 flex items-center">
                <h2 class="text-sm text-stone-500">{{ $post->user->name }}</h2>
                <h2 class="text-sm text-stone-500">{{ $post->created_at->format('d M Y') }}</h2>
            </div>
            @if ($post->comments_count > 0)
                <p
                    class="bg-stone-800 text-stone-100 rounded-full w-6 h-6 flex items-center justify-center font-semibold text-sm">
                    {{ $post->comments_count }}</p>
            @endif
        </div>
    </div>
    <div class="flex items-center gap-2">
        @foreach ($post->categories as $category)
            @php
                $randomColor = $colors[array_rand($colors)];
            @endphp
            <p class="{{ $randomColor }} text-stone-100 py-0.5 px-3 rounded-xl text-[12px]">
                {{ $category->name }}
            </p>
        @endforeach
    </div>
    <hr />
    <p class="truncate">
        {{ $post->body }}
    </p>
    <a class="font-black text-indigo-700" href="{{ route('posts.show', $post) }}">Read More</a>
</div>
