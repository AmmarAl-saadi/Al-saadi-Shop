@extends('admin.layout')

@section('breadcrumb', 'Admins & Vendors')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Admins & Vendors</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Manage administrative users and their assigned roles.</p>
        </div>
        <a href="{{ route('portal.admins.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#154992] text-white rounded-xl text-sm font-black uppercase tracking-widest hover:bg-[#103a75] transition-all shadow-sm shadow-blue-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Add New User
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <tr>
                    <th class="px-8 py-4">Full Name</th>
                    <th class="px-8 py-4">Username / Email</th>
                    <th class="px-8 py-4">Assigned Role</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($admins as $admin)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center text-[#154992] font-black text-xs border border-blue-100">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                            <span class="font-bold text-gray-900">{{ $admin->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="font-bold text-gray-700">{{ $admin->username }}</div>
                        <div class="text-[10px] text-gray-400 font-medium lowercase tracking-tighter">{{ $admin->email }}</div>
                    </td>
                    <td class="px-8 py-5">
                        @foreach($admin->roles as $role)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-[#154992] border border-blue-100">
                            {{ $role->name }}
                        </span>
                        @endforeach
                    </td>
                    <td class="px-8 py-5">
                        @if($admin->active)
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-green-50 text-green-600 border border-green-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                            Active
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-600 border border-red-100">
                            Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('portal.admins.edit', $admin->id) }}" class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </a>
                            <form action="{{ route('portal.admins.delete', $admin->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
