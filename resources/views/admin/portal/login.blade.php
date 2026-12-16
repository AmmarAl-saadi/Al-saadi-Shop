<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8 pb-6 border-b border-gray-50 text-center">
                <div class="w-12 h-12 bg-[#154992] rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-100">
                    <span class="text-white font-black text-lg italic">DC</span>
                </div>
                <h1 class="text-xl font-black tracking-tight text-gray-900 uppercase">Admin Portal</h1>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Access Management</p>
            </div>

            <div class="p-8">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('portal.login.post') }}" method="POST">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Email Address</label>
                            <input type="email" name="email" required value="{{ old('email') }}" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#154992] focus:border-transparent outline-none transition-all text-sm font-medium"
                                placeholder="name@company.com">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Password</label>
                            <input type="password" name="password" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#154992] focus:border-transparent outline-none transition-all text-sm font-medium"
                                placeholder="••••••••">
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-4 bg-[#154992] hover:bg-[#0E356E] text-white rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-blue-100 transition-all active:scale-[0.98]">
                                Sign In to Portal
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-100 text-center">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">&copy; {{ date('Y') }} Digital Creativity Tech</p>
            </div>
        </div>
    </div>

</body>
</html>
