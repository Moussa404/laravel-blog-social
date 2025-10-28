<?php

namespace App\Livewire;

use App\Models\FriendRequest;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class FriendRequests extends Component
{
    public $friendRequests = [];
    public User $currentUser;

    public function mount(){
        $this->currentUser = Auth::user();
    }

    public function acceptFriendRequest($requestId){
        $request = FriendRequest::find($requestId);
        if(!($request || $request->reciever_id === $this->currentUser->id)){
            return;
        }

        $request->update(['status' => 'accepted']);
    }

    public function rejectFriendRequest($requestId){
        $request = FriendRequest::find($requestId);
        if(!($request || $request->reciever_id === $this->currentUser->id)){
            return;
        }

        $request->delete();
    }

    private function loadFriendRequests(){
        $this->friendRequests = FriendRequest::where('reciever_id', $this->currentUser->id)
        ->where('status', 'pending')->get();
    }

    public function render()
    {
        $this->loadFriendRequests();
        return view('livewire.friend-requests');
    }
}
