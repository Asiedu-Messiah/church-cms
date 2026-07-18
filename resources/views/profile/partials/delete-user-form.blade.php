<section>
    <h2 class="h6 fw-semibold mb-1">Delete Account</h2>
    <p class="small text-muted mb-3">Once your account is deleted, all of its resources and data will be permanently deleted. Please download any data you wish to retain before proceeding.</p>

    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletion">Delete Account</button>

    <div class="modal fade" id="confirmUserDeletion" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-body p-4">
                        <h2 class="h6 fw-semibold">Are you sure you want to delete your account?</h2>
                        <p class="small text-muted">This action cannot be undone. Enter your password to confirm permanent deletion of your account.</p>

                        <div class="mb-2">
                            <label for="password" class="visually-hidden">Password</label>
                            <input id="password" name="password" type="password" placeholder="Password"
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror">
                            @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
