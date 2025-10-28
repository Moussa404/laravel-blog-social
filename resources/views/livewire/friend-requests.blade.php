<div class="container mt-4">
    <h3 class="mb-4">Friend Requests</h3>

    @forelse($friendRequests as $request)
        <div class="d-flex align-items-center justify-content-between border rounded p-3 mb-3 shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <h5 class="mb-0">{{ $request->sender->name }}</h5>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-danger btn-sm" wire:click="rejectFriendRequest({{ $request->id }})">Reject</button>
                <button class="btn btn-success btn-sm" wire:click="acceptFriendRequest({{ $request->id }})">Accept</button>
            </div>
        </div>
    @empty 
        <div class="alert alert-info">
            <h5 class="mb-0">No friend requests</h5>
        </div>
    @endforelse
</div>
