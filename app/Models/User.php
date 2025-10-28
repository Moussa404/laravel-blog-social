<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'privacy'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function sentFriendRequests(){
        return $this->hasMany(FriendRequest::class, 'sender_id');
    }

    public function recievedFriendRequests(){
        return $this->hasMany(FriendRequest::class, 'reciever_id');
    }

    public function allNotifications(){
        return Notification::where('user_id', $this->id)->latest()->get();
    }

    public function unreadNotificationsCount(){
        return Notification::where('user_id', $this->id)->where('is_read', false)->count();
    }

    public function unreadNotifications(){
        return Notification::where('user_id', $this->id)->where('is_read', false)->latest();
    }

    public function friends(){
        $sent = $this
            ->belongsToMany(User::class, 'friend_requests', 'sender_id', 'reciever_id')
            ->wherePivot('status', 'accepted');

        $recieved = $this
            ->belongsToMany(User::class, 'friend_requests', 'reciever_id', 'sender_id')
            ->wherePivot('status', 'accepted');

        return $sent->get()->merge($recieved->get());
    }

    public function isFriendsWith(User $user){
        return $this->friends()->contains('id', $user->id);
    }

    public function markNotificationsAsRead(){
        $this->unreadNotifications()->update(['is_read' => true]);
    }

    public function getVisiblePosts(User $viewer){
        if($this->id == $viewer->id || $this->isFriendsWith($viewer)){
            return $this->posts()->get();
        }

        return $this->posts()->where('privacy', 'public')->get();
    }

    public function feed(){
        return Post::where('privacy', 'public')
                    ->orWhereIn('user_id', $this->friends()->pluck('id'));
    }
}
