@extends('admin.layout')

@section('breadcrumb', 'Attribute Management')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- ADD ATTRIBUTE FORM -->
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm sticky top-24">
                <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight">New Attribute</h3>
                <form action="{{ route('portal.attributes.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Attribute Title</label>
                        <input type="text" name="title" required placeholder="e.g. Color, Size, RAM" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                        Create Attribute
                    </button>
                </form>
            </div>
        </div>

        <!-- ATTRIBUTES LIST -->
        <div class="lg:col-span-2 space-y-6">
            @forelse($attributes as $attr)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-8 py-4 bg-gray-50/50 border-b border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-black text-gray-900 uppercase">{{ $attr->title }}</span>
                        <span class="text-[10px] font-bold text-gray-400">#{{ $attr->id }}</span>
                    </div>
                    <form action="{{ route('portal.attributes.delete', $attr->id) }}" method="POST" onsubmit="return confirm('Delete this attribute and all its values?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </button>
                    </form>
                </div>
                <div class="p-8">
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($attr->values as $val)
                        <div class="group flex items-center gap-2 px-3 py-1.5 bg-blue-50 border border-blue-100 rounded-lg text-blue-600 text-xs font-bold">
                            {{ $val->title }}
                            <form action="{{ route('portal.attributes.values.delete', $val->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-blue-300 hover:text-red-500 transition-colors">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                    
                    <form action="{{ route('portal.attributes.values.store') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="attribute_id" value="{{ $attr->id }}">
                        <input type="text" name="title" required placeholder="Add new value..." class="flex-grow px-4 py-2 bg-gray-50 border border-gray-100 rounded-lg focus:ring-2 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition-all text-xs font-semibold">
                        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest rounded-lg hover:bg-black transition-all">Add</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white p-12 rounded-3xl border border-gray-100 shadow-sm text-center">
                <p class="text-gray-400 font-medium uppercase text-xs tracking-widest">No attributes found. Create your first one!</p>
            </div>
            @endforelse

            @if($attributes->hasPages())
            <div class="pt-4">
                {{ $attributes->links() }}
            </div>
            @endif
        </div>

    </div>
@endsection
