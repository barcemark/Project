<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="About Redlion Development Incorporation, mission, vision, operations, and engineering team.">

    <title>About Us | {{ config('app.name', 'Redlion Development Incorporation') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .display-serif {
            font-family: "Playfair Display", Georgia, serif;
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

        .brochure-frame {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background:
                linear-gradient(90deg, rgba(220, 38, 38, .045), transparent 14%, transparent 86%, rgba(15, 23, 42, .035)),
                linear-gradient(180deg, #ffffff, #f8fafc);
        }

        .brochure-frame::before,
        .brochure-frame::after {
            content: "";
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }

        .brochure-frame::before {
            left: 0;
            top: 0;
            width: 14px;
            height: 100%;
            background: linear-gradient(180deg, #dc2626, #991b1b 48%, #334155);
            box-shadow: 18px 0 45px rgba(220, 38, 38, .08);
        }

        .brochure-frame::after {
            right: -90px;
            top: 18%;
            width: 260px;
            height: 520px;
            border-left: 1px solid rgba(148, 163, 184, .35);
            border-right: 1px solid rgba(220, 38, 38, .22);
            background:
                linear-gradient(135deg, transparent 0 44%, rgba(220, 38, 38, .08) 44% 48%, transparent 48% 62%, rgba(15, 23, 42, .07) 62% 66%, transparent 66%),
                linear-gradient(90deg, transparent, rgba(241, 245, 249, .86));
            transform: skewX(-18deg);
        }

        .brochure-frame:nth-of-type(even)::before {
            background: linear-gradient(180deg, #334155, #dc2626 52%, #f59e0b);
        }

        .brochure-frame:nth-of-type(even)::after {
            left: -110px;
            right: auto;
            transform: skewX(18deg);
        }

        .image-tint::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, .05), rgba(15, 23, 42, .66));
            pointer-events: none;
        }

        .team-card {
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        .team-card:hover {
            transform: translateY(-5px);
            border-color: rgba(220, 38, 38, .35);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .10);
        }

        .brochure-title {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            text-shadow: none;
        }

        .reference-copy {
            font-family: Georgia, "Times New Roman", serif;
        }

        .text-grid-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-left: 6px solid var(--grid-color);
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 14px 34px rgba(15, 23, 42, .075);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .text-grid-card::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -36px;
            width: 110px;
            height: 110px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--grid-color) 10%, transparent);
        }

        .text-grid-card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--grid-color) 32%, #e2e8f0);
            box-shadow: 0 20px 48px rgba(15, 23, 42, .10);
        }

        .text-grid-card h2,
        .text-grid-card h3 {
            border-bottom: 1px solid #e2e8f0;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">
    <header id="navbar" class="fixed inset-x-0 top-0 z-50 border-b border-white/40 bg-white/90 backdrop-blur-xl transition-shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Redlion home">
                <span class="grid h-12 w-12 place-items-center overflow-hidden rounded-lg border border-red-100 bg-white shadow-sm">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Development logo" class="h-full w-full object-cover">
                </span>
                <span class="leading-tight">
                    <span class="block text-lg font-black tracking-wide text-slate-950">REDLION</span>
                    <span class="block text-[11px] font-bold uppercase tracking-[.22em] text-red-600">Developments Inc.</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-bold text-slate-700 md:flex">
                <a href="{{ url('/') }}" class="nav-link hover:text-red-600">Home</a>
                <a href="{{ route('about') }}" class="nav-link is-active text-red-600">About Us</a>
                <a href="{{ url('/#properties') }}" class="nav-link hover:text-red-600">Properties</a>
                <a href="{{ url('/#calculator') }}" class="nav-link hover:text-red-600">Calculator</a>
                <a href="{{ url('/#process') }}" class="nav-link hover:text-red-600">Process</a>
                <a href="{{ url('/#inquiry') }}" class="nav-link hover:text-red-600">Contact</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <a href="{{ url('/#inquiry') }}" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-bold text-red-700 transition hover:bg-red-50">Inquire</a>
                <a href="{{ route('login') }}" class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">Login</a>
            </div>

            <button id="menuBtn" type="button" class="grid h-11 w-11 place-items-center rounded-lg border border-slate-200 text-slate-900 md:hidden" aria-label="Open menu" aria-expanded="false">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>

        <div id="mobileMenu" class="hidden border-t border-slate-100 bg-white px-5 py-5 md:hidden">
            <div class="flex flex-col gap-4 text-sm font-bold text-slate-700">
                <a href="{{ url('/') }}" class="mobile-link hover:text-red-600">Home</a>
                <a href="{{ route('about') }}" class="mobile-link text-red-600">About Us</a>
                <a href="{{ url('/#properties') }}" class="mobile-link hover:text-red-600">Properties</a>
                <a href="{{ url('/#calculator') }}" class="mobile-link hover:text-red-600">Calculator</a>
                <a href="{{ url('/#process') }}" class="mobile-link hover:text-red-600">Process</a>
                <a href="{{ url('/#inquiry') }}" class="mobile-link hover:text-red-600">Contact</a>
                <a href="{{ route('login') }}" class="mt-2 rounded-lg bg-red-600 px-5 py-3 text-center text-white">Login</a>
            </div>
        </div>
    </header>

    <main>
        <section class="brochure-frame bg-white pt-32 pb-20">
            <div class="mx-auto max-w-6xl px-5 lg:px-8">
                <div class="reference-copy">
                    <h1 class="brochure-title text-center text-5xl font-black uppercase tracking-wide text-slate-950 underline decoration-red-600 decoration-4 underline-offset-8 md:text-6xl">
                        Mission and Vision
                    </h1>

                    <div class="mx-auto mt-10 grid max-w-5xl gap-6 lg:grid-cols-2">
                        <div class="text-grid-card rounded-lg p-6" style="--grid-color:#84cc16">
                            <h2 class="pb-3 text-2xl font-bold italic text-slate-900">Mission:</h2>
                            <p class="mt-4 text-lg italic leading-8 text-slate-900">
                                <span class="mr-2 font-black not-italic">◆</span>
                                Become one of the leading companies who diligently practice honesty, Godliness, Quality and Durability on all of its projects, to deliver top quality workmanship that meets and exceeds all expectations from start to completion, thus ensuring complete clients satisfaction and building strong working relationships with clients.
                            </p>
                        </div>

                        <div class="text-grid-card rounded-lg p-6" style="--grid-color:#16a34a">
                            <h2 class="pb-3 text-2xl font-bold italic text-slate-900">Vision:</h2>
                            <p class="mt-4 text-lg italic leading-8 text-slate-900">
                                <span class="mr-2 font-black not-italic">◆</span>
                                To be established as one of the top Construction Company in the Country with highly competent consultants, technical development personnel, and establish a reputation as a company who is knowledgeable and experienced in construction technique to become one of the leading construction company in the construction industry.
                            </p>
                        </div>
                    </div>

                    <div class="mt-16">
                        <h2 class="brochure-title text-4xl font-black uppercase italic text-slate-800">Core Values</h2>
                        <div class="mt-5 grid gap-6 lg:grid-cols-2">
                            <div class="text-grid-card rounded-lg p-6" style="--grid-color:#dc2626">
                                <h3 class="pb-3 text-xl font-bold italic text-slate-900">We believe in ...</h3>
                                <div class="mt-4 space-y-2 text-lg font-bold italic leading-7 text-slate-900">
                                <p>People we work for</p>
                                <p>Total Accountability to our Clients</p>
                                <p>Dedication to Excellency, Integrity and Service</p>
                                <p>Team Work and Long-Term Relationships</p>
                            </div>
                            </div>

                            <div class="text-grid-card rounded-lg p-6" style="--grid-color:#475569">
                                <h3 class="pb-3 text-xl font-bold italic text-slate-900">We value...</h3>
                                <div class="mt-4 space-y-2 text-lg font-bold italic leading-7 text-slate-900">
                                <p>Safety, Quality and Work Ethics</p>
                                <p>Our Team Members</p>
                                <p>Superior Client's Service</p>
                                <p>Passion and Initiative</p>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="brochure-frame bg-white py-20">
            <div class="mx-auto max-w-6xl px-5 lg:px-8">
                <h2 class="brochure-title text-center text-5xl font-black uppercase tracking-wide text-red-700 md:text-6xl">
                    Redlion Operations
                </h2>

                <div class="reference-copy mt-10 grid gap-6 lg:grid-cols-3">
                    <div class="text-grid-card rounded-lg p-6 text-slate-900" style="--grid-color:#dc2626">
                        <h3 class="brochure-title pb-3 text-center text-3xl font-black uppercase text-slate-700">Civil Works</h3>
                        <div class="mt-5 space-y-5 text-base font-semibold leading-6">
                            <p>Provide civil engineering detailed drawings, estimates, and design data, site inspection Plan and execute site development</p>
                            <p>Design and construction of foundations, concrete slabs, ramps, containment wall, sump pit and others</p>
                            <p>Design and construction of powerhouse building, electrical controlling and others</p>
                            <p>Plumbing and sanitary installation below and above ground</p>
                            <p>Drainage and sewage system installation</p>
                            <p>Design fabrication and erection of superstructures like piping bridge and crossover, smoking stack structure, engine and auxiliary platforms and others</p>
                            <p>Power plant paving, surfacing and landscaping works.</p>
                        </div>

                    </div>

                    <div class="text-grid-card rounded-lg p-6 text-slate-900" style="--grid-color:#1d4ed8">
                        <h3 class="brochure-title pb-3 text-center text-3xl font-black uppercase text-slate-700">Electrical Works</h3>
                        <div class="mt-5 text-base font-semibold leading-6">
                            <p>Provide electrical engineering detailed drawings, estimates, and design data, site inspection</p>
                            <p class="mt-5">Electrical and instrumentation works as follows:</p>
                            <div class="ml-8 mt-5">
                                <p>Control panel installation</p>
                                <p>HV system works</p>
                                <p>MV system works</p>
                                <p>LV system works</p>
                                <p>DC system works</p>
                                <p>Connection and utility</p>
                                <p>Plant electrification and earthlings</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-grid-card rounded-lg p-6 text-slate-900" style="--grid-color:#f59e0b">
                            <h3 class="brochure-title pb-3 text-center text-3xl font-black uppercase text-slate-700">Mechanical Works</h3>
                            <div class="mt-5 space-y-5 text-base font-semibold leading-6">
                                <p>Provide mechanical engineering detailed drawings, estimates, design data, site inspection.</p>
                                <p>Installation of power generating sets, diesel and steam driven plants</p>
                                <p>Design and installation of industrial ventilation, air conditioning and exhaust valve cages</p>
                                <p>Design and fabrication and installation of piping and ducting works including structural support</p>
                                <p>Design, fabrication and erection of chimney / smoke stack</p>
                                <p>Industrial insulation and cladding works Epoxy coating and painting</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="brochure-frame bg-white py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="flex flex-col justify-between gap-5 border-b border-slate-200 pb-6 md:flex-row md:items-end">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[.22em] text-red-600">Redlion Team</p>
                        <h2 class="mt-3 text-4xl font-black text-slate-950 md:text-5xl">Profile of the engineers.</h2>
                    </div>
                    <p class="max-w-2xl leading-7 text-slate-600">A project team focused on practical planning, disciplined construction, quality inspection, and clear coordination from drawing board to turnover.</p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <article class="team-card overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="h-2 bg-red-600"></div>
                        <div class="p-6">
                            <div class="grid h-16 w-16 place-items-center rounded-lg bg-red-600 text-xl font-black text-white">EC</div>
                            <h3 class="mt-5 text-xl font-black text-slate-950">Engr. Carlos Reyes</h3>
                            <p class="mt-1 text-sm font-bold uppercase tracking-wide text-red-600">Project Engineer</p>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Leads site execution, manpower coordination, schedule monitoring, and quality checks for civil works.</p>
                        </div>
                    </article>

                    <article class="team-card overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="h-2 bg-sky-600"></div>
                        <div class="p-6">
                            <div class="grid h-16 w-16 place-items-center rounded-lg bg-slate-950 text-xl font-black text-white">AM</div>
                            <h3 class="mt-5 text-xl font-black text-slate-950">Engr. Andrea Mendoza</h3>
                            <p class="mt-1 text-sm font-bold uppercase tracking-wide text-sky-700">Civil Engineer</p>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Handles structural planning, quantity review, site inspection, and documentation for construction phases.</p>
                        </div>
                    </article>

                    <article class="team-card overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="h-2 bg-emerald-600"></div>
                        <div class="p-6">
                            <div class="grid h-16 w-16 place-items-center rounded-lg bg-emerald-700 text-xl font-black text-white">JR</div>
                            <h3 class="mt-5 text-xl font-black text-slate-950">Engr. Joshua Ramirez</h3>
                            <p class="mt-1 text-sm font-bold uppercase tracking-wide text-emerald-700">Electrical Engineer</p>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Prepares electrical layouts, estimates, equipment coordination, installation inspection, and utility support.</p>
                        </div>
                    </article>

                    <article class="team-card overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="h-2 bg-amber-500"></div>
                        <div class="p-6">
                            <div class="grid h-16 w-16 place-items-center rounded-lg bg-amber-500 text-xl font-black text-slate-950">LS</div>
                            <h3 class="mt-5 text-xl font-black text-slate-950">Engr. Luis Santos</h3>
                            <p class="mt-1 text-sm font-bold uppercase tracking-wide text-amber-700">Mechanical Engineer</p>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Supports mechanical design, installation planning, equipment review, fabrication checks, and safety compliance.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 py-12 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 md:grid-cols-[1fr_1fr_1.3fr] lg:px-8">
            <div>
                <p class="text-xl font-black text-white">REDLION</p>
                <p class="mt-1 text-xs font-bold uppercase tracking-[.22em] text-red-500">Development Incorporation</p>
                <p class="mt-4 text-sm leading-6">Construction, engineering, and property development built around quality, accountability, and long-term client relationships.</p>
            </div>

            <div>
                <p class="font-black text-white">Quick links</p>
                <div class="mt-4 grid gap-2 text-sm">
                    <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                    <a href="{{ url('/#properties') }}" class="hover:text-white">Properties</a>
                    <a href="{{ url('/#calculator') }}" class="hover:text-white">Calculator</a>
                    <a href="{{ url('/#inquiry') }}" class="hover:text-white">Contact</a>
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('navbar');
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');

            function updateChrome() {
                navbar.classList.toggle('shadow-lg', window.scrollY > 40);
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

            window.addEventListener('scroll', updateChrome, { passive: true });
            updateChrome();
        });
    </script>
</body>
</html>
