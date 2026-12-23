<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soket Plus Backoffice Access</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 bg-slate-950">

    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl space-y-6 text-white">
        
        <div class="text-center space-y-2">
            <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-12 w-auto mx-auto bg-white p-2 rounded-2xl">
            <h1 class="text-xl font-black tracking-tight text-white mt-4">Backoffice Administration</h1>
            <p class="text-xs text-slate-400">Restricted staff authentication gateway.</p>
        </div>

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1">Admin Email Address</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email', 'admin@soketplus.com') }}" 
                    required 
                    class="w-full text-xs p-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-electric-500"
                >
                @error('email')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1">Security Password</label>
                <input 
                    type="password" 
                    name="password" 
                    value="admin12345" 
                    required 
                    class="w-full text-xs p-3.5 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-electric-500"
                >
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-electric-600 rounded border-slate-700 bg-slate-800">
                    <span>Keep session active</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-electric-600/30">
                    Authenticate to Control Panel
                </button>
            </div>
        </form>

        <div class="text-center text-[11px] text-slate-500">
            Demo Credentials: <span class="font-mono text-slate-300">admin@soketplus.com</span> / <span class="font-mono text-slate-300">admin12345</span>
        </div>

    </div>

</body>
</html>
