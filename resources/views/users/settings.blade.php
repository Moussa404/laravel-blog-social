@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h4>Account Settings</h4>
            </div>
            <div class="card-body">
                <form action="/settings/privacy" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Profile Privacy</label>
                        <select class="form-select" name="privacy">
                            <option value="public"{{Auth::user()->privacy == 'public' ? 'selected' : ''}}>Public</option>
                            <option value="private" {{Auth::user()->privacy == 'private' ? 'selected' : ''}}>Private</option>
                        </select>
                        <div class="form-text">
                            This setting doesn't affect old posts, only sets the default for new posts. You can still set individual posts' privacy manually.
                        </div>
                        @error('privacy')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </form>
            </div>
    </div>
</div>

@endsection 
