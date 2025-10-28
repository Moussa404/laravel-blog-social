<section>
    <header class="mb-3">
        <h2 class="h5 fw-medium text-dark">
            {{ __('Profile Information') }}
        </h2>

        <p class="text-muted small mt-1">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        {{-- Name --}}
        <div class="mb-3">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" 
                class="form-control mt-1" 
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="text-danger small mt-1" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" 
                class="form-control mt-1" 
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="text-danger small mt-1" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="small text-dark">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" type="submit"
                            class="btn btn-link p-0 small text-decoration-underline">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="small text-success fw-medium mt-1">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="d-flex align-items-center gap-3">
            <x-primary-button class="btn btn-primary">
                {{ __('Save') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p class="small text-muted mb-0">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
