<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Panel</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800 antialiased flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="flex items-center justify-center gap-3 mb-8 text-white">
            <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30">
                <i data-lucide="utensils-crossed" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Restaurant</h1>
                <p class="text-xs text-gray-400 font-medium tracking-wide">ADMIN PANEL</p>
            </div>
        </div>

        <form action="{{ route('admin.login.store') }}" method="POST" class="bg-white rounded-2xl shadow-2xl p-8 space-y-5">
            @csrf

            <div>
                <h2 class="text-2xl font-bold text-gray-800">Welcome back</h2>
                <p class="text-gray-500 mt-1">Sign in to manage the menu and reservations</p>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="admin@example.com"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('email') border-red-300 @enderror">
                @error('email')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" id="password" required autocomplete="current-password"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('password') border-red-300 @enderror">
                @error('password')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                Remember me
            </label>

            <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white px-5 py-3 rounded-xl font-semibold hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-lg shadow-orange-500/20">
                <i data-lucide="log-in" class="w-5 h-5"></i>
                Sign in
            </button>

            <a href="{{ route('home') }}" class="block text-center text-sm text-gray-500 hover:text-orange-500">Back to the website</a>
        </form>
    </div>
</body>

</html>
