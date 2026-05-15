<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>{{ config('app.name', 'Redlion Development Incorporation') }}</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
:root{
    --accent:#c8a96a;
}

/* Glass Navbar */
.glass {
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.7);
}

/* ===== MODERN LOGIN BUTTON ===== */
.btn-login-hero {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 12px 28px;
    font-weight: 700;
    font-size: 15px;
    border-radius: 14px;

    color: #fff;
    background: linear-gradient(135deg, #facc15, #ef4444, #b91c1c);

    border: none;
    outline: none;
    cursor: pointer;

    transition: all 0.35s ease;
    box-shadow: 0 10px 25px rgba(239,68,68,0.25);

    overflow: hidden;
}

/* Glow effect */
.btn-login-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: inherit;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
    transform: translateX(-100%);
    transition: 0.6s;
}

.btn-login-hero:hover::before {
    transform: translateX(100%);
}

/* Hover */
.btn-login-hero:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 35px rgba(239,68,68,0.35);
}

/* Click effect */
.btn-login-hero:active {
    transform: scale(0.96);
}

/* Icon animation */
.btn-login-hero svg {
    transition: transform 0.3s ease;
}
.btn-login-hero:hover svg {
    transform: translateX(4px);
}

/* Card Hover */
.card-modern{
    transition:0.4s;
}
.card-modern:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

/* Fade animation */
.fade-in{
    opacity:0;
    transform:translateY(30px);
    transition:0.8s;
}
.fade-in.show{
    opacity:1;
    transform:translateY(0);
}
.gold-border-glow {
  border: 5px solid #FFD700;
  box-shadow: 0 0 0 8px rgba(255, 215, 0, 0.18), 0 8px 32px 0 rgba(220, 180, 38, 0.18);
  background-clip: padding-box;
}
</style>

</head>

<body class="font-[Inter] text-gray-800 bg-white">

<!-- ================= MODERN NAVBAR ================= -->
<header id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 bg-white/80 backdrop-blur-xl border-b border-red-100">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <!-- Logo -->
        <a href="#" class="flex items-center gap-3 group">

    <!-- Logo Image -->
    <div class="w-12 h-12 rounded-lg overflow-hidden shadow-md group-hover:scale-105 transition duration-300">
        <img src="{{ asset('images/logo.jpg') }}"
             alt="RedLion Logo"
             class="w-full h-full object-cover">
    </div>

    <!-- Company Name -->
    <div class="leading-tight">
        <h1 class="text-lg font-bold tracking-tight text-gray-900 group-hover:text-red-600 transition duration-300">
            REDLION
        </h1>
        <span class="text-xs text-red-600 font-semibold tracking-wider">
            DEVELOPMENTS INC.
        </span>
    </div>

</a>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="#" class="text-gray-700 hover:text-red-600 transition relative group">
                Home
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
             <a href="#" class="text-gray-700 hover:text-red-600 transition relative group">
                About
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a href="#" class="text-gray-700 hover:text-red-600 transition relative group">
                Properties
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a href="#" class="text-gray-700 hover:text-red-600 transition relative group">
                Premium
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a href="#" class="text-gray-700 hover:text-red-600 transition relative group">
                Contact
                <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
            </a>

            <div class="h-5 w-px bg-gray-300"></div>

            <a href="{{ route('login') }}" class="btn-login-hero">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 12H3m0 0l4-4m-4 4l4 4m13-4v6a2 2 0 01-2 2H7a2 2 0 01-2-2v-6" />
    </svg>
    Login
</a>
        </nav>

        <!-- Mobile Button -->
        <button id="menuBtn" class="md:hidden text-gray-900 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-red-100">
        <div class="flex flex-col space-y-4 px-6 py-6 text-gray-700">
            <a href="#" class="hover:text-red-600 transition font-medium">Home</a>
            <a href="#" class="hover:text-red-600 transition font-medium">About</a>
            <a href="#" class="hover:text-red-600 transition font-medium">Properties</a>
            <a href="#" class="hover:text-red-600 transition font-medium">Featured</a>
            <a href="#" class="hover:text-red-600 transition font-medium">Premium</a>
            <a href="#" class="hover:text-red-600 transition font-medium">Contact</a>
            <div class="border-t border-gray-200 pt-4 space-y-3">
                <a href="{{ route('login') }}" class="btn-login-hero">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 12H3m0 0l4-4m-4 4l4 4m13-4v6a2 2 0 01-2 2H7a2 2 0 01-2-2v-6" />
    </svg>
    Login
