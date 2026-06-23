@extends('layouts.app')
@section('title', 'Pollution Test Log')

@section('content')

    <div class="page-hero bg-gradient-to-br from-emerald-600 via-teal-700 to-cyan-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>PUC</span><span>/</span><span class="text-white font-medium">Test Log</span></nav>
                <h1 class="hero-title">Pollution Test Log</h1>
                <p class="hero-subtitle">All vehicle emission test records. Filter by date, center, or result.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a href="{{ route('pollution-tests.report') }}" class="inline-flex items-center gap-2 bg-white/20 text-white border border-white/30 font-medium text-sm px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Report
                </a>
                <a href="{{ route('pollution-tests.create') }}" class="inline-flex items-center gap-2 bg-white text-emerald-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-emerald-50 transition-all shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Test Entry
                </a>
            </div>
        </div>
    </div>

    {{-- Today's Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="stat-card col-span-2 lg:col-span-1">
            <div class="stat-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['today_total'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Tests Today</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-green-700">{{ $stats['today_passed'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Passed Today</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-100"><svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-red-700">{{ $stats['today_failed'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Failed Today</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon {{ $stats['pass_rate'] >= 80 ? 'bg-green-100' : 'bg-amber-100' }}">
                <p class="text-base font-bold {{ $stats['pass_rate'] >= 80 ? 'text-green-600' : 'text-amber-600' }}">{{ $stats['pass_rate'] }}%</p>
            </div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['pass_rate'] }}%</p><p class="text-xs font-medium text-gray-500 mt-0.5">Pass Rate Today</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gray-100"><svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['total_all'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">All Time</p></div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('pollution-tests.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label class="form-label text-xs">Reg. Number</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10 uppercase font-mono" placeholder="KA01AB1234" value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="min-w-[160px]">
                    <label class="form-label text-xs">Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($centers as $c)<option value="{{ $c->id }}" {{ ($filters['center_id']??'')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Result</label>
                    <select name="result" class="form-select">
                        <option value="">All</option>
                        <option value="pass" {{ ($filters['result']??'')==='pass'?'selected':'' }}>Pass</option>
                        <option value="fail" {{ ($filters['result']??'')==='fail'?'selected':'' }}>Fail</option>
                    </select>
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Date From</label>
                    <input type="date" name="date_from" class="form-input" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Date To</label>
                    <input type="date" name="date_to" class="form-input" value="{{ $filters['date_to'] ?? '' }}">
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter</button>
                    @if(array_filter($filters))<a href="{{ route('pollution-tests.index') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">Test Records</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $records->total() }} records</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Date & Time</th><th>Reg. Number</th><th>Vehicle</th><th>Fuel</th><th>CO%</th><th>HC ppm</th><th>Smoke</th><th>Result</th><th>Payment</th><th>Certificate</th><th class="text-right pr-6">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($records as $rec)
                    <tr>
                        <td>
                            <p class="font-semibold text-gray-800 text-xs">{{ $rec->test_date->format('d M Y') }}</p>
                            <p class="text-[10px] text-gray-400">{{ $rec->test_time ? \Carbon\Carbon::parse($rec->test_time)->format('h:i A') : '' }}</p>
                        </td>
                        <td>
                            <a href="{{ route('vehicles.show', $rec->vehicle_id) }}" class="font-bold font-mono text-emerald-700 hover:underline text-sm">
                                {{ $rec->vehicle?->registration_number }}
                            </a>
                        </td>
                        <td class="text-xs text-gray-600">
                            <div>{{ $rec->vehicle?->make }} {{ $rec->vehicle?->model }}</div>
                            <div class="text-gray-400">{{ $rec->vehicle?->vehicle_type }} · {{ $rec->vehicle?->year_of_manufacture }}</div>
                        </td>
                        <td><span class="inline-flex px-2 py-0.5 rounded bg-blue-50 border border-blue-200 text-blue-700 text-[10px] font-bold uppercase">{{ $rec->vehicle?->fuel_type }}</span></td>
                        <td class="text-xs {{ $rec->co_limit && $rec->co_percentage > $rec->co_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                            {{ $rec->co_percentage !== null ? $rec->co_percentage . '%' : '—' }}
                        </td>
                        <td class="text-xs {{ $rec->hc_limit && $rec->hc_ppm > $rec->hc_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                            {{ $rec->hc_ppm !== null ? $rec->hc_ppm : '—' }}
                        </td>
                        <td class="text-xs {{ $rec->smoke_limit && $rec->smoke_opacity > $rec->smoke_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                            {{ $rec->smoke_opacity !== null ? $rec->smoke_opacity . ' ' . $rec->smoke_unit : '—' }}
                        </td>
                        <td><span class="{{ $rec->result_badge_class }} font-bold">{{ strtoupper($rec->result) }}</span></td>
                        <td class="text-xs">
                            @if($rec->payment_type)
                                <div class="font-semibold text-gray-700">{{ $rec->payment_type === 'free' ? 'Free' : '₹'.number_format($rec->payment_amount ?? 0, 0) }}</div>
                                <div class="text-gray-400 uppercase text-[10px]">{{ $rec->payment_type }}</div>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="font-mono text-[10px] text-gray-500">{{ $rec->certificate_number ?? '—' }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-1 pr-1">
                                <a href="{{ route('pollution-tests.show', $rec) }}" class="p-1.5 rounded-lg text-emerald-500 hover:bg-emerald-50 transition-colors" title="View Certificate">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('pollution-tests.destroy', $rec) }}"
                                      @submit.prevent="confirm('Delete this test record?') && $el.submit()">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 rounded-lg text-red-400 hover:bg-red-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-14 h-14 text-gray-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No test records found</p>
                            <a href="{{ route('pollution-tests.create') }}" class="btn-primary btn-sm">Start First Test</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($records->hasPages())
        <div class="card-footer flex items-center justify-between">
            <p class="text-xs text-gray-500">Showing {{ $records->firstItem() }} – {{ $records->lastItem() }} of {{ $records->total() }}</p>
            <div class="flex gap-1">
                @if($records->onFirstPage())<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border">← Prev</span>@else<a href="{{ $records->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border hover:bg-gray-50">← Prev</a>@endif
                @if($records->hasMorePages())<a href="{{ $records->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border hover:bg-gray-50">Next →</a>@else<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border">Next →</span>@endif
            </div>
        </div>
        @endif
    </div>

@endsection
