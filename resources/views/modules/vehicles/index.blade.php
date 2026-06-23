@extends('layouts.app')
@section('title', 'Vehicle Registry')

@section('content')

    <div class="page-hero bg-gradient-to-br from-emerald-600 via-emerald-700 to-green-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/><circle cx="40" cy="190" r="80" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>PUC</span><span>/</span><span class="text-white font-medium">Vehicle Registry</span></nav>
                <h1 class="hero-title">Vehicle Registry</h1>
                <p class="hero-subtitle">All vehicles tested at this center. Search by registration number, owner, or vehicle type.</p>
            </div>
            <a href="{{ route('pollution-tests.create') }}" class="inline-flex items-center gap-2 bg-white text-emerald-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-emerald-50 transition-all shadow-md self-start sm:self-auto whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Test Entry
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-emerald-100"><svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Vehicles</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['tested'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Tested</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['passed'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Valid PUC</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-100"><svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['expired'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">PUC Expired</p></div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('vehicles.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="form-label text-xs">Search by Registration / Owner / Make</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10" placeholder="KA01AB1234, Maruti..." value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="min-w-[140px]">
                    <label class="form-label text-xs">Fuel Type</label>
                    <select name="fuel_type" class="form-select">
                        <option value="">All Fuels</option>
                        @foreach(\App\Models\Vehicle::fuelTypes() as $k => $v)<option value="{{ $k }}" {{ ($filters['fuel_type']??'')===$k ? 'selected':'' }}>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[150px]">
                    <label class="form-label text-xs">Vehicle Type</label>
                    <select name="vehicle_type" class="form-select">
                        <option value="">All Types</option>
                        @foreach(\App\Models\Vehicle::vehicleTypes() as $k => $v)<option value="{{ $k }}" {{ ($filters['vehicle_type']??'')===$k ? 'selected':'' }}>{{ $k }} — {{ explode(' ', $v)[0] }}</option>@endforeach
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter</button>
                    @if(array_filter($filters))<a href="{{ route('vehicles.index') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">Vehicle Registry</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $vehicles->total() }} vehicles found</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Registration No.</th><th>Vehicle</th><th>Fuel</th><th>Owner</th><th>Last Test</th><th>Valid Until</th><th>PUC Status</th><th class="text-right pr-6">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                    @php
                        $latestTest = $vehicle->latestTest;
                        $pucStatus  = $vehicle->puc_status;
                        $statusMap  = [
                            'valid'         => ['class' => 'badge-green', 'label' => 'Valid'],
                            'expiring-soon' => ['class' => 'badge-amber', 'label' => 'Expiring'],
                            'expired'       => ['class' => 'badge-red',   'label' => 'Expired'],
                            'failed'        => ['class' => 'badge-red',   'label' => 'Failed'],
                            'no-test'       => ['class' => 'badge-gray',  'label' => 'No Test'],
                        ];
                        $sb = $statusMap[$pucStatus] ?? $statusMap['no-test'];
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="font-bold text-emerald-700 hover:underline font-mono text-sm">
                                {{ $vehicle->registration_number }}
                            </a>
                        </td>
                        <td>
                            <div>
                                <p class="font-medium text-gray-800">{{ $vehicle->make }} {{ $vehicle->model }}</p>
                                <p class="text-xs text-gray-400">{{ \App\Models\Vehicle::vehicleTypes()[$vehicle->vehicle_type] ?? $vehicle->vehicle_type }} · {{ $vehicle->year_of_manufacture }}</p>
                            </div>
                        </td>
                        <td>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold capitalize">
                                {{ strtoupper($vehicle->fuel_type) }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-600">
                            <div>{{ $vehicle->owner_name ?? '—' }}</div>
                            @if($vehicle->owner_phone)<div class="text-xs text-gray-400">{{ $vehicle->owner_phone }}</div>@endif
                        </td>
                        <td class="text-xs text-gray-500">
                            {{ $latestTest ? $latestTest->test_date->format('d M Y') : '—' }}
                        </td>
                        <td class="text-xs {{ $pucStatus === 'expired' || $pucStatus === 'failed' ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                            {{ $latestTest?->valid_until ? $latestTest->valid_until->format('d M Y') : '—' }}
                        </td>
                        <td><span class="{{ $sb['class'] }}">{{ $sb['label'] }}</span></td>
                        <td>
                            <div class="flex items-center justify-end gap-1 pr-1">
                                <a href="{{ route('pollution-tests.create', ['reg' => $vehicle->registration_number]) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-medium transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>New Test
                                </a>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100" title="View History">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No vehicles found</p>
                            <a href="{{ route('pollution-tests.create') }}" class="btn-primary btn-sm">Start First Test</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
        <div class="card-footer flex items-center justify-between">
            <p class="text-xs text-gray-500">Showing {{ $vehicles->firstItem() }} – {{ $vehicles->lastItem() }} of {{ $vehicles->total() }}</p>
            <div class="flex gap-1">
                @if($vehicles->onFirstPage())<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border">← Prev</span>@else<a href="{{ $vehicles->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border hover:bg-gray-50">← Prev</a>@endif
                @if($vehicles->hasMorePages())<a href="{{ $vehicles->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border hover:bg-gray-50">Next →</a>@else<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border">Next →</span>@endif
            </div>
        </div>
        @endif
    </div>

@endsection