</a>
            </div>
        </div>
    </div>
</header>

<!-- ================= MODERN HERO SECTION ================= -->
<section class="relative h-screen pt-16 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 grid-pattern opacity-30"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-red-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-red-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

    <div class="relative max-w-7xl mx-auto px-6 h-full">
        <div class="grid lg:grid-cols-2 gap-12 items-center h-full">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="inline-block">
                    <span class="inline-block px-4 py-2 bg-red-50 border border-red-200 rounded-full text-sm font-semibold text-red-600">
                        🏆 ADVERTISEMENT
                    </span>
                </div>

                <h1 class="text-6xl lg:text-7xl font-black leading-tight text-gray-900">
                    Building Your
                    <span class="bg-gradient-to-r from-red-600 to-red-700 bg-clip-text text-transparent">
                        Dream Home
                    </span>
                </h1>
Featured
                <p class="text-xl text-gray-600 leading-relaxed max-w-lg">
                    Discover premium residential and commercial developments crafted with precision. Your journey to owning a luxury property starts here.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="px-8 py-4 hero-gradient border-2 border-red-600 text-red-600 font-semibold rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 text-center">
                      Explore Properties
                    </a>
                    <button class="px-8 py-4 border-2 border-red-600 text-red-600 font-semibold rounded-xl hover:bg-red-50 transition-all duration-300">
                        Schedule Tour
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 pt-8 border-t border-gray-200">
                    <div>
                        <div class="text-3xl font-black text-red-600">500+</div>
                        <p class="text-sm text-gray-600 mt-1">Properties</p>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-red-600">50K+</div>
                        <p class="text-sm text-gray-600 mt-1">Happy Clients</p>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-red-600">20+</div>
                        <p class="text-sm text-gray-600 mt-1">Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Hero Image -->
            <div class="relative hidden lg:block">
                <div class="absolute inset-0 bg-gradient-to-br from-red-600 to-red-700 rounded-3xl blur-3xl opacity-30"></div>
                <div class="relative bg-gradient-to-br from-red-50 to-red-100 rounded-3xl p-8 overflow-hidden">
                    <div class="absolute inset-0 grid-pattern opacity-10"></div>
                    <div class="relative h-full bg-gradient-to-br from-red-600 to-red-700 rounded-2xl flex items-center justify-center overflow-hidden">
                        <svg class="w-32 h-32 text-white opacity-30" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= FEATURED PROPERTIES (3 ITEMS + DB IMAGES) ================= -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="flex justify-between items-end mb-10">
      <div>
        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-2">
          Featured <span class="text-red-600">Listings</span>
        </h2>
        <p class="text-gray-600">Premium properties handpicked for you</p>
      </div>

      <div class="hidden sm:flex items-center gap-3">
        <button type="button" data-prev
          class="h-10 w-10 rounded-full border border-gray-200 bg-white/70 backdrop-blur-md shadow-sm hover:shadow-md transition grid place-items-center">
          <svg class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <button type="button" data-next
          class="h-10 w-10 rounded-full border border-gray-200 bg-white/70 backdrop-blur-md shadow-sm hover:shadow-md transition grid place-items-center">
          <svg class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>

        <a href="#"
          class="ml-2 text-red-600 hover:text-red-700 font-semibold">View All →</a>
      </div>
    </div>

    <style>
        /* fade for readability */
  .img-fade:after{
    content:"";
    position:absolute; inset:0;
    background: linear-gradient(to top, rgba(0,0,0,.55), rgba(0,0,0,.10) 45%, rgba(0,0,0,0) 70%);
    pointer-events:none;
  }

  /* focus effect */
  .focus-card{
    transform: scale(.94);
    opacity: .88;
    filter: saturate(.95);
    transition: transform .25s ease, opacity .25s ease, filter .25s ease;
  }
  .focus-card.is-active{
    transform: scale(1);
    opacity: 1;
    filter: saturate(1.05);
  }

  /* snap helpers */
  .snap-x { scroll-snap-type: x mandatory; }
  .snap-center { scroll-snap-align: center; }
  .no-scrollbar::-webkit-scrollbar { display:none; }
  .no-scrollbar { scrollbar-width:none; }

      @keyframes shimmer { 0% { background-position: -600px 0 } 100% { background-position: 600px 0 } }
      .shimmer {
        background: linear-gradient(90deg, rgba(229,231,235,.65) 25%, rgba(243,244,246,.95) 37%, rgba(229,231,235,.65) 63%);
        background-size: 1200px 100%;
        animation: shimmer 1.2s infinite linear;
      }
    </style>


      <div id="featuredTrack" class="flex gap-6 overflow-x-auto no-scrollbar snap-x pb-4 px-6" style="scroll-behavior:smooth; scroll-padding-left:1.5rem; scroll-padding-right:1.5rem;">
        <a href="#" class="focus-card snap-center shrink-0 w-[90%] sm:w-[70%] md:w-[48%] lg:w-[30%] group block rounded-3xl overflow-hidden border border-gray-200 bg-white shadow hover:shadow-xl transition">
          <div class="relative h-64 overflow-hidden img-fade bg-gray-200"></div>
          <div class="p-6 flex flex-col">
            <p class="text-[11px] font-extrabold tracking-widest text-red-600 uppercase">Featured</p>
            <h3 class="text-2xl font-black text-gray-900 mt-2 leading-tight">Luxury Residence</h3>
            <p class="mt-2 text-gray-500 text-sm">Cagayan de Oro City</p>
          </div>
        </a>
        <a href="#" class="focus-card snap-center shrink-0 w-[90%] sm:w-[70%] md:w-[48%] lg:w-[30%] group block rounded-3xl overflow-hidden border border-gray-200 bg-white shadow hover:shadow-xl transition">
          <div class="relative h-64 overflow-hidden img-fade bg-gray-200"></div>
          <div class="p-6 flex flex-col">
            <p class="text-[11px] font-extrabold tracking-widest text-red-600 uppercase">Featured</p>
            <h3 class="text-2xl font-black text-gray-900 mt-2 leading-tight">Modern Estate</h3>
            <p class="mt-2 text-gray-500 text-sm">Prime Development Area</p>
          </div>
        </a>
        <a href="#" class="focus-card snap-center shrink-0 w-[90%] sm:w-[70%] md:w-[48%] lg:w-[30%] group block rounded-3xl overflow-hidden border border-gray-200 bg-white shadow hover:shadow-xl transition">
          <div class="relative h-64 overflow-hidden img-fade bg-gray-200"></div>
          <div class="p-6 flex flex-col">
            <p class="text-[11px] font-extrabold tracking-widest text-red-600 uppercase">Featured</p>
            <h3 class="text-2xl font-black text-gray-900 mt-2 leading-tight">Premium Lot</h3>
            <p class="mt-2 text-gray-500 text-sm">Residential Community</p>
          </div>
        </a>
        <div class="shrink-0 w-6"></div>
      </div>

  </div>
