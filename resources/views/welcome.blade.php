<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title>Grossy Food City - Inventory & Store Management</title>

    <!-- Modern Clean Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        [x-cloak] {
            display: none !important;
        }

        .safe-top {
            padding-top: env(safe-area-inset-top);
        }

        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }

        .soft-light-shadow {
            text-shadow: 0 1px 16px rgba(255, 255, 255, 0.9);
        }
    </style>
</head>

<body
    class="antialiased bg-slate-100 text-slate-900 min-h-dvh w-full overflow-x-hidden selection:bg-emerald-500 selection:text-white"
    x-data="{
          loginModal: {{ $errors->any() ? 'true' : 'false' }},
          showPassword: false,
          showForgotNote: false,
          activeSlide: 0,
          touchStartX: 0,
          touchEndX: 0,
          slides: [
              {
                  image: '{{ asset('images/img1.jpg') }}',
                  badge: 'GROSSY FOOD CITY PORTAL',
                  title: 'Empowering Our Daily Store Team',
                  subtitle: 'Unified inventory, stock, and supplier management built for modern retail operations.'
              },
              {
                  image: '{{ asset('images/img2.jpg') }}',
                  badge: 'CATEGORY & SHELF CONTROL',
                  title: 'Organized Produce & Grocery Stock',
                  subtitle: 'Keep every department neatly categorized and well-stocked with real-time updates.'
              },
              {
                  image: '{{ asset('images/img3.jpg') }}',
                  badge: 'SMART DIGITAL TRACKING',
                  title: 'Fast QR & Item Code Management',
                  subtitle: 'Track fresh produce and packaged goods accurately across the entire store.'
              },
              {
                  image: '{{ asset('images/img4.jpg') }}',
                  badge: 'LIVE STOCK MONITORING',
                  title: 'Instant Floor & Inventory Visibility',
                  subtitle: 'Check item availability, update quantities, and prevent daily stock shortages.'
              },
              {
                  image: '{{ asset('images/img5.jpg') }}',
                  badge: 'ACCURATE RECORD KEEPING',
                  title: 'Precision Stock Audits & Logs',
                  subtitle: 'Maintain reliable daily product records and supplier delivery histories.'
              },
              {
                  image: '{{ asset('images/img6.jpg') }}',
                  badge: 'COMPLETE AISLE OVERVIEW',
                  title: 'Streamlined Supermarket Operations',
                  subtitle: 'Manage hundreds of daily retail items effortlessly from one central dashboard.'
              },
              {
                  image: '{{ asset('images/img7.jpg') }}',
                  badge: 'RETAIL & BILLING SUPPORT',
                  title: 'Seamless Counter & Price Updates',
                  subtitle: 'Ensure accurate product pricing and smooth checkout operations every day.'
              },
              {
                  image: '{{ asset('images/img8.jpg') }}',
                  badge: 'FRESHNESS & QUALITY FIRST',
                  title: 'Fresh Stock Managed Smarter',
                  subtitle: 'Sign in to add, update, and monitor all Grossy Food City inventory records.'
              }
          ],
          timer: null,
          startSlider() {
              this.timer = setInterval(() => {
                  if (!this.loginModal) {
                      this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                  }
              }, 4500);
          },
          nextSlide() {
              this.activeSlide = (this.activeSlide + 1) % this.slides.length;
              this.resetTimer();
          },
          prevSlide() {
              this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
              this.resetTimer();
          },
          goToSlide(index) {
              this.activeSlide = index;
              this.resetTimer();
          },
          resetTimer() {
              clearInterval(this.timer);
              this.startSlider();
          },
          handleTouchStart(e) {
              this.touchStartX = e.changedTouches[0].screenX;
          },
          handleTouchEnd(e) {
              this.touchEndX = e.changedTouches[0].screenX;
              const diff = this.touchStartX - this.touchEndX;
              if (Math.abs(diff) > 45) {
                  diff > 0 ? this.nextSlide() : this.prevSlide();
              }
          }
      }" x-init="startSlider()" @keydown.escape.window="loginModal = false">

    <!-- Translucent Frosted Light Navbar -->
    <header class="fixed top-0 inset-x-0 z-30 safe-top bg-white/25 backdrop-blur-md border-b border-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-14 sm:h-16 flex items-center justify-between">
            <!-- Left: Clean Logo + Grossy Food City -->
            <a href="/" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.png') }}" alt="Grossy Food City Logo"
                    class="h-8 w-8 sm:h-9 sm:w-9 object-contain transition-transform duration-300 group-hover:scale-105">
                <span class="text-base sm:text-xl font-extrabold tracking-tight text-slate-900 soft-light-shadow">
                    Grossy <span class="text-emerald-600">Food City</span>
                </span>
            </a>

            <!-- Right: Single Login / Dashboard Button -->
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs sm:text-sm font-bold transition shadow-sm">
                        Dashboard
                    </a>
                @else
                    <button @click="loginModal = true"
                        class="px-4 py-2 rounded-xl bg-white/80 hover:bg-emerald-600 active:scale-95 text-slate-800 hover:text-white border border-white/75 hover:border-emerald-600 text-xs sm:text-sm font-bold backdrop-blur-md transition-all duration-200 flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Sign In</span>
                    </button>
                @endauth
            </div>
        </div>
    </header>

    <!-- Full-Screen Light Auto-Sliding Hero Section -->
    <main @touchstart="handleTouchStart($event)" @touchend="handleTouchEnd($event)"
        class="relative w-full min-h-dvh flex items-end sm:items-center overflow-hidden">

        <!-- Background Images Loop -->
        <template x-for="(slide, index) in slides" :key="'img-' + index">
            <div x-show="activeSlide === index" x-transition:enter="transition ease-out duration-1000"
                x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-700" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="absolute inset-0">
                <img :src="slide.image" :alt="slide.title"
                    class="w-full h-full object-cover object-center saturate-125 contrast-105">

                <!-- Soft Light Left Fade + Vibrant Unobstructed Right Side -->
                <div
                    class="absolute inset-0 bg-gradient-to-t from-white/70 via-white/15 to-transparent sm:bg-gradient-to-r sm:from-white/80 sm:via-white/25 sm:to-transparent">
                </div>
            </div>
        </template>

        <!-- Desktop Navigation Arrows -->
        <button @click="prevSlide()" aria-label="Previous Slide"
            class="hidden lg:flex absolute left-5 z-20 w-10 h-10 rounded-full bg-white/70 hover:bg-emerald-600 text-slate-800 hover:text-white border border-white/75 backdrop-blur-md items-center justify-center transition cursor-pointer shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button @click="nextSlide()" aria-label="Next Slide"
            class="hidden lg:flex absolute right-5 z-20 w-10 h-10 rounded-full bg-white/70 hover:bg-emerald-600 text-slate-800 hover:text-white border border-white/75 backdrop-blur-md items-center justify-center transition cursor-pointer shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Synchronized Changing Text -->
        <div class="relative z-20 max-w-7xl mx-auto px-5 sm:px-14 lg:px-20 w-full pb-24 pt-24 sm:py-0">
            <div class="max-w-xl">
                <template x-for="(slide, index) in slides" :key="'text-' + index">
                    <div x-show="activeSlide === index" x-transition:enter="transition ease-out duration-700"
                        x-transition:enter-start="opacity-0 translate-y-3"
                        x-transition:enter-end="opacity-100 translate-y-0">

                        <!-- Light Frosted Pill Badge -->
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/80 border border-emerald-600/30 backdrop-blur-md mb-4 shadow-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span x-text="slide.badge"
                                class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-emerald-700">
                            </span>
                        </div>

                        <!-- Clean Dark Heading -->
                        <h1 x-text="slide.title"
                            class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15] soft-light-shadow">
                        </h1>

                        <!-- Clean Dark Subtitle -->
                        <p x-text="slide.subtitle"
                            class="mt-3.5 sm:mt-4 text-sm sm:text-base font-semibold text-slate-800 leading-relaxed soft-light-shadow">
                        </p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Slide Indicator Dots -->
        <div class="fixed bottom-11 sm:bottom-12 inset-x-0 z-20 px-5 flex items-center justify-center gap-1.5">
            <template x-for="(slide, index) in slides" :key="'dot-' + index">
                <button @click="goToSlide(index)" :aria-label="'Slide ' + (index + 1)"
                    class="py-2 px-0.5 flex items-center justify-center cursor-pointer group">
                    <span
                        :class="activeSlide === index ? 'w-7 bg-emerald-600' : 'w-2 bg-slate-900/35 group-hover:bg-slate-900/70'"
                        class="h-1.5 rounded-full transition-all duration-300 block"></span>
                </button>
            </template>
        </div>
    </main>

    <!-- Translucent Frosted Light Footer -->
    <footer class="fixed bottom-0 inset-x-0 z-30 safe-bottom bg-white/25 backdrop-blur-md border-t border-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-9 flex items-center justify-between text-[11px] text-slate-800">
            <span class="soft-light-shadow">&copy; {{ date('Y') }} <strong class="font-bold text-slate-950">Grossy Food
                    City</strong>. All rights reserved.</span>
            <span class="hidden sm:inline text-slate-700 font-medium soft-light-shadow">Inventory &amp; Store Management
                System</span>
        </div>
    </footer>

    <!-- Taller, Clean Light Login Modal -->
    <div x-cloak x-show="loginModal" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" @click.self="loginModal = false"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/30 backdrop-blur-md p-0 sm:p-4">

        <div x-show="loginModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
            class="w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl bg-white/95 backdrop-blur-xl border border-white/80 px-6 pt-4 pb-8 sm:px-8 sm:py-9 shadow-2xl relative text-slate-800">

            <!-- Mobile Bottom Sheet Drag Handle -->
            <div class="w-10 h-1 bg-slate-300 rounded-full mx-auto mb-4 sm:hidden"></div>

            <!-- Close Button -->
            <button @click="loginModal = false" aria-label="Close modal"
                class="absolute top-4 right-4 w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition text-xl leading-none cursor-pointer">
                &times;
            </button>

            <!-- Modal Header (Clean Logo Without Extra Box) -->
            <div class="flex flex-col items-center text-center mb-7">
                <img src="{{ asset('images/logo.png') }}" alt="Grossy Food City Logo"
                    class="h-14 w-14 object-contain mb-3">
                <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-600">Grossy Food City</span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Staff System Login</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5">Sign in to manage products, stock, and suppliers</p>
            </div>

            <!-- Validation Error Message -->
            @if ($errors->any())
                <div
                    class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-600 font-medium flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Login Form (Spacious Vertical Height) -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        placeholder="admin@grossy.com"
                        class="w-full px-4 py-3 text-base sm:text-sm rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                            autocomplete="current-password" placeholder="••••••••"
                            class="w-full pl-4 pr-11 py-3 text-base sm:text-sm rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition">
                        <button type="button" @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Remember me</span>
                    </label>
                    <button type="button" @click="showForgotNote = !showForgotNote"
                        class="font-semibold text-emerald-600 hover:text-emerald-700 cursor-pointer">
                        Forgot password?
                    </button>
                </div>
                <div x-cloak x-show="showForgotNote" x-transition
                    class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                    <strong>POS Security Policy:</strong> Staff members should contact the Store Admin to reset a
                    forgotten password. Admins should use the offline recovery procedure.
                </div>

                <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white text-sm font-bold transition shadow-lg shadow-emerald-600/25 cursor-pointer mt-3">
                    Sign In
                </button>
            </form>
        </div>
    </div>

</body>

</html>