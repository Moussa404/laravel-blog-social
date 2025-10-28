@foreach ($notifications as $notification)
    <a href="{{$notification->link}}">{{$notification->message}}</a><br>
@endforeach