</section>


<!-- ================= PREMIUM DEVELOPMENTS ADVERTISEMENT ================= -->
<section class="relative py-32 bg-gradient-to-r from-black via-gray-950 to-black overflow-hidden">
  <!-- Animated Background Elements -->
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-0 left-0 w-96 h-96 bg-yellow-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- Left Content -->
      <div class="space-y-8">
        <!-- Badge -->
        <div class="inline-block">
          <span class="bg-gradient-to-r from-yellow-500 to-orange-500 text-black px-6 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
            ⭐ Exclusive Opportunity
          </span>
        </div>

        <!-- Headi  ng -->
        <h2 class="text-5xl lg:text-6xl font-black leading-tight">
          <span class="bg-gradient-to-r from-yellow-400 via-yellow-500 to-orange-500 bg-clip-text text-transparent">
            Premium Developments
          </span>
          <br>
          <span class="text-white">Reimagined Living</span>
        </h2>

        <!-- Description -->
        <p class="text-lg text-gray-300 leading-relaxed max-w-xl">
          Experience unparalleled luxury and sophistication. Our curated selection of premium property developments represents the pinnacle of modern architecture, strategic locations, and exceptional investment potential.
        </p>

        <!-- Key Features -->
        <div class="space-y-4">
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center mt-1">
              <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Strategic Locations</h4>
              <p class="text-gray-400 text-sm">Prime locations in premium destinations</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center mt-1">
              <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Flexible Payment Plans</h4>
              <p class="text-gray-400 text-sm">Multiple financing options for your convenience</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center mt-1">
              <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Expert Guidance</h4>
              <p class="text-gray-400 text-sm">Dedicated support throughout your journey</p>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center mt-1">
              <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Strong ROI Potential</h4>
              <p class="text-gray-400 text-sm">Proven track record of capital appreciation</p>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-800">
          <div>
            <div class="text-3xl font-black text-yellow-400">500+</div>
            <p class="text-sm text-gray-400 mt-2">Premium Units Available</p>
          </div>
          <div>
            <div class="text-3xl font-black text-yellow-400">98%</div>
            <p class="text-sm text-gray-400 mt-2">Client Satisfaction</p>
          </div>
          <div>
            <div class="text-3xl font-black text-yellow-400">15+</div>
            <p class="text-sm text-gray-400 mt-2">Years Experience</p>
          </div>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 pt-8">
          <a href="#"
             class="px-8 py-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-black font-bold rounded-lg hover:shadow-2xl hover:shadow-yellow-500/50 transition-all duration-300 transform hover:scale-105 text-center">
            Explore Premium Projects
            <span class="ml-2">→</span>
          </a>
          <button
             class="px-8 py-4 border-2 border-yellow-500 text-yellow-400 font-bold rounded-lg hover:bg-yellow-500/10 transition-all duration-300 text-center">
            Schedule Private Tour
          </button>
        </div>
      </div>

      <!-- Right Showcase -->
      <div class="relative gold-border-glow rounded-3xl shadow-xl w-full max-w-2xl mx-auto lg:max-w-3xl xl:max-w-4xl">
        <div class="grid grid-cols-2 gap-6 xl:gap-8">
            <div class="col-span-2 relative rounded-2xl overflow-hidden h-[28rem] xl:h-[34rem] group bg-gradient-to-br from-yellow-600 to-orange-600 flex items-center justify-center">
              <svg class="w-24 h-24 text-white opacity-30" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
              </svg>
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <div class="absolute bottom-4 left-4 right-4">
                <p class="text-yellow-400 text-sm font-bold">FEATURED PROJECT</p>
                <h3 class="text-white text-lg font-bold mt-2">Luxury Development</h3>
              </div>
            </div>
            <div class="relative rounded-xl overflow-hidden h-60 xl:h-72 bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center">
              <svg class="w-12 h-12 text-white opacity-30" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
              </svg>
            </div>
            <div class="relative rounded-xl overflow-hidden h-60 xl:h-72 bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center">
              <svg class="w-12 h-12 text-white opacity-30" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
              </svg>
            </div>
        </div>

        <!-- Decorative Badge -->
        <div class="absolute -top-4 -right-4 bg-yellow-500 text-black px-6 py-3 rounded-full font-black text-lg shadow-lg transform rotate-12">
          ✨ PREMIUM
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= CTA SECTION ================= -->
<section class="py-20 bg-gradient-to-r from-red-600 to-red-700 text-white">
    <div class="max-w-4xl mx-auto text-center px-6">
        <h2 class="text-5xl font-black mb-4">Ready to Invest?</h2>
        <p class="text-lg text-red-50 mb-8">
            Find your perfect property today. Our team is here to help you every step of the way.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button class="px-8 py-4 bg-white text-red-600 font-bold rounded-lg hover:bg-gray-100 transition">
                Schedule Consultation
            </button>
            <a href="#"
               class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-2xl border border-white/30 bg-gradient-to-r from-white/10 to-white/5 backdrop-blur-lg text-white font-bold tracking-wide shadow-2xl hover:shadow-white/20 hover:bg-gradient-to-r hover:from-white/20 hover:to-white/10 hover:scale-[1.05] hover:-translate-y-1 transition-all duration-500 ease-out overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 relative z-10 group-hover:rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18m0 0-6-6m6 6-6 6"/>
                </svg>
                <span class="relative z-10">Browse Properties</span>
                <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out"></div>
            </a>
        </div>
    </div>
