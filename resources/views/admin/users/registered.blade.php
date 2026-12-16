@extends('admin.layout')

@section('breadcrumb', 'User Management')

@section('content')
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-lg font-black text-gray-900 uppercase">Registered Customers</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">ID</th>
                        <th class="px-8 py-4">Name</th>
                        <th class="px-8 py-4">Email</th>
                        <th class="px-8 py-4">Joined Date</th>
                        <th class="px-8 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-5 text-sm font-bold text-gray-900">#{{ $user->id }}</td>
                        <td class="px-8 py-5 text-sm font-semibold text-gray-600">{{ $user->name }}</td>
                        <td class="px-8 py-5 text-sm font-medium text-gray-400">{{ $user->email }}</td>
                        <td class="px-8 py-5 text-xs font-medium text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-8 py-5 text-right">
                            <button class="text-gray-400 hover:text-blue-600 transition-colors font-bold text-xs uppercase">View Profile</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-gray-400 font-medium">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-8 py-4 border-t border-gray-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
