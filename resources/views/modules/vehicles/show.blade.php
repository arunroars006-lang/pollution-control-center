@extends('layouts.app')
@section('title', 'Vehicle — ' . $vehicle->registration_number)

@section('content')

    @php
        $pucStatus = $vehicle->puc_status;
        $heroColor = match($pucStatus) {
            'valid'         => 'from-green-600 to-green-800',
            'expiring-soon' => 'from-amber-500 to-amber-700',
            'expired','failed' => 'from-red-600 to-red-800',
            default         => 'from-gray-600 to-gray-800',
        };
    @endphp

    <div class="page-hero bg-gradient-to-br {{ $heroColor }} mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4 flex-wrap">
            <a href="{{ route('vehicles.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('vehicles.index') }}" class="hover:text-white">Vehicles</a><span>/</span><span class="text-white font-medium">History</span></nav>
                <h1 class="hero-title font-mono text-3xl tracking-widest">{{ $vehicle->registration_number }}</h1>
                <p class="hero-subtitle">{{ $vehicle->make }} {{ $vehicle->model }} · {{ $vehicle->fuel_type ? strtoupper($vehicle->fuel_type) : '' }} · {{ \App\Models\Vehicle::vehicleTypes()[$vehicle->vehicle_type] ?? $vehicle->vehicle_type }}</p>
            </div>
            <a href="{{ route('pollution-tests.create', ['reg' => $vehicle->registration_number]) }}"
               class="inline-flex items-center gap-2 bg-white text-gray-800 font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all shadow-md self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Test
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="card">
                <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Vehicle Details</h3></div>
                <div class="card-body grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div><p class="text-xs text-gray-400 mb-0.5">Registration No.</p><p class="font-bold font-mono text-gray-900">{{ $vehicle->registration_number }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Vehicle Type</p><p class="font-medium text-gray-800">{{ \App\Models\Vehicle::vehicleTypes()[$vehicle->vehicle_type] ?? $vehicle->vehicle_type }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Fuel Type</p><span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold uppercase">{{ $vehicle->fuel_type }}</span></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Make & Model</p><p class="text-sm text-gray-700">{{ $vehicle->make }} {{ $vehicle->model }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Year</p><p class="text-sm text-gray-700">{{ $vehicle->year_of_manufacture ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Emission Standard</p><p class="text-sm font-semibold text-gray-700">{{ $vehicle->emission_standard ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Engine Capacity</p><p class="text-sm text-gray-700">{{ $vehicle->engine_capacity_cc ? $vehicle->engine_capacity_cc . ' cc' : '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Owner</p><p class="text-sm text-gray-700">{{ $vehicle->owner_name ?? '—' }}</p></div>
                    <div><p class="text-xs text-gray-400 mb-0.5">Owner Phone</p><p class="text-sm text-gray-700">{{ $vehicle->owner_phone ?? '—' }}</p></div>
                </div>
            </div>

            {{-- Test History --}}
            <div class="card">
                <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Test History</h3><span class="text-xs text-gray-400">{{ $vehicle->pollutionTests->count() }} records</span></div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Test Date</th><th>Center</th><th>CO%</th><th>HC ppm</th><th>Smoke</th><th>Result</th><th>Valid Until</th><th>Cert. No.</th><th></th></tr></thead>
                        <tbody>
                            @forelse($vehicle->pollutionTests->sortByDesc('test_date') as $test)
                            <tr>
                                <td class="font-semibold text-gray-800">{{ $test->test_date->format('d M Y') }}</td>
                                <td class="text-xs text-gray-500">{{ $test->center?->name ?? '—' }}</td>
                                <td class="text-xs">{{ $test->co_percentage !== null ? $test->co_percentage . '%' : '—' }}</td>
                                <td class="text-xs">{{ $test->hc_ppm !== null ? $test->hc_ppm : '—' }}</td>
                                <td class="text-xs">{{ $test->smoke_opacity !== null ? $test->smoke_opacity . ' ' . $test->smoke_unit : '—' }}</td>
                                <td><span class="{{ $test->result_badge_class }}">{{ strtoupper($test->result) }}</span></td>
                                <td class="text-xs {{ $test->is_expired ? 'text-red-600 font-semibold' : 'text-gray-500' }}">{{ $test->valid_until?->format('d M Y') ?? '—' }}</td>
                                <td class="font-mono text-xs text-gray-500">{{ $test->certificate_number ?? '—' }}</td>
                                <td><a href="{{ route('pollution-tests.show', $test) }}" class="text-xs text-emerald-600 hover:underline">View</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="text-center py-8 text-gray-400 text-sm">No tests recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title">PUC Status</div>
                <div class="text-center py-3">
                    <div class="w-20 h-20 rounded-full mx-auto flex items-center justify-center mb-2
                        {{ $pucStatus === 'valid' ? 'bg-green-100' : ($pucStatus === 'no-test' ? 'bg-gray-100' : 'bg-red-100') }}">
                        @if($pucStatus === 'valid')
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @else
                            <svg class="w-10 h-10 {{ $pucStatus === 'no-test' ? 'text-gray-400' : 'text-red-500' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @endif
                    </div>
                    <p class="font-bold text-lg {{ $pucStatus === 'valid' ? 'text-green-700' : ($pucStatus === 'no-test' ? 'text-gray-500' : 'text-red-700') }}">
                        {{ strtoupper(str_replace('-', ' ', $pucStatus)) }}
                    </p>
                    @php $latest = $vehicle->latestTest; @endphp
                    @if($latest)
                    <p class="text-xs text-gray-500 mt-1">Last tested: {{ $latest->test_date->format('d M Y') }}</p>
                    @if($latest->valid_until)<p class="text-xs {{ $latest->is_expired ? 'text-red-600 font-semibold' : 'text-gray-500' }} mt-0.5">Valid until: {{ $latest->valid_until->format('d M Y') }}</p>@endif
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