</section>

<!-- ================= LOCATION SECTION ================= -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                Properties by <span class="text-red-600">Location</span>
            </h2>
            <p class="text-gray-600 text-lg">
                Discover exceptional developments across prime destinations
            </p>
        </div>

        <!-- Location Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 auto-rows-fr">
            <a href="#"
              class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden min-h-[26rem] flex flex-col justify-between">
              <div class="relative h-80 md:h-96 xl:h-[28rem] overflow-hidden bg-gray-200">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                  <h3 class="text-2xl font-extrabold drop-shadow-lg">Cagayan de Oro</h3>
                </div>
              </div>
              <div class="flex items-center justify-between p-6">
                <span class="text-gray-700 text-base font-semibold">Featured Properties</span>
                <span class="text-red-600 group-hover:translate-x-1 transition font-bold text-2xl">&rarr;</span>
              </div>
            </a>
            <a href="#"
              class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden min-h-[26rem] flex flex-col justify-between">
              <div class="relative h-80 md:h-96 xl:h-[28rem] overflow-hidden bg-gray-200">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                  <h3 class="text-2xl font-extrabold drop-shadow-lg">Uptown</h3>
                </div>
              </div>
              <div class="flex items-center justify-between p-6">
                <span class="text-gray-700 text-base font-semibold">Premium Homes</span>
                <span class="text-red-600 group-hover:translate-x-1 transition font-bold text-2xl">&rarr;</span>
              </div>
            </a>
            <a href="#"
              class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden min-h-[26rem] flex flex-col justify-between">
              <div class="relative h-80 md:h-96 xl:h-[28rem] overflow-hidden bg-gray-200">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                  <h3 class="text-2xl font-extrabold drop-shadow-lg">Cugman</h3>
                </div>
              </div>
              <div class="flex items-center justify-between p-6">
                <span class="text-gray-700 text-base font-semibold">Residential Lots</span>
                <span class="text-red-600 group-hover:translate-x-1 transition font-bold text-2xl">&rarr;</span>
              </div>
            </a>
        </div>

        <!-- Quick Filters -->
    </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-black text-gray-900 text-center mb-16">
            Why Choose <span class="text-red-600">Redlion</span>?
        </h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="bg-red-50 rounded-2xl p-8 border border-red-100 hover:border-red-300 transition">
                <div class="w-14 h-14 bg-red-600 rounded-lg flex items-center justify-center mb-4 text-white text-2xl">🏗️</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Built</h3>
                <p class="text-gray-600">Each project is crafted with premium materials and expert construction standards.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-red-50 rounded-2xl p-8 border border-red-100 hover:border-red-300 transition">
                <div class="w-14 h-14 bg-red-600 rounded-lg flex items-center justify-center mb-4 text-white text-2xl">📍</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Prime Locations</h3>
                <p class="text-gray-600">Strategically positioned properties in high-demand areas with strong growth potential.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-red-50 rounded-2xl p-8 border border-red-100 hover:border-red-300 transition">
                <div class="w-14 h-14 bg-red-600 rounded-lg flex items-center justify-center mb-4 text-white text-2xl">💰</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Flexible Payments</h3>
                <p class="text-gray-600">Multiple payment schemes and financing options to suit your budget.</p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-red-50 rounded-2xl p-8 border border-red-100 hover:border-red-300 transition">
                <div class="w-14 h-14 bg-red-600 rounded-lg flex items-center justify-center mb-4 text-white text-2xl">🤝</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Expert Support</h3>
                <p class="text-gray-600">Dedicated team to guide you through every step of your property journey.</p>
            </div>
        </div>
    </div>
