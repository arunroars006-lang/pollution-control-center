@extends('layouts.app')
@section('title', 'Monitoring Stations')

@section('content')
<div class="page-hero bg-gradient-to-br from-cyan-900 via-teal-900 to-emerald-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300 mb-1">Monitoring Network</p>
            <h1 class="text-3xl font-bold text-white">Monitoring Stations</h1>
            <p class="text-sm text-cyan-200 mt-1 opacity-80">Air quality monitoring infrastructure</p>
        </div>
        <a href="{{ route('monitoring-stations.create') }}" class="inline-flex items-center gap-2 bg-cyan-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-cyan-600 transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Station
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="stat-card bg-gradient-to-br from-cyan-50 to-cyan-100/50">
        <div class="stat-icon bg-cyan-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Stations</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-green-50 to-green-100/50">
        <div class="stat-icon bg-green-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
        <div><p class="text-2xl font-bold text-green-700">{{ $stats['active'] }}</p><p class="text-xs text-gray-500">Active</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-gray-50 to-gray-100/50">
        <div class="stat-icon bg-gray-400"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-500">{{ $stats['inactive'] }}</p><p class="text-xs text-gray-500">Inactive</p></div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card mb-4">
    <div class="card-body flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or code…" class="form-input flex-1 min-w-[200px]">
        <select name="active" class="form-input w-40">
            <option value="">All Status</option>
            <option value="1" @selected(request('active')==='1')>Active</option>
            <option value="0" @selected(request('active')==='0')>Inactive</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('monitoring-stations.index') }}" class="btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr>
                <th>Station</th><th>Type</th><th>Location / Center</th><th>Pollutants Monitored</th><th>Latest AQI</th><th>Status</th><th class="text-right pr-6">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($stations as $s)
                <tr>
                    <td>
                        <div class="font-semibold text-gray-900">{{ $s->name }}</div>
                        <div class="text-xs text-gray-400 font-mono">{{ $s->code }}</div>
                    </td>
                    <td><span class="badge-blue">{{ ucfirst($s->station_type) }}</span></td>
                    <td>
                        <div class="text-xs text-gray-700">{{ $s->center?->name ?? '—' }}</div>
                        <div class="text-xs text-gray-400">{{ Str::limit($s->address, 40) }}</div>
                    </td>
                    <td>
                        <div class="flex flex-wrap gap-1">
                            @foreach($s->monitored_pollutants ?? [] as $p)
                            <span class="px-1.5 py-0.5 bg-teal-50 border border-teal-200 text-teal-700 text-[10px] font-bold rounded uppercase">{{ $p }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        @if($s->latestRecord)
                            @php $cat = \App\Models\PollutionRecord::aqiCategories()[$s->latestRecord->aqi_category] ?? null; @endphp
                            <div class="font-bold text-lg {{ $s->latestRecord->aqi_color === 'green' ? 'text-green-600' : ($s->latestRecord->aqi_color === 'yellow' ? 'text-yellow-600' : ($s->latestRecord->aqi_color === 'red' ? 'text-red-600' : 'text-orange-600')) }}">
                                {{ $s->latestRecord->aqi ?? '—' }}
                            </div>
                            <div class="text-[10px] text-gray-400">{{ $cat['label'] ?? '' }}</div>
                        @else
                            <span class="text-gray-300 text-xs">No data</span>
                        @endif
                    </td>
                    <td><span class="{{ $s->is_active ? 'badge-green' : 'badge-gray' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-right pr-6">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('monitoring-stations.show', $s) }}" class="p-1.5 rounded-lg text-cyan-500 hover:bg-cyan-50 transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('monitoring-stations.edit', $s) }}" class="p-1.5 rounded-lg text-indigo-500 hover:bg-indigo-50 transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('monitoring-stations.destroy', $s) }}" onsubmit="return confirm('Remove this station?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-12 text-center text-sm text-gray-400">No monitoring stations found. <a href="{{ route('monitoring-stations.create') }}" class="text-cyan-600 hover:underline">Add first station →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stations->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $stations->links() }}</div>
    @endif
</div>
@endsection
