<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grossy - Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased"
      x-data="{ loginOpen: {{ $errors->any() ? 'true' : 'false' }} }"
      @keydown.escape.window="loginOpen = false">

    <!-- Top Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo / Brand Name -->
                <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600">
                    Grossy
                </a>

                <!-- Navbar Links & Login Button -->
                <div class="flex items-center space-x-6">
                    <a href="#home" class="text-gray-600 hover:text-indigo-600 font-medium">Home</a>
                    <a href="#about" class="text-gray-600 hover:text-indigo-600 font-medium">About</a>

                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-medium transition">
                            Dashboard
                        </a>
                    @else
                        <button @click="loginOpen = true"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-medium transition cursor-pointer">
                            Login
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Landing Page Content (Login click කළාම Blur වෙන කොටස) -->
    <main id="home" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-6">
            Welcome to <span class="text-indigo-600">Grossy</span>
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10">
            ඔයාගේ සිස්ටම් එකට පිවිසීමට ඉහත Navbar එකේ ඇති <strong>Login</strong> බොත්තම click කරන්න.
        </p>

        <div id="about" class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 text-left">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-2">Fast Management</h3>
                <p class="text-gray-600 text-sm">සියලුම දත්ත ඉක්මනින් සහ පහසුවෙන් කළමනාකරණය කරගන්න.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-2">Secure Access</h3>
                <p class="text-gray-600 text-sm">ආරක්ෂිත පරිශීලක ගිණුම් හරහා පද්ධතියට පිවිසෙන්න.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg text-gray-800 mb-2">Real-time Reports</h3>
                <p class="text-gray-600 text-sm">ඔබගේ ව්‍යාපාරයේ දෛනික වාර්තා එසැණින් බලාගන්න.</p>
            </div>
        </div>
    </main>

    <!-- Blurred Background + Login Pop-up Modal -->
    <div x-show="loginOpen"
         x-cloak
         x-transition.opacity
         @click.self="loginOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-md p-4">

        <!-- Modal Box -->
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8 relative">
            <!-- Close (X) Button -->
            <button @click="loginOpen = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl font-bold cursor-pointer">
                ✕
            </button>

            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Welcome Back</h2>
            <p class="text-sm text-center text-gray-500 mb-6">ඔබගේ ගිණුමට Login වන්න</p>

            <!-- Login Form (Breeze Login Route එකට Connect වේ) -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@example.com"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2 text-gray-600">Remember me</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition cursor-pointer">
                    Log in
                </button>
            </form>
        </div>
    </div>

</body>
</html>