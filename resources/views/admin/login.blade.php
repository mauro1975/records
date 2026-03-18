<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Blackstar Records</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="inline-block">
                <svg width="50" height="50" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="mx-auto">
                    <path d="M50 0 L61 35 L98 35 L68 57 L79 91 L50 70 L21 91 L32 57 L2 35 L39 35 Z"
                          fill="black" stroke="black" stroke-width="3" stroke-linejoin="round"/>
                </svg>
                <div class="mt-2 font-black tracking-tight text-2xl leading-none">BLACKSTAR</div>
                <div class="tracking-widest text-xs text-gray-500">RECORDS</div>
            </a>
            <h2 class="mt-4 text-lg font-semibold text-gray-700">Area Admin</h2>
        </div>

        <!-- Card -->
        <div class="bg-white shadow-md rounded-lg px-8 py-8">

            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 border-l-4 border-red-400">
                    <p class="text-sm text-red-800">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-black border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">Ricordami</label>
                </div>

                <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition">
                    Accedi
                </button>
            </form>
        </div>

        <p class="mt-4 text-center text-xs text-gray-400">
            <a href="{{ url('/') }}" class="hover:underline">← Torna al sito</a>
        </p>
    </div>

</body>
</html>
