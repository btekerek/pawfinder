<x-app-layout title="Log in">
    <div class="min-h-[80vh] flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <span class="text-4xl">🐾</span>
                <h1 class="text-2xl font-bold mt-2">Welcome back</h1>
                <p class="text-base-content/60 text-sm mt-1">Log in to manage your pets and applications</p>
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

                    @if(session('status'))
                        <div role="alert" class="alert alert-success text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-control">
                            <label class="label"><span class="label-text">Email</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="input input-bordered" placeholder="you@example.com" required autofocus>
                        </div>

                        <div class="form-control mt-3">
                            <label class="label"><span class="label-text">Password</span></label>
                            <input type="password" name="password"
                                   class="input input-bordered" placeholder="••••••••" required>
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <label class="label cursor-pointer gap-2">
                                <input type="checkbox" name="remember" class="checkbox checkbox-sm checkbox-primary">
                                <span class="label-text text-sm">Remember me</span>
                            </label>
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-full mt-6">Log in</button>
                    </form>

                    <div class="divider text-xs text-base-content/40">OR</div>

                    <p class="text-center text-sm text-base-content/60">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Sign up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>