@extends('layouts.app')
@section('title', 'Analyser Management')

@section('content')

    {{-- Hero --}}
    <div class="page-hero bg-gradient-to-br from-cyan-600 via-cyan-700 to-teal-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/><circle cx="40" cy="190" r="80" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>Admin</span><span>/</span><span class="text-white font-medium">Analysers</span></nav>
                <h1 class="hero-title">Analyser Inventory</h1>
                <p class="hero-subtitle">Manage pollution monitoring analysers across all centers. Track calibration schedules and equipment status.</p>
            </div>
            <a href="{{ route('analysers.create') }}" class="inline-flex items-center gap-2 bg-white text-cyan-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-cyan-50 transition-all shadow-md self-start sm:self-auto whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Analyser
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-cyan-100"><svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Analysers</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['active'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Active Units</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-amber-100"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['due_soon'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Due Soon (≤14 days)</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-100"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['overdue'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Calibration Overdue</p></div>
        </div>
    </div>

    {{-- Overdue alert --}}
    @if($stats['overdue'] > 0)
    <div class="mb-5 flex items-start gap-3 px-5 py-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <div>
            <p class="font-semibold">⚠ {{ $stats['overdue'] }} analyser(s) are overdue for calibration!</p>
            <p class="text-xs mt-0.5 text-red-600">These analysers must be calibrated immediately. Readings from uncalibrated analysers may not be legally valid.</p>
        </div>
    </div>
    @endif

    {{-- Filters --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('analysers.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="form-label text-xs">Search</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10" placeholder="Name, serial, model..." value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="min-w-[160px]">
                    <label class="form-label text-xs">Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($centers as $c)<option value="{{ $c->id }}" {{ ($filters['center_id']??'')==$c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[140px]">
                    <label class="form-label text-xs">Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach(\App\Models\Analyser::types() as $k=>$v)<option value="{{ $k }}" {{ ($filters['type']??'')===$k ? 'selected' : '' }}>{{ $k }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[150px]">
                    <label class="form-label text-xs">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="active"   {{ ($filters['status']??'')==='active'   ? 'selected' : '' }}>Active</option>
                        <option value="overdue"  {{ ($filters['status']??'')==='overdue'  ? 'selected' : '' }}>Overdue</option>
                        <option value="due-soon" {{ ($filters['status']??'')==='due-soon' ? 'selected' : '' }}>Due Soon</option>
                        <option value="inactive" {{ ($filters['status']??'')==='inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter</button>
                    @if(array_filter($filters))<a href="{{ route('analysers.index') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">All Analysers</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $analysers->total() }} analysers @if($analysers->total()>0)· showing {{ $analysers->firstItem() }}–{{ $analysers->lastItem() }}@endif</p>
            </div>
            <a href="{{ route('calibrations.report') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-cyan-600 hover:text-cyan-800">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Calibration Report →
            </a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Analyser</th><th>Type</th><th>Center</th><th>Serial No.</th><th>Last Calibrated</th><th>Due Date</th><th>Status</th><th class="text-right pr-6">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($analysers as $analyser)
                    @php
                        $status = $analyser->calibration_status;
                        $statusMap = [
                            'overdue'  => ['badge' => 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700', 'label' => 'Overdue'],
                            'due-soon' => ['badge' => 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700', 'label' => 'Due Soon'],
                            'ok'       => ['badge' => 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700', 'label' => 'OK'],
                            'unknown'  => ['badge' => 'badge-gray', 'label' => 'Unknown'],
                        ];
                        $sb = $statusMap[$status] ?? $statusMap['unknown'];
                    @endphp
                    <tr>
                        <td>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $analyser->name }}</p>
                                @if($analyser->model)<p class="text-xs text-gray-400">{{ $analyser->manufacturer }} {{ $analyser->model }}</p>@endif
                            </div>
                        </td>
                        <td>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-cyan-50 border border-cyan-200 text-cyan-700 text-xs font-bold">{{ $analyser->type }}</span>
                        </td>
                        <td class="text-sm text-gray-600">{{ $analyser->center?->name ?? '—' }}</td>
                        <td><code class="text-xs bg-gray-100 px-2 py-0.5 rounded font-mono">{{ $analyser->serial_number }}</code></td>
                        <td class="text-xs text-gray-500">
                            {{ $analyser->last_calibrated_at ? $analyser->last_calibrated_at->format('d M Y') : '—' }}
                        </td>
                        <td>
                            @if($analyser->calibration_due_at)
                                <div>
                                    <p class="text-xs font-semibold {{ $status === 'overdue' ? 'text-red-600' : ($status === 'due-soon' ? 'text-amber-600' : 'text-gray-700') }}">
                                        {{ $analyser->calibration_due_at->format('d M Y') }}
                                    </p>
                                    <p class="text-[10px] text-gray-400">
                                        @if($analyser->days_until_due < 0) {{ abs($analyser->days_until_due) }} days ago
                                        @elseif($analyser->days_until_due === 0) Today
                                        @else In {{ $analyser->days_until_due }} days @endif
                                    </p>
                                </div>
                            @else <span class="text-gray-300">Not set</span> @endif
                        </td>
                        <td>
                            <span class="{{ $sb['badge'] }}">{{ $sb['label'] }}</span>
                            @if(!$analyser->is_active)<span class="badge-gray ml-1">Inactive</span>@endif
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1 pr-1">
                                <a href="{{ route('calibrations.create', ['analyser_id' => $analyser->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-cyan-50 text-cyan-700 hover:bg-cyan-100 text-xs font-medium transition-colors whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>Log
                                </a>
                                <a href="{{ route('analysers.edit', $analyser) }}" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('analysers.destroy', $analyser) }}"
                                      @submit.prevent="confirm('Delete analyser {{ addslashes($analyser->name) }}?') && $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No analysers found</p>
                            <a href="{{ route('analysers.create') }}" class="btn-primary btn-sm">Add First Analyser</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($analysers->hasPages())
        <div class="card-footer flex items-center justify-between">
            <p class="text-xs text-gray-500">Showing {{ $analysers->firstItem() }} – {{ $analysers->lastItem() }} of {{ $analysers->total() }}</p>
            <div class="flex items-center gap-1">
                @if($analysers->onFirstPage())<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">&laquo; Prev</span>
                @else<a href="{{ $analysers->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">&laquo; Prev</a>@endif
                @if($analysers->hasMorePages())<a href="{{ $analysers->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">Next &raquo;</a>
                @else<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">Next &raquo;</span>@endif
            </div>
        </div>
        @endif
    </div>

@endsection
