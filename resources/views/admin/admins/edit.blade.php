@extends('admin.layout')

@section('breadcrumb', 'Edit Admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('portal.admins_vendors') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#66001F] transition-colors mb-4 uppercase tracking-widest">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Back to Users
        </a>
        <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Edit Admin: {{ $admin->name }}</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Update account details and role assignment.</p>
    </div>

    <form action="{{ route('portal.admins.update', $admin->id) }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" placeholder="e.g. John Doe" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username', $admin->username) }}" placeholder="e.g. johndoe_cs" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="john@example.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Password (Leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="Min. 6 characters" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Assigned Role</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($roles as $role)
                    <label class="relative group cursor-pointer">
                        <input type="radio" name="role" value="{{ $role->name }}" {{ $adminRole === $role->name ? 'checked' : '' }} class="peer hidden" required>
                        <div class="px-4 py-3 border border-gray-100 rounded-xl bg-gray-50 text-center transition-all peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white hover:border-blue-200">
                            <span class="text-xs font-black uppercase tracking-widest">{{ $role->name }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="submit" class="px-8 py-3 bg-[#66001F] text-white rounded-xl text-sm font-black uppercase tracking-widest hover:bg-[#103a75] transition-all shadow-lg shadow-blue-200">
                Update Account
            </button>
        </div>
    </form>
</div>
@endsection
