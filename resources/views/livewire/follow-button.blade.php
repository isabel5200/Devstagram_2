<div>
    {{-- If the user is different from the authenticated user, they can follow the user; however, they
    won't be
    able to do this. --}}
    @if($user->id !== auth()->user()->id)
    <form wire:submit.prevent="toggleFollow">
        @csrf
        @if(!$isFollowed)
        <button type="submit"
            class="bg-blue-600 text-white uppercase rounded-lg px-3 py-3 text-xs font-bold cursor-pointer">
            Follow
        </button>
        @else
        <button type="submit"
            class="bg-red-600 text-white uppercase rounded-lg px-3 py-3 text-xs font-bold cursor-pointer">
            Unfollow
        </button>
        @endif
    </form>
    @endif
</div>
