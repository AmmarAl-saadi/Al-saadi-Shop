@extends('admin.layout')

@section('breadcrumb', 'Edit Role')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('portal.roles_permissions') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#154992] transition-colors mb-4 uppercase tracking-widest">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Back to Roles
        </a>
        <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Edit Role: {{ $role->name }}</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Modify role name and adjust permissions.</p>
    </div>

    <form action="{{ route('portal.roles.update', $role->id) }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 mb-8">
            <div class="mb-8">
                <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Role Name</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" placeholder="e.g. Customer Service" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" required {{ $role->name === 'superadmin' ? 'readonly' : '' }}>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-6 border-b border-gray-50 pb-2">Permissions</label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($permissions as $group => $groupPerms)
                    <div class="space-y-3">
                        <h4 class="text-[11px] font-black uppercase tracking-tighter text-[#154992] bg-blue-50/50 px-3 py-1 rounded-md inline-block">{{ $group }}</h4>
                        <div class="space-y-2">
                            @foreach($groupPerms as $permission)
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                        {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}
                                        class="w-5 h-5 rounded-lg border-gray-200 text-[#154992] focus:ring-blue-500/20 transition-all">
                                </div>
                                <span class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors capitalize">{{ str_replace($group . '.', '', $permission->name) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="submit" class="px-8 py-3 bg-[#154992] text-white rounded-xl text-sm font-black uppercase tracking-widest hover:bg-[#103a75] transition-all shadow-lg shadow-blue-200">
                Update Role
            </button>
        </div>
    </form>
</div>
@endsection
