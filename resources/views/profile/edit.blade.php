<x-app-layout>
    <x-slot name="hideTopbar">true</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-slate-950 dark:text-white">
                    {{ __('Profile Settings') }}
                </h2>
                <p class="mt-1 text-sm font-semibold text-slate-500 dark:text-slate-400">
                    Manage your Redlion admin account, profile picture, and security.
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="hidden rounded-lg bg-red-600 px-4 py-2 text-sm font-black text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700 sm:inline-flex">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <style>
        .profile-shell {
            background:
                linear-gradient(135deg, rgba(220, 38, 38, .08), transparent 32%),
                linear-gradient(315deg, rgba(15, 23, 42, .06), transparent 34%),
                #f8fafc;
        }

        .profile-card {
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 18px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 18px 45px rgba(15, 23, 42, .075);
        }

        .profile-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: linear-gradient(135deg, #111827, #7f1d1d 52%, #dc2626);
            color: #fff;
        }

        .profile-hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -120px;
            width: 260px;
            height: 460px;
            background: linear-gradient(135deg, rgba(255,255,255,.22), transparent 62%);
            transform: rotate(35deg);
        }

        .profile-avatar {
            width: 112px;
            height: 112px;
            border-radius: 999px;
            border: 5px solid rgba(255,255,255,.85);
            object-fit: cover;
            box-shadow: 0 18px 36px rgba(0, 0, 0, .22);
        }

        .profile-chip {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            border-radius: 999px;
            background: rgba(255,255,255,.14);
            padding: 0 12px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .dark .profile-shell {
            background:
                linear-gradient(135deg, rgba(220, 38, 38, .12), transparent 32%),
                #0f172a;
        }

        .dark .profile-card {
            border-color: #334155;
            background: rgba(30, 41, 59, .96);
            box-shadow: 0 18px 45px rgba(0, 0, 0, .22);
        }
    </style>

    <div class="profile-shell py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[.82fr_1.18fr] lg:px-8">
            <div class="lg:col-span-2">
                <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg bg-slate-950 px-5 text-sm font-black text-white shadow-lg shadow-slate-950/10 transition hover:bg-red-700">
                    Back to Dashboard
                </a>
            </div>

            <aside class="profile-hero p-6 sm:p-8">
                <div class="relative z-10">
                    <img
                        src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('images/logo.jpg') }}"
                        alt="Profile picture"
                        class="profile-avatar"
                    >

                    <div class="mt-6">
                        <span class="profile-chip">Redlion Account</span>
                        <h1 class="mt-4 text-3xl font-black">{{ $user->name }}</h1>
                        <p class="mt-2 text-sm font-semibold text-red-50">{{ $user->email }}</p>
                    </div>

                    <div class="mt-8 grid gap-3 text-sm">
                        <div class="rounded-lg border border-white/15 bg-white/10 p-4 backdrop-blur">
                            <p class="font-black">Profile Picture</p>
                            <p class="mt-1 text-red-50">Upload a clear admin photo for easier account recognition.</p>
                        </div>
                        <div class="rounded-lg border border-white/15 bg-white/10 p-4 backdrop-blur">
                            <p class="font-black">Account Security</p>
                            <p class="mt-1 text-red-50">Keep your password updated and private.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="space-y-6">
                <section class="profile-card p-5 sm:p-7">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section class="profile-card p-5 sm:p-7">
                    @include('profile.partials.update-password-form')
                </section>

                <section class="profile-card border-red-200 p-5 sm:p-7 dark:border-red-900/60">
                    @include('profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
