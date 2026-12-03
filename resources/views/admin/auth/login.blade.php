
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Batik Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        {{-- Login Card --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8">

            {{-- Header --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">
                    Admin Portal
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Silakan masuk menggunakan akun administrator.
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-5 p-3 rounded-lg bg-green-50
                            text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-5 p-3 rounded-lg bg-red-50
                            text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST"
                  action="{{ route('admin.login.submit') }}"
                  class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Email Administrator
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@example.com"
                        class="w-full px-4 py-3 rounded-lg border
                               border-gray-300 text-sm outline-none
                               focus:border-blue-500 focus:ring-2
                               focus:ring-blue-100"
                    >
                </div>

                {{-- Password --}}
                <div>
                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Kata Sandi
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full px-4 py-3 rounded-lg border
                               border-gray-300 text-sm outline-none
                               focus:border-blue-500 focus:ring-2
                               focus:ring-blue-100"
                    >
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="w-4 h-4 rounded border-gray-300
                               text-blue-600 focus:ring-blue-500"
                    >

                    <label for="remember"
                           class="ml-2 text-sm text-gray-600">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white font-semibold text-sm
                           py-3 rounded-lg transition shadow-sm">
                    Masuk sebagai Admin
                </button>

            </form>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            &copy; {{ date('Y') }} Batik Store. All rights reserved.
        </p>

    </div>

</body>
</html>
