<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register | {{ config('app.name', 'Redlion Development Incorporation') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-950 font-sans text-gray-900 antialiased">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="relative hidden lg:flex items-center justify-center overflow-hidden bg-gray-950 px-12">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(220,38,38,0.45),transparent_28%),radial-gradient(circle_at_80%_30%,rgba(250,204,21,0.30),transparent_24%),linear-gradient(135deg,#111827,#450a0a_55%,#111827)]"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(rgba(255,255,255,.08) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.08) 1px, transparent 1px); background-size: 44px 44px;"></div>
            <div class="absolute -left-24 bottom-16 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="absolute right-12 top-16 h-36 w-36 rounded-full border border-yellow-300/30"></div>

            <div class="relative z-10 max-w-md text-center text-white">
                <div class="mx-auto mb-8 h-40 w-40 overflow-hidden rounded-3xl border border-white/20 bg-white/95 p-3 shadow-2xl shadow-red-950/40">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Logo" class="h-full w-full rounded-2xl object-cover">
                </div>
                <p class="text-sm font-bold uppercase tracking-[0.35em] text-yellow-300">Redlion</p>
                <h1 class="mt-4 text-5xl font-black leading-tight">Development Incorporation</h1>
                <p class="mt-5 text-base leading-7 text-red-50/80">
                    Create your account and begin managing your property journey with confidence.
                </p>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center bg-white px-6 py-12">
            <div class="w-full max-w-md">
                <div class="mb-10 lg:hidden">
                    <div class="mb-5 h-20 w-20 overflow-hidden rounded-2xl border border-red-100 bg-white shadow-lg">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Logo" class="h-full w-full object-cover">
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-red-600">Get started</p>
                    <h2 class="mt-3 text-4xl font-black tracking-tight text-gray-950">Create your account</h2>
                    <p class="mt-3 text-sm leading-6 text-gray-500">Enter your details to register with Redlion.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800">Name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Your full name"
                            class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 shadow-sm transition focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-100"
                        >
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-800">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 shadow-sm transition focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-100"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-800">Password</label>
                        <div class="relative mt-2">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a password"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-24 text-gray-900 shadow-sm transition focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-100"
                            >
                            <button
                                type="button"
                                data-toggle-password="password"
                                class="absolute inset-y-0 right-3 my-auto h-9 rounded-lg px-3 text-sm font-bold text-red-600 transition hover:bg-red-50"
                            >
                                Show
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-800">Confirm Password</label>
                        <div class="relative mt-2">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Confirm your password"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-24 text-gray-900 shadow-sm transition focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-100"
                            >
                            <button
                                type="button"
                                data-toggle-password="password_confirmation"
                                class="absolute inset-y-0 right-3 my-auto h-9 rounded-lg px-3 text-sm font-bold text-red-600 transition hover:bg-red-50"
                            >
                                Show
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-3.5 text-sm font-black uppercase tracking-wide text-white shadow-xl shadow-red-200 transition hover:-translate-y-0.5 hover:shadow-2xl focus:outline-none focus:ring-4 focus:ring-red-100"
                    >
                        Register
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-gray-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-black text-red-600 hover:text-red-700">Log in</a>
                </p>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            const passwordInput = document.getElementById(button.dataset.togglePassword);

            button.addEventListener('click', () => {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                button.textContent = isHidden ? 'Hide' : 'Show';
            });
        });
    </script>
</body>
</html>
