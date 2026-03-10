<x-app-layout title="Sign up">
    <div class="min-h-[80vh] flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <span class="text-4xl">🐾</span>
                <h1 class="text-2xl font-bold mt-2">Create your account</h1>
                <p class="text-base-content/60 text-sm mt-1">Join PawFinder to adopt or list pets</p>
            </div>

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">

                    @if($errors->any())
                        <div role="alert" class="alert alert-error text-sm">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-control">
                            <label class="label"><span class="label-text">Name</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="input input-bordered" placeholder="Your name" required autofocus>
                        </div>

                        <div class="form-control mt-3">
                            <label class="label"><span class="label-text">Email</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="input input-bordered" placeholder="you@example.com" required>
                        </div>

                        <div class="form-control mt-3">
                            <label class="label"><span class="label-text">Password</span></label>
                            <input type="password" name="password"
                                   class="input input-bordered" placeholder="At least 8 characters" required>
                        </div>

                        <div class="form-control mt-3">
                            <label class="label"><span class="label-text">Confirm Password</span></label>
                            <input type="password" name="password_confirmation"
                                   class="input input-bordered" placeholder="Confirm your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-full mt-6">Create account</button>
                    </form>

                    <div class="divider text-xs text-base-content/40">OR</div>

                    <p class="text-center text-sm text-base-content/60">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>