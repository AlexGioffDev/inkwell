@props(['comment', 'post'])
<div class="flex flex-col justify-center">
    <p class="wrap-break-word font-serif text-lg text-justify">{{ $comment->body }}</p>
    <div class="flex items-center gap-2 justify-end">
        <p class="text-sm text-stone-400 ">{{ $comment->user->name }}</p>
        <p class="text-sm text-stone-400 ">{{ $comment->created_at->format('d M Y') }}</p>
    </div>
    @auth
        @can('delete', $comment)
            <form class="self-end mt-2" action="{{ route('comments.destroy', [$post, $comment]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="bg-red-800 text-stone-50 px-2 py-1 rounded-lg" type="submit">Delete</button>
            </form>
        @endcan
    @endauth
</div>
