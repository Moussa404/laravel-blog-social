<?php

namespace App\Livewire;

use App\Models\Like;
use App\Models\Post;
use Livewire\Component;
use App\Events\UserNotified;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Likebutton extends Component
{

    public $post;

    public function mount(Post $post){
        $this->post = $post;
    }

    public function like(){
        $likes = $this->post->likes();
        $user = Auth::user();
        $like = $likes->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            return;
        }
        
        $likes->create(['user_id' => $user->id]);
       
        $poster_id = $this->post->user->id;
        if($poster_id != $user->id){
            event(new UserNotified($poster_id, $user->name . " liked your post.", "/posts/" . $this->post->id));
        }
    }

    public function render()
    {
        return view('livewire.likebutton');
    }
}
