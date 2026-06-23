@extends('layouts.app')
@section('title', 'PUC Certificate — ' . ($pollutionTest->certificate_number ?? 'FAILED'))

@section('content')

    @php $passed = $pollutionTest->result === 'pass'; @endphp

    <div class="page-hero bg-gradient-to-br {{ $passed ? 'from-green-600 to-green-800' : 'from-red-600 to-red-800' }} mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4 flex-wrap">
            <a href="{{ route('pollution-tests.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('pollution-tests.index') }}" class="hover:text-white">Test Log</a><span>/</span><span class="text-white font-medium">{{ $passed ? 'Certificate' : 'Failure Record' }}</span></nav>
                <h1 class="hero-title">{{ $passed ? 'PUC Certificate' : 'Emission Test — FAILED' }}</h1>
                <p class="hero-subtitle">
                    {{ $pollutionTest->vehicle?->registration_number }} &nbsp;·&nbsp; {{ $pollutionTest->test_date->format('d M Y') }}
                    @if($passed) &nbsp;·&nbsp; Valid until {{ $pollutionTest->valid_until?->format('d M Y') }} @endif
                </p>
            </div>
            <div class="flex gap-2">
                <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white/20 text-white border border-white/30 font-medium text-sm px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print
                </button>
            </div>
        </div>
    </div>

    {{-- Certificate Card (printable) --}}
    <div class="max-w-4xl mx-auto">

        {{-- Certificate border --}}
        <div class="card mb-5 {{ $passed ? 'border-2 border-green-300' : 'border-2 border-red-300' }}">
            {{-- Certificate Header --}}
            <div class="p-6 border-b {{ $passed ? 'border-green-100 bg-green-50' : 'border-red-100 bg-red-50' }} flex items-center justify-between flex-wrap gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-12 h-12 rounded-xl {{ $passed ? 'bg-green-100' : 'bg-red-100' }} flex items-center justify-center">
                            @if($passed)
                                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            @else
                                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-semibold {{ $passed ? 'text-green-600' : 'text-red-600' }} uppercase tracking-wider">
                                Pollution Under Control — {{ strtoupper($pollutionTest->result) }}
                            </p>
                            <p class="text-xl font-bold text-gray-900">{{ $pollutionTest->center?->name ?? 'PCC' }}</p>
                        </div>
                    </div>
                </div>
                @if($passed && $pollutionTest->certificate_number)
                <div class="text-right">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Certificate No.</p>
                    <p class="text-2xl font-bold font-mono {{ $passed ? 'text-green-700' : 'text-red-700' }}">{{ $pollutionTest->certificate_number }}</p>
                    @if($pollutionTest->valid_until)
                    <p class="text-xs {{ $pollutionTest->is_expired ? 'text-red-500 font-semibold' : 'text-gray-500' }}">
                        Valid until: {{ $pollutionTest->valid_until->format('d M Y') }}
                        @if($pollutionTest->is_expired) (EXPIRED) @endif
                    </p>
                    @endif
                </div>
                @endif
            </div>

            {{-- Vehicle & Test Info --}}
            <div class="card-body">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 mb-6 pb-6 border-b border-gray-100">
                    <div><p class="text-xs text-gray-400 mb-0.5">Registration No.</p><p class="font-bold font-mono text-gray-900 text-lg">{{ $pollutionTest->vehicle?->registration_number }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Vehicle Type</p><p class="font-medium text-gray-800">{{ \App\Models\Vehicle::vehicleTypes()[$pollutionTest->vehicle?->vehicle_type] ?? $pollutionTest->vehicle?->vehicle_type }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Fuel Type</p><span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold uppercase">{{ $pollutionTest->vehicle?->fuel_type }}</span></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Make & Model</p><p class="text-sm text-gray-700">{{ $pollutionTest->vehicle?->make }} {{ $pollutionTest->vehicle?->model }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Year</p><p class="text-sm text-gray-700">{{ $pollutionTest->vehicle?->year_of_manufacture ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Emission Standard</p><p class="text-sm font-semibold text-gray-700">{{ $pollutionTest->vehicle?->emission_standard ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Owner</p><p class="text-sm text-gray-700">{{ $pollutionTest->vehicle?->owner_name ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Test Date</p><p class="text-sm font-semibold text-gray-800">{{ $pollutionTest->test_date->format('d M Y') }}</p></div>
                </div>

                {{-- Emission Readings --}}
                <h4 class="text-sm font-bold text-gray-700 mb-4">Emission Test Readings</h4>

                @if($pollutionTest->vehicle?->fuel_type === 'diesel')
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div class="p-4 rounded-xl text-center {{ $pollutionTest->smoke_limit && $pollutionTest->smoke_opacity > $pollutionTest->smoke_limit ? 'bg-red-50 border-2 border-red-200' : 'bg-gray-50 border border-gray-100' }}">
                            <p class="text-xs {{ $pollutionTest->smoke_limit && $pollutionTest->smoke_opacity > $pollutionTest->smoke_limit ? 'text-red-500' : 'text-gray-400' }} font-medium mb-1">Smoke Opacity</p>
                            <p class="text-2xl font-bold {{ $pollutionTest->smoke_limit && $pollutionTest->smoke_opacity > $pollutionTest->smoke_limit ? 'text-red-600' : 'text-gray-800' }}">{{ $pollutionTest->smoke_opacity ?? '—' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $pollutionTest->smoke_unit ?? 'HSU' }} (Limit: {{ $pollutionTest->smoke_limit ?? '—' }})</p>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        @foreach([
                            ['CO (Idle)', $pollutionTest->co_percentage, '%', $pollutionTest->co_limit],
                            ['HC', $pollutionTest->hc_ppm, 'ppm', $pollutionTest->hc_limit],
                            ['CO₂', $pollutionTest->co2_percentage, '%', null],
                            ['O₂', $pollutionTest->o2_percentage, '%', null],
                        ] as [$label, $val, $unit, $limit])
                        <div class="p-4 rounded-xl text-center {{ $limit && $val > $limit ? 'bg-red-50 border-2 border-red-200' : 'bg-gray-50 border border-gray-100' }}">
                            <p class="text-xs {{ $limit && $val > $limit ? 'text-red-500' : 'text-gray-400' }} font-medium mb-1">{{ $label }}</p>
                            <p class="text-2xl font-bold {{ $limit && $val > $limit ? 'text-red-600' : 'text-gray-800' }}">{{ $val !== null ? number_format($val, 3) : '—' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $unit }}{{ $limit ? ' (Limit: '.$limit.')' : '' }}</p>
                        </div>
                        @endforeach
                    </div>
                    @if($pollutionTest->lambda)
                    <div class="flex gap-4 text-sm text-gray-600 bg-gray-50 rounded-xl p-3 border border-gray-100">
                        <span><strong>λ (Lambda):</strong> {{ number_format($pollutionTest->lambda, 4) }}</span>
                        @if($pollutionTest->co_high_idle !== null)<span><strong>CO High Idle:</strong> {{ $pollutionTest->co_high_idle }}%</span>@endif
                        @if($pollutionTest->hc_high_idle !== null)<span><strong>HC High Idle:</strong> {{ $pollutionTest->hc_high_idle }} ppm</span>@endif
                    </div>
                    @endif
                @endif

                @if($pollutionTest->failure_reason)
                <div class="mt-4 p-4 rounded-xl bg-red-50 border border-red-200">
                    <p class="text-xs font-bold text-red-700 mb-1">Reason for Failure</p>
                    <p class="text-sm text-red-600">{{ $pollutionTest->failure_reason }}</p>
                </div>
                @endif

                {{-- Payment info --}}
                @if($pollutionTest->payment_type)
                <div class="mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">{{ ['cash'=>'💵','card'=>'💳','upi'=>'📱','online'=>'🌐','free'=>'🎁'][$pollutionTest->payment_type] ?? '💰' }}</span>
                        <div>
                            <p class="text-xs font-bold text-emerald-800">Payment Received</p>
                            <p class="text-xs text-emerald-600 uppercase">{{ \App\Models\PollutionTest::paymentTypes()[$pollutionTest->payment_type] ?? $pollutionTest->payment_type }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-emerald-700">
                            {{ $pollutionTest->payment_type === 'free' ? 'Free / Exempt' : '₹'.number_format($pollutionTest->payment_amount ?? 0, 2) }}
                        </p>
                    </div>
                </div>
                @endif

                {{-- Footer --}}
                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400 flex-wrap gap-2">
                    <div>
                        <span>Tested by: <strong class="text-gray-600">{{ $pollutionTest->testedBy?->name ?? '—' }}</strong></span>
                        @if($pollutionTest->analyser) &nbsp;·&nbsp; <span>Analyser: <strong class="text-gray-600">{{ $pollutionTest->analyser->name }}</strong></span>@endif
                        @if($pollutionTest->odometer_reading) &nbsp;·&nbsp; <span>Odometer: <strong class="text-gray-600">{{ number_format($pollutionTest->odometer_reading) }} km</strong></span>@endif
                    </div>
                    <span>Record ID: #{{ $pollutionTest->id }}</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-3 no-print">
            <a href="{{ route('pollution-tests.create', ['reg' => $pollutionTest->vehicle?->registration_number]) }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Re-test Vehicle
            </a>
            <a href="{{ route('vehicles.show', $pollutionTest->vehicle_id) }}" class="btn-secondary">View Vehicle History</a>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            .page-hero { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: white; }
        }
    </style>

@endsection
