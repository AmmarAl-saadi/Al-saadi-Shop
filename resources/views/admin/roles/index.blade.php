@extends('admin.layout')

@section('breadcrumb', 'Roles & Permissions')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Roles & Permissions</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Manage user access levels and feature permissions.</p>
        </div>
        <a href="{{ route('portal.roles.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#154992] text-white rounded-xl text-sm font-black uppercase tracking-widest hover:bg-[#103a75] transition-all shadow-sm shadow-blue-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Create Role
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <tr>
                    <th class="px-8 py-4">Role Name</th>
                    <th class="px-8 py-4">Permissions Count</th>
                    <th class="px-8 py-4">Created At</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($roles as $role)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-[#154992]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-1.116-2.03c-1.215-2.258-1.889-4.813-1.889-7.541 0-3.327 1.23-6.368 3.267-8.679m2.808 1.103c2.037 2.311 3.267 5.352 3.267 8.679 0 2.728-.674 5.283-1.889 7.541m-1.116 2.03C13.009 17.799 12 14.517 12 11zm3.333-1c0 1.841-1.492 3.333-3.333 3.333m0-6.666c1.841 0 3.333 1.492 3.333 3.333m-6.666 0c0 1.841 1.492 3.333 3.333 3.333m0-6.666c-1.841 0-3.333 1.492-3.333 3.333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </div>
                            <span class="font-bold text-gray-900 capitalize">{{ $role->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $role->permissions_count }} Permissions
                        </span>
                    </td>
                    <td class="px-8 py-5 text-gray-500 font-medium">
                        {{ $role->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('portal.roles.edit', $role->id) }}" class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </a>
                            @if($role->name !== 'superadmin')
                            <form action="{{ route('portal.roles.delete', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
