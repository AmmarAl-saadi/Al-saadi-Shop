@extends('admin.layout')

@section('breadcrumb', 'Quotations / Email Settings')

@section('content')

<div class="mb-6">
    <a href="{{ route('portal.quotations') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#154992] transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Quotations
    </a>
</div>

<div class="mb-8">
    <h2 class="text-3xl font-black text-gray-900 leading-none">Email Configuration</h2>
    <p class="text-gray-400 font-medium mt-2">Configure and test your Gmail SMTP settings for sending quotation replies.</p>
</div>

{{-- SESSION MESSAGES --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm font-semibold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm font-semibold">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
            <div>
                <div>{{ session('error') }}</div>
                <div class="text-xs text-red-500 mt-2 font-normal">
                    Common fixes: Check your App Password, ensure 2FA is enabled on Gmail, verify the host and port settings.
                </div>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- CURRENT CONFIG --}}
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-[#154992]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </div>
            <div>
                <h3 class="font-black text-gray-900">Current Email Config</h3>
                <p class="text-xs text-gray-400">Read from your .env file</p>
            </div>
        </div>

        <div class="space-y-3">
            @php
            $rows = [
                ['label' => 'Mail Driver', 'value' => $config['mailer'], 'icon' => '⚙️'],
                ['label' => 'SMTP Host', 'value' => $config['host'], 'icon' => '🖥'],
                ['label' => 'SMTP Port', 'value' => $config['port'], 'icon' => '🔌'],
                ['label' => 'Username / Email', 'value' => $config['username'], 'icon' => '👤'],
                ['label' => 'Encryption', 'value' => $config['encryption'] ?? 'none', 'icon' => '🔒'],
                ['label' => 'From Address', 'value' => $config['from_address'], 'icon' => '📧'],
                ['label' => 'From Name', 'value' => $config['from_name'], 'icon' => '🏢'],
            ];
            @endphp
            @foreach($rows as $row)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $row['icon'] }} {{ $row['label'] }}</div>
                <div class="font-semibold text-sm text-gray-900 bg-gray-50 px-3 py-1 rounded-lg">{{ $row['value'] ?: 'Not set' }}</div>
            </div>
            @endforeach
        </div>

        {{-- STATUS INDICATOR --}}
        @php
        $isGmail = str_contains($config['host'] ?? '', 'gmail');
        $isCurrentDomain = str_contains($config['host'] ?? '', 'al-saadi-shop');
        @endphp
        <div class="mt-5 p-4 rounded-xl {{ $isGmail ? 'bg-red-50 border border-red-200' : ($isCurrentDomain ? 'bg-blue-50 border border-blue-200' : 'bg-gray-50 border border-gray-200') }}">
            @if($isGmail)
                <div class="text-xs font-bold text-red-600 mb-1">✅ Using Gmail SMTP</div>
                <div class="text-xs text-red-500">Emails will be sent directly from your Gmail account.</div>
            @elseif($isCurrentDomain)
                <div class="text-xs font-bold text-[#154992] mb-1">✅ Using Ammar Al-Saadi Domain Email</div>
                <div class="text-xs text-blue-600">Currently using: {{ $config['host'] }}</div>
            @else
                <div class="text-xs font-bold text-gray-600 mb-1">📬 Custom SMTP</div>
                <div class="text-xs text-gray-500">Host: {{ $config['host'] ?: 'Not configured' }}</div>
            @endif
        </div>
    </div>

    {{-- RIGHT COLUMN --}}
    <div class="space-y-6">

        {{-- TEST EMAIL --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <div>
                    <h3 class="font-black text-gray-900">Send Test Email</h3>
                    <p class="text-xs text-gray-400">Verify your current email config works</p>
                </div>
            </div>
            <form action="{{ route('portal.quotations.test_email') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="test_email" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Send Test To</label>
                    <input
                        type="email"
                        id="test_email"
                        name="test_email"
                        placeholder="your-gmail@gmail.com"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#154992] transition-all"
                        required>
                </div>
                <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white text-sm font-bold rounded-xl hover:bg-green-700 transition-all">
                    🚀 Send Test Email
                </button>
            </form>
        </div>

        {{-- HOW TO SWITCH TO GMAIL --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center text-xl">📖</div>
                <div>
                    <h3 class="font-black text-gray-900">How to Use Gmail SMTP</h3>
                    <p class="text-xs text-gray-400">Step-by-step setup guide</p>
                </div>
            </div>

            <div class="space-y-4 text-sm">
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-[#154992] rounded-full flex items-center justify-center text-white font-black text-xs shrink-0 mt-0.5">1</div>
                    <div>
                        <div class="font-bold text-gray-900">Enable 2-Step Verification</div>
                        <div class="text-gray-500 text-xs mt-0.5">Go to <a href="https://myaccount.google.com/security" target="_blank" class="text-[#154992] underline">myaccount.google.com/security</a> → Enable 2-Step Verification</div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-[#154992] rounded-full flex items-center justify-center text-white font-black text-xs shrink-0 mt-0.5">2</div>
                    <div>
                        <div class="font-bold text-gray-900">Generate an App Password</div>
                        <div class="text-gray-500 text-xs mt-0.5">Go to <a href="https://myaccount.google.com/apppasswords" target="_blank" class="text-[#154992] underline">myaccount.google.com/apppasswords</a> → Select "Mail" → Generate → Copy the 16-character password</div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-[#154992] rounded-full flex items-center justify-center text-white font-black text-xs shrink-0 mt-0.5">3</div>
                    <div>
                        <div class="font-bold text-gray-900">Update your .env file</div>
                        <div class="mt-1 bg-gray-900 rounded-lg p-3 text-xs font-mono text-green-400 overflow-x-auto">
                            MAIL_MAILER=smtp<br>
                            MAIL_HOST=smtp.gmail.com<br>
                            MAIL_PORT=587<br>
                            MAIL_USERNAME=your@gmail.com<br>
                            MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx<br>
                            MAIL_ENCRYPTION=tls<br>
                            MAIL_FROM_ADDRESS=your@gmail.com<br>
                            MAIL_FROM_NAME="Ammar Al-Saadi Store"
                        </div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-[#154992] rounded-full flex items-center justify-center text-white font-black text-xs shrink-0 mt-0.5">4</div>
                    <div>
                        <div class="font-bold text-gray-900">Clear config cache & test</div>
                        <div class="text-gray-500 text-xs mt-0.5">Run <code class="bg-gray-100 px-1 rounded">php artisan config:clear</code> then use the test form above.</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
