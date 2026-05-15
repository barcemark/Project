<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Redlion Development Incorporation properties, homes, residential lots, and premium developments in Cagayan de Oro.">

    <title>{{ config('app.name', 'Redlion Development Incorporation') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .hero-media::after,
        .image-tint::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, .08), rgba(15, 23, 42, .72));
            pointer-events: none;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 0;
            height: 2px;
            border-radius: 999px;
            background: #dc2626;
            transition: width .2s ease;
        }

        .nav-link:hover::after,
        .nav-link.is-active::after {
            width: 100%;
        }

        .featured-card {
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .featured-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 48px rgba(15, 23, 42, .14);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity .65s ease, transform .65s ease;
        }

        .fade-in.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hide-scrollbar {
            scrollbar-width: none;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

    </style>
</head>

<body class="bg-white text-slate-800 antialiased">
    <header id="navbar" class="fixed inset-x-0 top-0 z-50 border-b border-white/40 bg-white/90 backdrop-blur-xl transition-shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="#home" class="flex items-center gap-3" aria-label="Redlion home">
                <span class="grid h-12 w-12 place-items-center overflow-hidden rounded-lg border border-red-100 bg-white shadow-sm">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Development logo" class="h-full w-full object-cover">
                </span>
                <span class="leading-tight">
                    <span class="block text-lg font-black tracking-wide text-slate-950">REDLION</span>
                    <span class="block text-[11px] font-bold uppercase tracking-[.22em] text-red-600">Developments Inc.</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-bold text-slate-700 md:flex">
                <a href="#home" class="nav-link hover:text-red-600">Home</a>
                <a href="{{ route('about') }}" class="nav-link hover:text-red-600">About Us</a>
                <a href="#properties" class="nav-link hover:text-red-600">Properties</a>
                <a href="#calculator" class="nav-link hover:text-red-600">Calculator</a>
                <a href="#process" class="nav-link hover:text-red-600">Process</a>
                <a href="#inquiry" class="nav-link hover:text-red-600">Contact</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <a href="#inquiry" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-bold text-red-700 transition hover:bg-red-50">Inquire</a>
                <a href="{{ route('login') }}" class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">Login</a>
            </div>

            <button id="menuBtn" type="button" class="grid h-11 w-11 place-items-center rounded-lg border border-slate-200 text-slate-900 md:hidden" aria-label="Open menu" aria-expanded="false">
                <svg id="menuIcon" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>

        <div id="mobileMenu" class="hidden border-t border-slate-100 bg-white px-5 py-5 md:hidden">
            <div class="flex flex-col gap-4 text-sm font-bold text-slate-700">
                <a href="#home" class="mobile-link hover:text-red-600">Home</a>
                <a href="{{ route('about') }}" class="mobile-link hover:text-red-600">About Us</a>
                <a href="#properties" class="mobile-link hover:text-red-600">Properties</a>
                <a href="#calculator" class="mobile-link hover:text-red-600">Calculator</a>
                <a href="#process" class="mobile-link hover:text-red-600">Process</a>
                <a href="#inquiry" class="mobile-link hover:text-red-600">Contact</a>
                <a href="{{ route('login') }}" class="mt-2 rounded-lg bg-red-600 px-5 py-3 text-center text-white">Login</a>
            </div>
        </div>
    </header>

    <main id="home">
        <section class="relative min-h-screen overflow-hidden bg-slate-950 pt-24 text-white">
            <div class="hero-media absolute inset-0">
                <img src="{{ asset('images/redlion4.jpg') }}" alt="Modern Redlion property development" class="h-full w-full object-cover">
            </div>

            <div class="relative mx-auto flex min-h-[calc(100vh-6rem)] max-w-7xl items-center px-5 py-16 lg:px-8">
                <div class="max-w-3xl">
                    <p class="mb-5 inline-flex rounded-full border border-white/30 bg-white/15 px-4 py-2 text-xs font-black uppercase tracking-[.24em] backdrop-blur">
                        Cagayan de Oro real estate
                    </p>
                    <h1 class="max-w-4xl text-5xl font-black leading-[1.02] tracking-normal sm:text-6xl lg:text-7xl">
                        Build your future with Redlion properties.
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-100">
                        Explore homes, residential lots, and premium developments shaped for comfortable living, practical investment, and long-term value.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#properties" class="rounded-lg bg-red-600 px-7 py-4 text-center text-sm font-black uppercase tracking-wide text-white shadow-2xl shadow-red-950/30 transition hover:bg-red-700">
                            Explore Properties
                        </a>
                        <a href="#inquiry" class="rounded-lg border border-white/40 bg-white/10 px-7 py-4 text-center text-sm font-black uppercase tracking-wide text-white backdrop-blur transition hover:bg-white/20">
                            Schedule Viewing
                        </a>
                    </div>

                    <div class="mt-12 grid max-w-2xl grid-cols-3 gap-3 border-t border-white/25 pt-6">
                        <div>
                            <p class="text-3xl font-black">128</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-200">Listings</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">5</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-200">Key areas</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black">2026</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-200">Updated</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-b border-slate-100 bg-white py-5">
            <div class="mx-auto grid max-w-7xl gap-3 px-5 text-sm font-bold text-slate-600 sm:grid-cols-3 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-red-600"></span>
                    Prime Mindanao locations
                </div>
                <div class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    Flexible payment terms
                </div>
                <div class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    Guided buyer assistance
                </div>
            </div>
        </section>

        <section id="properties" class="bg-slate-50 py-24">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="fade-in flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">Featured inventory</p>
                        <h2 class="mt-3 text-4xl font-black text-slate-950 md:text-5xl">Find the right property faster.</h2>
                        <p class="mt-4 max-w-2xl text-slate-600">Filter by type, compare prices, and send an inquiry with the property already selected.</p>
                    </div>

                    <div class="flex w-full flex-col gap-3 sm:flex-row md:w-auto">
                        <input id="propertySearch" type="search" placeholder="Search location or property" class="w-full rounded-lg border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-red-500 focus:ring-red-500 md:w-72">
                        <select id="propertyType" class="rounded-lg border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="all">All types</option>
                            <option value="home">Homes</option>
                            <option value="lot">Lots</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                </div>

                <div id="propertyGrid" class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article class="property-item featured-card overflow-hidden rounded-lg border border-slate-200 bg-white" data-type="home" data-name="East Horizon Residence Cugman Cagayan de Oro">
                        <div class="image-tint relative h-72 overflow-hidden">
                            <img src="{{ asset('images/hotel.png') }}" alt="East Horizon Residence" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            <div class="absolute left-4 top-4 z-10 rounded-full bg-white px-3 py-1 text-xs font-black uppercase tracking-wide text-red-700">Home</div>
                            <div class="absolute bottom-4 left-4 right-4 z-10 text-white">
                                <h3 class="text-2xl font-black">East Horizon Residence</h3>
                                <p class="mt-1 text-sm text-slate-100">Cugman, Cagayan de Oro</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-xl font-black text-red-700">PHP 3.5M</p>
                                <p class="text-sm font-semibold text-slate-500">3 beds</p>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">A practical family home near growing residential communities and key access roads.</p>
                            <button type="button" data-property="East Horizon Residence" class="inquire-btn mt-5 w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-black text-white transition hover:bg-red-700">Inquire about this</button>
                        </div>
                    </article>

                    <article class="property-item featured-card overflow-hidden rounded-lg border border-slate-200 bg-white" data-type="premium" data-name="Uptown Premium Villas Cagayan de Oro">
                        <div class="image-tint relative h-72 overflow-hidden">
                            <img src="{{ asset('images/hotel3.jpg') }}" alt="Uptown Premium Villas" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            <div class="absolute left-4 top-4 z-10 rounded-full bg-white px-3 py-1 text-xs font-black uppercase tracking-wide text-red-700">Premium</div>
                            <div class="absolute bottom-4 left-4 right-4 z-10 text-white">
                                <h3 class="text-2xl font-black">Uptown Premium Villas</h3>
                                <p class="mt-1 text-sm text-slate-100">Uptown, Cagayan de Oro</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-xl font-black text-red-700">PHP 5.8M</p>
                                <p class="text-sm font-semibold text-slate-500">Limited units</p>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">A premium address designed for buyers who want a more private city lifestyle.</p>
                            <button type="button" data-property="Uptown Premium Villas" class="inquire-btn mt-5 w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-black text-white transition hover:bg-red-700">Inquire about this</button>
                        </div>
                    </article>

                    <article class="property-item featured-card overflow-hidden rounded-lg border border-slate-200 bg-white" data-type="lot" data-name="Cagayan Residential Lot Prime Development Area">
                        <div class="image-tint relative h-72 overflow-hidden">
                            <img src="{{ asset('images/cagayan.jpg') }}" alt="Cagayan residential lot" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            <div class="absolute left-4 top-4 z-10 rounded-full bg-white px-3 py-1 text-xs font-black uppercase tracking-wide text-red-700">Lot</div>
                            <div class="absolute bottom-4 left-4 right-4 z-10 text-white">
                                <h3 class="text-2xl font-black">Cagayan Residential Lot</h3>
                                <p class="mt-1 text-sm text-slate-100">Prime development area</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-xl font-black text-red-700">PHP 2.95M</p>
                                <p class="text-sm font-semibold text-slate-500">Ready title</p>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">A flexible residential lot for future homeowners and long-term investors.</p>
                            <button type="button" data-property="Cagayan Residential Lot" class="inquire-btn mt-5 w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-black text-white transition hover:bg-red-700">Inquire about this</button>
                        </div>
                    </article>
                </div>

                <p id="noResults" class="mt-8 hidden rounded-lg border border-dashed border-slate-300 bg-white px-5 py-6 text-center font-semibold text-slate-500">No matching properties found.</p>
            </div>
        </section>

        <section id="calculator" class="bg-white py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-[.9fr_1.1fr] lg:items-center lg:px-8">
                <div class="fade-in">
                    <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">Payment guide</p>
                    <h2 class="mt-3 text-4xl font-black text-slate-950 md:text-5xl">Estimate your monthly budget.</h2>
                    <p class="mt-4 text-slate-600">Use the quick calculator for a first-pass estimate before speaking with the Redlion team.</p>
                </div>

                <div class="fade-in rounded-lg border border-slate-200 bg-slate-50 p-6 shadow-sm">
                    <div class="grid gap-5 sm:grid-cols-3">
                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Property price</span>
                            <input id="priceInput" type="number" min="0" value="3500000" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>
                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Down payment</span>
                            <input id="downInput" type="number" min="0" value="700000" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>
                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Years</span>
                            <input id="yearsInput" type="number" min="1" max="30" value="10" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-lg bg-white p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">Loan amount</p>
                            <p id="loanAmount" class="mt-2 text-2xl font-black text-slate-950">PHP 0</p>
                        </div>
                        <div class="rounded-lg bg-white p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">Monthly estimate</p>
                            <p id="monthlyEstimate" class="mt-2 text-2xl font-black text-red-700">PHP 0</p>
                        </div>
                        <div class="rounded-lg bg-white p-5">
                            <p class="text-xs font-black uppercase tracking-wide text-slate-500">Term</p>
                            <p id="termOutput" class="mt-2 text-2xl font-black text-slate-950">0 months</p>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-5 text-slate-500">Estimate only. Final terms depend on reservation details, financing, fees, and buyer qualification.</p>
                </div>
            </div>
        </section>

        <section class="bg-slate-950 py-24 text-white">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-2 lg:items-center lg:px-8">
                <div class="fade-in">
                    <p class="text-sm font-black uppercase tracking-[.22em] text-amber-400">Premium developments</p>
                    <h2 class="mt-3 text-4xl font-black md:text-5xl">Private, polished, and built for long-term value.</h2>
                    <p class="mt-5 max-w-xl leading-8 text-slate-300">Redlion premium projects combine strong location strategy, modern planning, and buyer support from inquiry to turnover.</p>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-white/10 bg-white/5 p-5">
                            <p class="text-lg font-black">Strategic locations</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Access to schools, business districts, and developing road networks.</p>
                        </div>
                        <div class="rounded-lg border border-white/10 bg-white/5 p-5">
                            <p class="text-lg font-black">Buyer assistance</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Clear guidance for viewing, reservation, documents, and next steps.</p>
                        </div>
                    </div>
                </div>

                <div class="fade-in grid gap-4 sm:grid-cols-2">
                    <img src="{{ asset('images/hotel2.jpg') }}" alt="Premium project exterior" class="h-72 w-full rounded-lg object-cover sm:h-96">
                    <img src="{{ asset('images/hotel3.jpg') }}" alt="Premium development view" class="h-72 w-full rounded-lg object-cover sm:mt-12 sm:h-96">
                </div>
            </div>
        </section>

        <section id="process" class="bg-white py-24">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="fade-in text-center">
                    <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">Buying process</p>
                    <h2 class="mt-3 text-4xl font-black text-slate-950 md:text-5xl">Simple steps from search to reservation.</h2>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-4">
                    <div class="fade-in rounded-lg border border-slate-200 p-6">
                        <p class="text-sm font-black text-red-600">01</p>
                        <h3 class="mt-4 text-xl font-black text-slate-950">Choose property</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Review available homes, lots, and premium options.</p>
                    </div>
                    <div class="fade-in rounded-lg border border-slate-200 p-6">
                        <p class="text-sm font-black text-red-600">02</p>
                        <h3 class="mt-4 text-xl font-black text-slate-950">Schedule viewing</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Coordinate a site visit or consultation with the team.</p>
                    </div>
                    <div class="fade-in rounded-lg border border-slate-200 p-6">
                        <p class="text-sm font-black text-red-600">03</p>
                        <h3 class="mt-4 text-xl font-black text-slate-950">Review terms</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Check payment options, requirements, and reservation details.</p>
                    </div>
                    <div class="fade-in rounded-lg border border-slate-200 p-6">
                        <p class="text-sm font-black text-red-600">04</p>
                        <h3 class="mt-4 text-xl font-black text-slate-950">Reserve unit</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Submit documents and move forward with your selected property.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="inquiry" class="bg-slate-50 py-24">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-[.85fr_1.15fr] lg:px-8">
                <div class="fade-in">
                    <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">Contact Redlion</p>
                    <h2 class="mt-3 text-4xl font-black text-slate-950 md:text-5xl">Tell us what you are looking for.</h2>
                    <p class="mt-4 leading-8 text-slate-600">Send your inquiry and the team can assist with availability, viewing schedules, and payment options.</p>

                    <div class="mt-8 space-y-4 text-sm text-slate-700">
                        <p><span class="font-black text-slate-950">Office:</span> East Horizon, Cugman, Cagayan de Oro City</p>
                        <p><span class="font-black text-slate-950">Phone:</span> +63 9XX XXX XXXX</p>
                        <p><span class="font-black text-slate-950">Email:</span> info@redlionrealestate.com</p>
                    </div>
                </div>

                <form action="{{ route('inquiries.store') }}" method="POST" class="fade-in rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    @csrf
                    @if (session('inquiry_success'))
                        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-4 text-sm text-emerald-800">
                            <p class="font-black">Inquiry Sent Successfully</p>
                            <p class="mt-1 font-semibold">{{ session('inquiry_success') }}</p>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                            Please check the form and try again.
                        </div>
                    @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Full name</span>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>

                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Contact number</span>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>

                        <label class="block sm:col-span-2">
                            <span class="text-sm font-bold text-slate-700">Email address</span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>

                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Interested property</span>
                            <select id="property_id" name="property_id" required class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                                <option value="">Select a property</option>
                                <option value="East Horizon Residence" @selected(old('property_id') === 'East Horizon Residence')>East Horizon Residence</option>
                                <option value="Uptown Premium Villas" @selected(old('property_id') === 'Uptown Premium Villas')>Uptown Premium Villas</option>
                                <option value="Cagayan Residential Lot" @selected(old('property_id') === 'Cagayan Residential Lot')>Cagayan Residential Lot</option>
                            </select>
                        </label>

                        <label class="block">
                            <span class="text-sm font-bold text-slate-700">Preferred schedule</span>
                            <input id="schedule" name="schedule" type="date" value="{{ old('schedule') }}" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500">
                        </label>
                    </div>

                    <label class="mt-5 block">
                        <span class="text-sm font-bold text-slate-700">Message</span>
                        <textarea id="message" name="message" rows="5" class="mt-2 w-full rounded-lg border-slate-200 px-4 py-3 focus:border-red-500 focus:ring-red-500" placeholder="I would like to know more about availability, payment terms, and viewing schedules.">{{ old('message') }}</textarea>
                    </label>

                    <button type="submit" class="mt-6 w-full rounded-lg bg-red-600 px-6 py-4 text-sm font-black uppercase tracking-wide text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">
                        Send Inquiry
                    </button>
                </form>
            </div>
        </section>

        <section class="bg-white py-24">
            <div class="mx-auto max-w-4xl px-5 lg:px-8">
                <div class="fade-in text-center">
                    <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">FAQ</p>
                    <h2 class="mt-3 text-4xl font-black text-slate-950">Common questions</h2>
                </div>

                <div class="mt-10 divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
                    <details class="group p-6" open>
                        <summary class="cursor-pointer list-none text-lg font-black text-slate-950">Can I schedule a site viewing?</summary>
                        <p class="mt-3 leading-7 text-slate-600">Yes. Use the inquiry form and add your preferred date so the team can coordinate the viewing schedule.</p>
                    </details>
                    <details class="group p-6">
                        <summary class="cursor-pointer list-none text-lg font-black text-slate-950">Are payment plans available?</summary>
                        <p class="mt-3 leading-7 text-slate-600">Flexible terms may be available depending on the property, buyer profile, and reservation requirements.</p>
                    </details>
                    <details class="group p-6">
                        <summary class="cursor-pointer list-none text-lg font-black text-slate-950">Where are the featured properties located?</summary>
                        <p class="mt-3 leading-7 text-slate-600">The featured listings focus on Cagayan de Oro areas including Cugman, Uptown, and prime residential development zones.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 py-12 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 md:grid-cols-[1fr_1fr_1.3fr] lg:px-8">
            <div>
                <p class="text-xl font-black text-white">REDLION</p>
                <p class="mt-1 text-xs font-bold uppercase tracking-[.22em] text-red-500">Development Incorporation</p>
                <p class="mt-4 text-sm leading-6">Premium real estate developments for modern living and practical investment.</p>
            </div>

            <div>
                <p class="font-black text-white">Quick links</p>
                <div class="mt-4 grid gap-2 text-sm">
                    <a href="#properties" class="hover:text-white">Properties</a>
                    <a href="#calculator" class="hover:text-white">Calculator</a>
                    <a href="#process" class="hover:text-white">Buying process</a>
                    <a href="#inquiry" class="hover:text-white">Contact</a>
                </div>
            </div>

            <div>
                <p class="font-black text-white">Our location</p>
                <div class="mt-4 overflow-hidden rounded-lg border border-white/10">
                    <iframe
                        src="https://www.google.com/maps?q=East+Horizon+Cugman+Cagayan+de+Oro+City&output=embed"
                        width="100%"
                        height="190"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-7xl border-t border-white/10 px-5 pt-6 text-center text-sm text-slate-500 lg:px-8">
            Copyright 2026 REDLION Development Incorporation. All rights reserved.
        </div>
    </footer>

    <button id="backToTop" type="button" class="fixed bottom-5 right-5 hidden h-11 w-11 place-items-center rounded-lg bg-red-600 text-white shadow-xl shadow-red-950/20 transition hover:bg-red-700" aria-label="Back to top">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('navbar');
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const backToTop = document.getElementById('backToTop');
            const propertySearch = document.getElementById('propertySearch');
            const propertyType = document.getElementById('propertyType');
            const propertyItems = Array.from(document.querySelectorAll('.property-item'));
            const noResults = document.getElementById('noResults');
            const formatter = new Intl.NumberFormat('en-PH', {
                style: 'currency',
                currency: 'PHP',
                maximumFractionDigits: 0
            });

            function updateChrome() {
                const scrolled = window.scrollY > 40;
                navbar.classList.toggle('shadow-lg', scrolled);
                backToTop.classList.toggle('hidden', !scrolled);
                backToTop.classList.toggle('grid', scrolled);
            }

            function filterProperties() {
                const query = propertySearch.value.trim().toLowerCase();
                const type = propertyType.value;
                let visible = 0;

                propertyItems.forEach((item) => {
                    const matchesQuery = item.dataset.name.toLowerCase().includes(query);
                    const matchesType = type === 'all' || item.dataset.type === type;
                    const show = matchesQuery && matchesType;
                    item.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });

                noResults.classList.toggle('hidden', visible > 0);
            }

            function updateCalculator() {
                const price = Number(document.getElementById('priceInput').value) || 0;
                const down = Number(document.getElementById('downInput').value) || 0;
                const years = Math.max(Number(document.getElementById('yearsInput').value) || 1, 1);
                const loan = Math.max(price - down, 0);
                const months = years * 12;

                document.getElementById('loanAmount').textContent = formatter.format(loan);
                document.getElementById('monthlyEstimate').textContent = formatter.format(loan / months);
                document.getElementById('termOutput').textContent = `${months} months`;
            }

            menuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', String(!isHidden));
            });

            document.querySelectorAll('.mobile-link').forEach((link) => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    menuBtn.setAttribute('aria-expanded', 'false');
                });
            });

            document.querySelectorAll('.inquire-btn').forEach((button) => {
                button.addEventListener('click', () => {
                    const selected = button.dataset.property;
                    document.getElementById('property_id').value = selected;
                    document.getElementById('message').value = `I would like to know more about ${selected}, including availability, payment terms, and viewing schedules.`;
                    document.getElementById('inquiry').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            document.querySelectorAll('#priceInput, #downInput, #yearsInput').forEach((input) => {
                input.addEventListener('input', updateCalculator);
            });

            propertySearch.addEventListener('input', filterProperties);
            propertyType.addEventListener('change', filterProperties);
            backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
            window.addEventListener('scroll', updateChrome, { passive: true });

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: .15 });

            document.querySelectorAll('.fade-in').forEach((item) => observer.observe(item));

            updateChrome();
            updateCalculator();
        });
    </script>
</body>
</html>
