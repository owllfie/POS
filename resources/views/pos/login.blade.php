<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System — Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-brand-50 text-brand-900 transition-colors duration-300 dark:bg-brand-900 dark:text-brand-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full p-8 rounded-3xl border border-brand-200/50 dark:border-brand-850/50 bg-white/60 dark:bg-brand-950/60 backdrop-blur-md shadow-lg space-y-6">
        
        <div class="text-center space-y-2">
            <span class="text-4xl">🍽️</span>
            <h2 class="font-outfit font-black text-2xl tracking-tight">Terminal Sign In</h2>
            <p class="text-xs text-brand-500">Sign in to access your role-based terminal dashboard.</p>
        </div>

        @if(session('error'))
            <div class="p-3 text-xs bg-red-100/50 dark:bg-red-950/20 text-red-600 dark:text-red-400 border border-red-200/40 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-1">
                <label for="login" class="text-xs font-bold uppercase tracking-wider text-brand-500">Username or Email</label>
                <input type="text" name="login" id="login" required placeholder="e.g. kasir"
                    class="w-full px-4 py-2.5 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-accent-400/50 focus:border-accent-500">
            </div>

            <div class="space-y-1">
                <label for="password" class="text-xs font-bold uppercase tracking-wider text-brand-500">Password</label>
                <input type="password" name="password" id="password" required placeholder="••••••••"
                    class="w-full px-4 py-2.5 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-accent-400/50 focus:border-accent-500">
            </div>

            <button type="submit" class="w-full py-2.5 bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm rounded-xl transition shadow-lg shadow-accent-500/10">
                Authenticate Securely
            </button>
        </form>

        <!-- Credentials Helper Cards -->
        <div class="p-4 bg-brand-100/30 dark:bg-brand-900/30 rounded-2xl border border-brand-200/50 dark:border-brand-800/50 space-y-2">
            <h4 class="text-[10px] font-bold uppercase text-brand-400">Demo User Credentials (Password: password)</h4>
            <div class="grid grid-cols-2 gap-2 text-[10px] text-brand-600 dark:text-brand-350">
                <div>• <span class="font-bold">superadmin</span> (Superadmin)</div>
                <div>• <span class="font-bold">admin</span> (Admin)</div>
                <div>• <span class="font-bold">manager</span> (Manager)</div>
                <div>• <span class="font-bold">kasir</span> (Cashier)</div>
                <div>• <span class="font-bold">chef</span> (Chef)</div>
            </div>
        </div>

    </div>

</body>
</html>
