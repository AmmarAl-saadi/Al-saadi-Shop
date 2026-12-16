@extends('admin.layout')

@section('breadcrumb', 'Shipping Rules')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Shipping Rules</h2>
            <p class="text-sm text-gray-400 mt-1">Manage shipping rules and delivery pricing.</p>
        </div>
        <a href="{{ route('portal.shipping_rules.create') }}" class="px-5 py-2.5 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all">
            Add Shipping Rule
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50">
                <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Single Price</th>
                    <th class="px-6 py-4">Places</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rules as $rule)
                    <tr class="text-sm text-gray-700">
                        <td class="px-6 py-4 font-semibold">{{ $rule->title }}</td>
                        <td class="px-6 py-4">{{ $rule->single_price ? 'Yes' : 'No' }}</td>
                        <td class="px-6 py-4">{{ $rule->shipping_places_count }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('portal.shipping_rules.edit', $rule->id) }}" class="text-blue-600 font-semibold text-xs uppercase">Edit</a>
                                <form action="{{ route('portal.shipping_rules.delete', $rule->id) }}" method="POST" onsubmit="return confirm('Delete this shipping rule?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 font-semibold text-xs uppercase">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400">No shipping rules yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $rules->links() }}
    </div>
@endsection
