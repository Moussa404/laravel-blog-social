@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <x-slot name="header">
    <h2 class="fw-semibold fs-4 text-dark">
        {{ __('Profile') }}
    </h2>
</x-slot>

<div class="py-5">
    <div class="container-sm px-sm-4 px-lg-5">
        <div class="d-grid gap-4">

            <div class="p-4 bg-white shadow rounded">
                <div class="mx-auto" style="max-width: 600px;">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 bg-white shadow rounded">
                <div class="mx-auto" style="max-width: 600px;">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 bg-white shadow rounded">
                <div class="mx-auto" style="max-width: 600px;">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
