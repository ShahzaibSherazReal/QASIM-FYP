<section>
    <h2 class="h6 text-danger mb-2">{{ __('Delete account') }}</h2>
    <p class="small text-muted mb-3">{{ __('Once deleted, all data is removed. This cannot be undone.') }}</p>
    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
        {{ __('Delete account') }}
    </button>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-header">
                        <h2 class="modal-title h6" id="deleteAccountModalLabel">{{ __('Confirm deletion') }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small">{{ __('Enter your password to confirm.') }}</p>
                        <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="{{ __('Password') }}" autocomplete="current-password">
                        @error('password', 'userDeletion')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Delete permanently') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
