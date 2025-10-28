<?php

namespace App\Livewire;

use App\Models\FriendRequest;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class FriendButton extends Component
{
    public User $user;
    public User $currentUser;
    public $status = null;
    public $request = null;

    private function isSelf(){
        return $this->currentUser->id === $this->user->id;
    }
    
    public function mount(User $user){
        $this->user = $user;
        $this->currentUser = Auth::user();
        $this->determineStatus();
    }


    public function determineStatus(){
        $this->getFriendRequest();
        //Check if user is sending request to themselves
        if($this->isSelf()){
            $this->status = "nothing";
            return;
        }
        
        if($this->user->isFriendsWith($this->currentUser)){
            $this->status = "friends";
            return;
        }

        //No request between the 2 users (Either never sent, or was rejected, or was unfriended)
        if(!$this->request){
            $this->status = "nothing";
            return;
        }

        $this->status = $this->request->sender_id == $this->currentUser->id 
            ? "sender-pending" 
            : "reciever-pending";
    }

    public function sendFriendRequest(){
        //Check if user is sending request to themselves
        if($this->isSelf() || $this->user->isFriendsWith($this->currentUser)){
            return;
        }

        FriendRequest::create([
            'sender_id' => $this->currentUser->id,
            'reciever_id' => $this->user->id,
            'status' => 'pending'
        ]);
    }

    function cancelFriendRequest(){
       //Check if user is sending request to themselves
        if($this->isSelf() || $this->user->isFriendsWith($this->currentUser)){
            return;
        }

        $request = FriendRequest::where('sender_id', $this->currentUser->id)
            ->where('reciever_id', $this->user->id)
            ->first();

        if($request){
            $request->delete();
        }
    }


    public function rejectFriendRequest(){
        //Check if user is sending request to themselves and are friends
        if($this->isSelf() || $this->user->isFriendsWith($this->currentUser)){
            return;
        }

        $request = FriendRequest::where('reciever_id', $this->currentUser->id)
            ->where('sender_id', $this->user->id)
            ->first();

        if($request){
            $request->delete();
        }
    }

    function acceptFriendRequest(){
        //Check if user is sending request to themselves
        if($this->isSelf() || $this->user->isFriendsWith($this->currentUser)){
            return;
        }

        $request = FriendRequest::where('reciever_id', $this->currentUser->id)
            ->where('sender_id', $this->user->id)->first();

        $request->update(['status' => 'accepted']);
    }

    public function unfriend(){
        //Check if user is sending request to themselves or not already friends
        if($this->isSelf() || !$this->user->isFriendsWith($this->currentUser)){
            return;
        }

        if($this->request){
            $this->request->delete();
        }
    } 

    private function getFriendRequest(){
        $this->request = FriendRequest::where(function($q){
            $q->where('sender_id', $this->currentUser->id)
            ->where('reciever_id', $this->user->id);
        })->orWhere(function($q){
            $q->where('reciever_id', $this->currentUser->id)
            ->where('sender_id', $this->user->id);
        })->first();
    }

    public function render()
    {
        $this->determineStatus();
        return view('livewire.friend-button');
    }
}
