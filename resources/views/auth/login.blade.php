<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT Torabika</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow p-6 space-y-5">
        <h1 class="text-2xl font-bold text-[#b91c1c] text-center">Login Admin</h1>

        @if (session('error'))
            <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-[#b91c1c] hover:bg-[#991b1b] text-white font-semibold py-2.5 rounded-lg">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>