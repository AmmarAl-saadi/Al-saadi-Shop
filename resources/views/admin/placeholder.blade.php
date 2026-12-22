@extends('admin.layout')

@section('breadcrumb', 'Coming Soon')

@section('content')
    <div class="bg-white p-12 rounded-3xl border border-gray-100 shadow-sm text-center">
        <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        </div>
        <h2 class="text-3xl font-black text-gray-900 mb-4">Section Under Development</h2>
        <p class="text-gray-500 max-w-md mx-auto leading-relaxed">
            We are working hard to bring this section to the new DC Tech Admin Portal. 
            Stay tuned for a more powerful and intuitive management experience.
        </p>
        <div class="mt-10">
            <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#66001F] text-white font-bold rounded-xl hover:bg-opacity-90 transition-all shadow-lg shadow-blue-900/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                BACK TO DASHBOARD
            </a>
        </div>
    </div>
@endsection
