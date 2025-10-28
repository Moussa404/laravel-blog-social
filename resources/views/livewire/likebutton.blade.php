<button
 type="button"
 class="like-btn btn-sm btn m-1 {{ $post->isLikedBy(Auth::user()) ? 'btn-danger' : 'btn-outline-danger' }}"
 wire:click="like('{{$post->id}}')"
 >
    <i class="fas fa-heart"></i>
    <span class='like-count'> {{ $post->likes->count() }} </span> {{ Str::plural('like', $post->likes->count()) }}
</button>