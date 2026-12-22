@extends('admin.layout')

@section('breadcrumb', 'Global Settings')

@section('content')
    
    <div class="mb-10">
        <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Site Settings</h2>
        <p class="text-gray-400 font-medium mt-2 text-sm">Update your store name, logo, contact information and branding.</p>
    </div>

    <form action="{{ route('portal.settings.update') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- GENERAL INFO -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight border-b border-gray-50 pb-4">General Information</h3>
                
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Store Name</label>
                    <input type="text" name="site_name" value="{{ $settings->site_name }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Primary Email</label>
                    <input type="email" name="email" value="{{ $settings->email }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ $settings->phone }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                </div>
            </div>

            <!-- BRANDING -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight border-b border-gray-50 pb-4">Branding</h3>
                
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Store Logo</label>
                    <div class="flex items-center gap-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="w-20 h-20 bg-white rounded-xl border border-gray-100 flex items-center justify-center overflow-hidden p-2">
                            <img src="/uploads/{{ $settings->header_logo }}" class="w-full h-full object-contain">
                        </div>
                        <div class="flex-grow">
                            <input type="file" name="header_logo" class="hidden" id="logoUpload">
                            <label for="logoUpload" class="inline-block px-4 py-2 bg-white border border-gray-200 rounded-lg text-xs font-bold text-gray-600 cursor-pointer hover:bg-gray-100 transition-all">CHANGE LOGO</label>
                            <p class="text-[10px] text-gray-400 mt-2">Recommended size: 250x60px. PNG or SVG.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-10 flex justify-end">
            <button type="submit" class="px-10 py-4 bg-[#66001F] text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-blue-700 transition-all shadow-xl shadow-blue-100">
                Save Global Settings
            </button>
        </div>

    </form>

@endsection
