@extends('layouts.app')
@section('title', 'Calibration Record #' . $calibration->id)

@section('content')

    @php $statusColors = ['pass'=>['from-green-600','to-green-700','green'],'fail'=>['from-red-600','to-red-700','red'],'conditional'=>['from-amber-500','to-amber-600','amber']]; $sc = $statusColors[$calibration->result] ?? $statusColors['conditional']; @endphp

    <div class="page-hero bg-gradient-to-br from-{{ $sc[2] }}-600 to-{{ $sc[2] }}-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4 flex-wrap">
            <a href="{{ route('calibrations.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('calibrations.index') }}" class="hover:text-white">Calibrations</a><span>/</span><span class="text-white font-medium">Record #{{ $calibration->id }}</span></nav>
                <h1 class="hero-title">Calibration Certificate</h1>
                <p class="hero-subtitle">{{ $calibration->analyser?->name }} &nbsp;·&nbsp; {{ $calibration->calibration_date->format('d M Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ strtoupper($calibration->result) }}</p>
                    <p class="text-xs opacity-70">Result</p>
                </div>
                @if($calibration->certificate_number)
                <div class="text-center border-l border-white/20 pl-3">
                    <p class="text-sm font-mono font-bold text-white">{{ $calibration->certificate_number }}</p>
                    <p class="text-xs opacity-70">Certificate No.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">

            {{-- Analyser Info --}}
            <div class="card">
                <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Analyser Information</h3></div>
                <div class="card-body grid grid-cols-2 sm:grid-cols-3 gap-5">
                    <div><p class="text-xs text-gray-400 mb-0.5">Analyser Name</p><p class="font-semibold text-gray-900">{{ $calibration->analyser?->name }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Type</p><span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-cyan-50 border border-cyan-200 text-cyan-700 text-xs font-bold">{{ $calibration->analyser?->type }}</span></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Serial Number</p><code class="text-xs bg-gray-100 px-2 py-0.5 rounded font-mono">{{ $calibration->analyser?->serial_number }}</code></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Center</p><p class="text-sm text-gray-700">{{ $calibration->analyser?->center?->name }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Manufacturer</p><p class="text-sm text-gray-700">{{ $calibration->analyser?->manufacturer ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Model</p><p class="text-sm text-gray-700">{{ $calibration->analyser?->model ?? '—' }}</p></div>
                </div>
            </div>

            {{-- Calibration Details --}}
            <div class="card">
                <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Calibration Details</h3></div>
                <div class="card-body grid grid-cols-2 sm:grid-cols-3 gap-5">
                    <div><p class="text-xs text-gray-400 mb-0.5">Calibration Date</p><p class="font-semibold text-gray-900">{{ $calibration->calibration_date->format('d M Y') }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Type</p><span class="badge-indigo">{{ \App\Models\CalibrationRecord::types()[$calibration->calibration_type] ?? $calibration->calibration_type }}</span></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Technician</p><p class="text-sm text-gray-700">{{ $calibration->technician_name ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Logged By</p><p class="text-sm text-gray-700">{{ $calibration->calibratedBy?->name ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Reference Gas</p><p class="text-sm text-gray-700">{{ $calibration->reference_gas ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Next Due Date</p><p class="text-sm font-semibold {{ $calibration->next_due_date && $calibration->next_due_date->isPast() ? 'text-red-600' : 'text-gray-700' }}">{{ $calibration->next_due_date?->format('d M Y') ?? '—' }}</p></div>
                </div>
            </div>

            {{-- Readings --}}
            <div class="card">
                <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Measurement Readings</h3></div>
                <div class="card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
                        @foreach([['Reading Before', $calibration->reading_before, 'gray'], ['Reading After', $calibration->reading_after, 'blue'], ['Expected Value', $calibration->expected_value, 'purple'], ['Tolerance', $calibration->tolerance_limit ? $calibration->tolerance_limit.'%' : null, 'gray']] as [$label, $val, $color])
                        <div class="p-4 rounded-xl bg-{{ $color }}-50 border border-{{ $color }}-100 text-center">
                            <p class="text-xs text-{{ $color }}-600 font-medium mb-1">{{ $label }}</p>
                            <p class="text-xl font-bold text-{{ $color }}-800">{{ $val !== null ? (is_string($val) ? $val : number_format($val, 4)) : '—' }}</p>
                        </div>
                        @endforeach
                    </div>

                    @if($calibration->drift_percentage !== null)
                    <div class="p-4 rounded-xl border-2 flex items-center gap-4 {{ $calibration->result === 'fail' ? 'bg-red-50 border-red-200' : ($calibration->result === 'conditional' ? 'bg-amber-50 border-amber-200' : 'bg-green-50 border-green-200') }}">
                        <div class="w-12 h-12 rounded-xl {{ $calibration->result === 'fail' ? 'bg-red-100' : ($calibration->result === 'conditional' ? 'bg-amber-100' : 'bg-green-100') }} flex items-center justify-center flex-shrink-0">
                            <p class="text-lg font-bold {{ $calibration->result === 'fail' ? 'text-red-600' : ($calibration->result === 'conditional' ? 'text-amber-600' : 'text-green-600') }}">{{ number_format($calibration->drift_percentage, 2) }}%</p>
                        </div>
                        <div>
                            <p class="font-bold text-sm {{ $calibration->result === 'fail' ? 'text-red-700' : ($calibration->result === 'conditional' ? 'text-amber-700' : 'text-green-700') }}">Drift Percentage</p>
                            <p class="text-xs text-gray-500 mt-0.5">Calculated from actual vs expected reading</p>
                        </div>
                        <div class="ml-auto">
                            <span class="{{ $calibration->result_badge_class }} text-sm px-4 py-2">{{ ucfirst($calibration->result) }}</span>
                        </div>
                    </div>
                    @endif

                    @if($calibration->remarks)
                    <div class="mt-4 p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <p class="text-xs font-bold text-gray-600 mb-1.5">Remarks / Observations</p>
                        <p class="text-sm text-gray-700">{{ $calibration->remarks }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Overall Result</div>
                <div class="text-center py-4">
                    <div class="w-20 h-20 rounded-full mx-auto flex items-center justify-center {{ $calibration->result === 'pass' ? 'bg-green-100' : ($calibration->result === 'fail' ? 'bg-red-100' : 'bg-amber-100') }} mb-3">
                        @if($calibration->result === 'pass')
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif($calibration->result === 'fail')
                            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @else
                            <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @endif
                    </div>
                    <p class="text-2xl font-bold {{ $calibration->result === 'pass' ? 'text-green-700' : ($calibration->result === 'fail' ? 'text-red-700' : 'text-amber-700') }}">{{ strtoupper($calibration->result) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $calibration->calibration_date->format('d M Y') }}</p>
                </div>
            </div>
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Quick Actions</div>
                <div class="space-y-2">
                    <a href="{{ route('calibrations.create', ['analyser_id' => $calibration->analyser_id]) }}" class="flex items-center gap-2 text-sm text-violet-600 hover:text-violet-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Log Next Calibration
                    </a>
                    <a href="{{ route('analysers.edit', $calibration->analyser_id) }}" class="flex items-center gap-2 text-sm text-cyan-600 hover:text-cyan-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Analyser
                    </a>
                    <a href="{{ route('calibrations.report') . '?analyser_id=' . $calibration->analyser_id }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        View Analyser Report
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
