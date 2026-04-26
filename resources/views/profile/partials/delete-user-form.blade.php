<section>
    <header>
        <h2 class="h5 mb-2">
            {{ __('Delete Account') }}
        </h2>

        <p class="text-muted mb-3">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <form method="POST" action="{{ route('profile.destroy') }}" class="row g-3">
        @csrf
        @method('DELETE')
        <div class="col-md-8">
            <label for="delete_password" class="form-label">{{ __('Confirm password') }}</label>
            <input
                id="delete_password"
                name="password"
                type="password"
                class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                required
            >
            @error('password', 'userDeletion')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-danger w-100">{{ __('Delete Account') }}</button>
        </div>
    </form>
</section>
