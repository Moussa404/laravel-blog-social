<div>
    @switch($status)
        @case('nothing')
            <button type="button" wire:click="sendFriendRequest" class="btn btn-primary">
                Add Friend
            </button>
            @break
        @case('friends')
            <button type="button" wire:click="unfriend" class="btn btn-danger">
                Unfriend
            </button>
            @break
        @case('sender-pending')
            <button type="button" wire:click="cancelFriendRequest" class="btn btn-warning">
                Cancel
            </button>
            @break;
        @case('reciever-pending')
            <button type="button" wire:click="rejectFriendRequest" class="btn btn-danger">
                Reject
            </button>
            <button type="button" wire:click="acceptFriendRequest" class="btn btn-success">
                Accept
            </button>
            @break;
        @default
    @endswitch
</div>