</section>
<!-- ================= PUBLIC INQUIRY FORM ================= -->
<section id="inquiry" class="py-20 bg-white">
    <div class="max-w-2xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Send Us an Inquiry</h2>
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input id="name" name="name" type="text" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Contact Number</label>
                <input id="phone" name="phone" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="property_id" class="block text-sm font-medium text-gray-700">Property</label>
                <select id="property_id" name="property_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Select a property</option>
                    <option value="luxury-residence">Luxury Residence</option>
                    <option value="modern-estate">Modern Estate</option>
                    <option value="premium-lot">Premium Lot</option>
                </select>
            </div>
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                <textarea id="message" name="message" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
            </div>
            <button type="submit" class="px-6 py-3 hero-gradient text-white rounded-lg">Send Inquiry</button>
        </form>
    </div>
</section>

<!-- small script to handle inquiries from property cards -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.inquire-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var propId = this.dataset.id;
                var select = document.getElementById('property_id');
                if(select) {
                    select.value = propId;
                }
                window.location.hash = 'inquiry';
            });
        });
    });
</script>


<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-gray-400 pt-20 pb-10 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-4 gap-12">
        <!-- Company Info -->
        <div>
            <h3 class="text-white text-xl font-bold">REDLION</h3>
            <h6 class="text-sm text-red-600 uppercase tracking-wide mb-4">Development Incorporation</h6>
            <p class="text-sm leading-relaxed mb-6">
                Premium real estate developments designed for modern living and exceptional investment returns.
            </p>
            <p class="text-sm">
                📍 East Horizon, Cugman<br>
                Cagayan de Oro City, Philippines
            </p>
            <p class="text-sm mt-3">
                📞 +63 9XX XXX XXXX<br>
                ✉️ info@redlionrealestate.com
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h4 class="text-white font-bold mb-6">Quick Links</h4>
            <ul class="space-y-3 text-sm">
                <li><a href="#" class="hover:text-red-600 transition">Home</a></li>
                <li><a href="#" class="hover:text-red-600 transition">Properties</a></li>
                <li><a href="#" class="hover:text-red-600 transition">Featured</a></li>
                <li><a href="#" class="hover:text-red-600 transition">Premium</a></li>
                <li><a href="#" class="hover:text-red-600 transition">Contact</a></li>
            </ul>
        </div>

        <!-- Google Map -->
        <div class="lg:col-span-2">
            <h4 class="text-white font-bold mb-4">Our Location</h4>
            <div class="rounded-xl overflow-hidden border border-gray-700">
                <iframe
                    src="https://www.google.com/maps?q=East+Horizon+Cugman+Cagayan+de+Oro+City&output=embed"
                    width="100%"
                    height="200"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Newsletter & Social -->
    <div class="max-w-7xl mx-auto px-6 mt-12 pt-8 border-t border-gray-800">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <!-- Newsletter -->
            <div>
                <h4 class="text-white font-bold mb-3">Subscribe to Our Newsletter</h4>
                <form class="flex gap-2">
                    <input
                        type="email"
        placeholder="Enter your email"
                        class="flex-1 px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 text-white text-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-600"
                    >
                    <button
                        type="submit"
                        class="px-6 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition">
                        Subscribe
                    </button>
                </form>
            </div>

            <!-- Social Icons -->
            <div class="flex gap-4 md:justify-end">
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.9v-7H7.5v-3h3V9.5c0-3 1.8-4.6 4.5-4.6 1.3 0 2.6.2 2.6.2v3h-1.5c-1.5 0-2 1-2 2v2.4h3.3l-.5 3h-2.8v7A10 10 0 0022 12z"/></svg>
                </a>
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm5 5a5 5 0 110 10 5 5 0 010-10zm6.5-.8a1.3 1.3 0 110 2.6 1.3 1.3 0 010-2.6z"/></svg>
                </a>
                <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a3 3 0 00-2.1-2.1C17.8 4.5 12 4.5 12 4.5s-5.8 0-7.5.6a3 3 0 00-2.1 2.1A31.7 31.7 0 002 12a31.7 31.7 0 00.4 4.8 3 3 0 002.1 2.1c1.7.6 7.5.6 7.5.6s5.8 0 7.5-.6a3 3 0 002.1-2.1A31.7 31.7 0 0022 12a31.7 31.7 0 00-.4-4.8zM10 15.5v-7l6 3.5-6 3.5z"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="max-w-7xl mx-auto px-6 mt-8 pt-8 border-t border-gray-800 text-center text-sm text-gray-500">
        © 2026 REDLION Development Incorporation. All rights reserved.
    </div>
</footer>

<!-- ================= SCRIPTS ================= -->
<script>
  const menuBtn = document.getElementById('menuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const navbar = document.getElementById('navbar');

  menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

  // Navbar scroll effect
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.classList.add('shadow-lg');
    } else {
      navbar.classList.remove('shadow-lg');
    }
  });


</script>
<script>
(function () {
  const track = document.getElementById('featuredTrack');
  if (!track) return;

  const prevBtn = document.querySelector('[data-prev]');
  const nextBtn = document.querySelector('[data-next]');

  const getStep = () => {
    const card = track.querySelector('a.snap-center');
    if (!card) return track.clientWidth * 0.9;
    const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 24);
    return card.getBoundingClientRect().width + gap;
  };

  prevBtn?.addEventListener('click', () => track.scrollBy({ left: -getStep(), behavior: 'smooth' }));
  nextBtn?.addEventListener('click', () => track.scrollBy({ left:  getStep(), behavior: 'smooth' }));
})();
</script>

</body>
</html>
