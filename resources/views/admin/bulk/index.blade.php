@extends('admin.layout')

@section('breadcrumb', 'Settings / Bulk Upload')

@section('content')

<div class="max-w-4xl mx-auto">
    
    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Bulk Product Upload</h1>
        <p class="text-gray-500 text-sm mt-1 font-medium">Add or update hundreds of products in seconds using an Excel spreadsheet.</p>
    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl text-green-700 text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- STEP 1: DOWNLOAD --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-[#66001F] mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </div>
            <h3 class="font-bold text-gray-900 text-lg uppercase tracking-wide">1. Download Template</h3>
            <p class="text-gray-400 text-sm mt-2 mb-8 leading-relaxed font-medium">Download the standard Excel template to ensure your product data is formatted correctly.</p>
            <a href="{{ route('portal.bulk_upload.export') }}" class="w-full py-4 bg-gray-50 text-gray-700 font-black text-sm rounded-2xl hover:bg-gray-100 transition-all border border-gray-200">
                📥 Download Template (.xlsx)
            </a>
        </div>

        {{-- STEP 2: UPLOAD --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </div>
            <h3 class="font-bold text-gray-900 text-lg uppercase tracking-wide">2. Upload File</h3>
            <p class="text-gray-400 text-sm mt-2 mb-8 leading-relaxed font-medium">Upload your completed Excel file to import all your products into the system.</p>
            
            <form action="{{ route('portal.bulk_upload.import') }}" method="POST" enctype="multipart/form-data" class="w-full" id="upload-form">
                @csrf
                <label class="cursor-pointer">
                    <input type="file" name="file" class="hidden" onchange="submitForm()" accept=".xlsx, .xls">
                    <div id="upload-btn" class="w-full py-4 bg-[#66001F] text-white font-black text-sm rounded-2xl hover:bg-blue-800 transition-all shadow-lg shadow-blue-100">
                        🚀 Choose & Upload File
                    </div>
                </label>
            </form>
        </div>

    </div>

    {{-- INSTRUCTIONS --}}
    <div class="mt-8 bg-[#66001F] rounded-3xl p-8 text-white">
        <div class="flex items-center gap-3 mb-4">
            <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <h4 class="font-black uppercase text-sm tracking-widest">Important Instructions</h4>
        </div>
        <ul class="space-y-3 text-sm text-blue-100 font-medium list-disc pl-5">
            <li>Ensure all required fields (Title, Price, Category) are filled out.</li>
            <li>Use the exact Category names as they appear in your portal.</li>
            <li>Images can be added as URLs or filenames if already uploaded.</li>
            <li>Do not modify the header row of the Excel template.</li>
            <li>Large files (500+ products) may take a few moments to process.</li>
        </ul>
    </div>

</div>

<script>
function submitForm() {
    const btn = document.getElementById('upload-btn');
    btn.innerHTML = '<svg class="w-5 h-5 animate-spin mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Processing...';
    btn.style.opacity = '0.7';
    document.getElementById('upload-form').submit();
}
</script>

@endsection
