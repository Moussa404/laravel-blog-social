<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationDropDown extends Component
{
    public $unreadNotificationsCount = 0;
    public $notifications = [];
    public $showDropDown = false;
    protected $listeners = [
        'notificationReceived' => 'refreshNotifications'
    ];

    public function mount(){
        $this->refreshNotifications();
    }

    public function refreshNotifications(){
        $this->notifications = Auth::user()->unreadNotifications()->get();
        $this->unreadNotificationsCount = Auth::user()->unreadNotificationsCount();
    }

    public function markAsRead(){
        $this->refreshNotifications();
        Auth::user()->markNotificationsAsRead();
        $this->showDropDown = !$this->showDropDown;
        
    }

    public function render()
    {
        return view('livewire.notification-drop-down');
    }
}
