<div>
    {{-- If there are users --}}
    @if($users->count())
    @foreach($users as $user)
    <div class="mx-5 my-5 py-5 items-center">
        <div class="flex justify-between items-center">
            <a href="{{ route('posts.index', $user->username) }}">
                <div class="inline-flex items-center">
                    <img src="{{ $user->imagen ? asset('perfiles') . '/' . $user->imagen : asset('img/usuario.svg')}}"
                        class="w-16 h-16" />
                    <div class="ml-3">{{ $user->name }}</div>
                </div>
            </a>
            <div class="ml-auto">
                @auth

                <livewire:follow-button :user="$user" />

                @endauth
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="mx-5 my-5 py-5 items-center">
        <h1 class="text-xl">We couldn't find anything. :(</h1>
    </div>
    @endif
</div>
