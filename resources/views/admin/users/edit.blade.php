<x-app-layout title="Edit User">
    <div class="container mx-auto px-4 py-8 max-w-xl">
        <div class="breadcrumbs text-sm mb-6">
            <ul>
                <li><a href="{{ route('admin.users.index') }}">Users</a></li>
                <li>{{ $user->name }}</li>
            </ul>
        </div>

        <h1 class="text-2xl font-bold mb-6">Edit User</h1>

        @if($errors->any())
            <div role="alert" class="alert alert-error mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="form-control">
                        <label class="label"><span class="label-text">Name</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input input-bordered" required>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Email</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered" required>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Phone</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input input-bordered">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Bio</span></label>
                        <textarea name="bio" rows="3" class="textarea textarea-bordered">{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    <div class="divider my-4"></div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">New Password (optional)</span></label>
                        <input type="password" name="password" class="input input-bordered" placeholder="Leave blank to keep current password">
                        <label class="label"><span class="label-text-alt">Min 8 characters. Only fill to change password.</span></label>
                    </div>

                    <div class="divider my-4"></div>

                    <div class="form-control">
                        <label class="label cursor-pointer justify-start gap-3">
                            <input type="checkbox" name="is_admin" value="1" class="checkbox checkbox-primary"
                                   {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                            <span class="label-text">Administrator</span>
                        </label>
                    </div>

                    <div class="form-control">
                        <label class="label cursor-pointer justify-start gap-3">
                            <input type="checkbox" name="is_suspended" value="1" class="checkbox checkbox-error"
                                   {{ old('is_suspended', $user->isSuspended()) ? 'checked' : '' }}>
                            <span class="label-text">Suspend Account</span>
                        </label>
                        @if($user->isSuspended())
                            <p class="text-xs text-error mt-2">Suspended on {{ $user->suspended_at->format('F j, Y \a\t H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</x-app-layout>