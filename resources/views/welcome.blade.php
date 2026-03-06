<x-layout>

    @if ($posts->isEmpty())
        <p>There is no post yet</p>
    @else
        <div class="h-[90%] overflow-y-auto space-y-3 pb-10">
            @foreach ($posts as $post)
                <x-card :post="$post" />
            @endforeach
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    @endif
</x-layout>
