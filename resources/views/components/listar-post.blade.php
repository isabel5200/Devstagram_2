<div>
    {{-- If there are posts --}}
    @if($posts->count())
    <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($posts as $post)
        <div>
            <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="Post's image {{ $post->titulo }}" />
            </a>
        </div>
        @endforeach
    </div>

    <div class="my-10">
        {{-- Tailwind pagination --}}
        {{ $posts->links('pagination::tailwind') }}
    </div>
    {{-- If not --}}
    @else
    <p class="text-center">There are no posts, follow someone</p>
    @endif
</div>
