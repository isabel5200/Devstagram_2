<?php

namespace App\Http\Livewire;

use Livewire\Component;

class FollowButton extends Component
{
    public $user;
    public $isFollowed;

    public function mount($user)
    {
        $this->user = $user;
        $this->isFollowed = $this->user->siguiendo(auth()->user());
    }

    // Follow or unfollow user
    public function toggleFollow()
    {
        if(!$this->isFollowed)
        {
            $this->user->followers()->attach(auth()->user()->id);
        }
        else
        {
            $this->user->followers()->detach(auth()->user()->id);
        }

        $this->isFollowed = !$this->isFollowed;
    }

    public function render()
    {
        return view('livewire.follow-button');
    }
}
