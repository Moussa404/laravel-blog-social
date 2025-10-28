<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" wire:click="markAsRead">
        Notifications ({{$unreadNotificationsCount}})
    </a>
    <ul class="dropdown-menu {{ $showDropDown ? "show" : ""}}">
        @forelse($notifications as $notification)
        
            <li class=" {{$notification->is_read ? 'bg-primary text-white' : ''}}">
                <a class="dropdown-item" href="{{$notification->link}}">
                    {{$notification->message}}
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
        @empty 
            <li>No unread notifications</li>
        @endforelse
        <li><a class="dropdown-item" href="/notifications">View all notifications</a></li>
    </ul>
</li>