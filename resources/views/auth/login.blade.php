<x-app-layout title="Log in">
    <div class="min-h-[85vh] flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary text-2xl font-bold">
                    <span class="text-4xl">🐾</span> PawFinder
                </a>
                <h1 class="text-3xl font-bold mt-6 tracking-tight">Welcome back</h1>
                <p class="text-base-content/60 mt-2">Log in to manage your pets and applications</p>
            </div>

            <div class="bg-base-100 rounded-3xl shadow-xl p-8 lg:p-10">

                @if($errors->any())
                    <div role="alert" class="alert alert-error text-sm mb-5">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{!! $error !!}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('status'))
                    <div role="alert" class="alert alert-success text-sm mb-5">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="input input-bordered w-full mt-1.5" placeholder="you@example.com" required autofocus>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Password</label>
                        <div class="relative mt-1.5">
                            <input type="password" name="password" id="password"
                                   class="input input-bordered w-full pr-12" placeholder="••••••••" required>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-base-content/60 hover:text-base-content"
                                    onclick="togglePasswordVisibility('password')">
                                <svg id="password-eye-open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                                <svg id="password-eye-closed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46A11.804 11.804 0 001 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm5.31-7.78L12 2l3.15 6.03L21 11l-5.85 2.97L12 21l-3.15-6.02L3 11l5.85-2.97z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <script>
                        function togglePasswordVisibility(fieldId) {
                            const field = document.getElementById(fieldId);
                            const eyeOpen = document.getElementById(`${fieldId}-eye-open`);
                            const eyeClosed = document.getElementById(`${fieldId}-eye-closed`);

                            if (field.type === 'password') {
                                field.type = 'text';
                                eyeOpen.classList.remove('hidden');
                                eyeClosed.classList.add('hidden');
                            } else {
                                field.type = 'password';
                                eyeOpen.classList.add('hidden');
                                eyeClosed.classList.remove('hidden');
                            }
                        }
                    </script>

                    <div class="flex items-center justify-between pt-1">
                        <label class="label cursor-pointer gap-2 p-0">
                            <input type="checkbox" name="remember" class="checkbox checkbox-sm checkbox-primary">
                            <span class="label-text text-sm">Remember me</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-lg btn-primary w-full mt-2">Log in</button>
                </form>

                <div class="divider text-xs text-base-content/40 my-6">OR</div>

                <p class="text-center text-sm text-base-content/60">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline">Sign up</a>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
