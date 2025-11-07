<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Yuasafood</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gradient-to-br from-pink-100 to-white flex items-center justify-center p-4">

    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-sm sm:max-w-md md:max-w-lg transition-all duration-300">
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('images/yuasafood-logo.png') }}" alt="Yuasafood Logo" class="h-14 mb-2">
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Username</label>
                <input id="email" type="email" name="email" required autofocus
                    value="{{ old('email') }}"
                    class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent"
                    placeholder="Masukkan Username">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent"
                       placeholder="Masukkan Password">
            </div>

            <div class="flex items-center justify-between text-sm text-gray-600">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2">
                    Ingat Saya
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-red-400 hover:bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-red-300">
                Login
            </button>
        </form>
    </div>

</body>
</html>
