@extends('layouts.app')
@section('title', 'Pollution Records')

@section('content')
<div class="page-hero bg-gradient-to-br from-slate-800 via-teal-900 to-cyan-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-teal-300 mb-1">Monitoring</p>
            <h1 class="text-3xl font-bold text-white">Pollution Records</h1>
            <p class="text-sm text-teal-200 mt-1 opacity-80">Air quality reading log across all stations</p>
        </div>
        <a href="{{ route('pollution-records.create') }}" class="inline-flex items-center gap-2 bg-teal-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-teal-600 transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Reading
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="stat-card"><div class="stat-icon bg-teal-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Records</p></div>
    </div>
    <div class="stat-card"><div class="stat-icon bg-cyan-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['today'] }}</p><p class="text-xs text-gray-500">Today's Readings</p></div>
    </div>
    <div class="stat-card col-span-2">
        <div class="stat-icon {{ $stats['avg_aqi_today'] <= 50 ? 'bg-green-500' : ($stats['avg_aqi_today'] <= 100 ? 'bg-lime-500' : ($stats['avg_aqi_today'] <= 200 ? 'bg-yellow-500' : ($stats['avg_aqi_today'] <= 300 ? 'bg-orange-500' : 'bg-red-500'))) }}">
            <p class="text-xs font-black text-white">AQI</p>
        </div>
        <div>
            <p class="text-2xl font-bold {{ $stats['avg_aqi_today'] <= 50 ? 'text-green-700' : ($stats['avg_aqi_today'] <= 100 ? 'text-lime-700' : ($stats['avg_aqi_today'] <= 200 ? 'text-yellow-700' : 'text-red-700')) }}">{{ $stats['avg_aqi_today'] ?: '—' }}</p>
            <p class="text-xs text-gray-500">Avg AQI Today</p>
        </div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card mb-4">
    <div class="card-body flex flex-wrap gap-3">
        <select name="station_id" class="form-input w-52">
            <option value="">All Stations</option>
            @foreach($stations as $s)
            <option value="{{ $s->id }}" @selected(request('station_id')==$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="form-input w-40" title="From date">
        <input type="date" name="to" value="{{ request('to') }}" class="form-input w-40" title="To date">
        <select name="category" class="form-input w-44">
            <option value="">All AQI Categories</option>
            @foreach($categories as $k => $c)
            <option value="{{ $k }}" @selected(request('category')===$k)>{{ $c['label'] }} ({{ $c['range'] }})</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('pollution-records.index') }}" class="btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Date & Time</th><th>Station</th><th>AQI</th><th>PM2.5</th><th>PM10</th><th>NO₂</th><th>SO₂</th><th>CO</th><th>Source</th><th class="text-right pr-6">Actions</th></tr></thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td class="text-xs font-medium text-gray-700">{{ $r->recorded_at->format('d M Y') }}<br><span class="text-gray-400">{{ $r->recorded_at->format('h:i A') }}</span></td>
                    <td>
                        <a href="{{ route('monitoring-stations.show', $r->station_id) }}" class="font-semibold text-cyan-600 hover:underline text-sm">{{ $r->station?->name }}</a>
                    </td>
                    <td>
                        @php $aqiColors = ['good'=>'text-green-600','satisfactory'=>'text-lime-600','moderate'=>'text-yellow-600','poor'=>'text-orange-600','very_poor'=>'text-red-600','severe'=>'text-purple-600']; @endphp
                        <div class="font-bold text-lg {{ $aqiColors[$r->aqi_category] ?? 'text-gray-500' }}">{{ $r->aqi ?? '—' }}</div>
                        <div class="text-[10px] text-gray-400">{{ $categories[$r->aqi_category]['label'] ?? '' }}</div>
                    </td>
                    <td class="text-xs">{{ $r->pm25 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->pm10 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->no2 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->so2 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->co ?? '—' }}</td>
                    <td><span class="{{ $r->source === 'automatic' ? 'badge-blue' : 'badge-gray' }} uppercase text-[10px]">{{ $r->source }}</span></td>
                    <td class="text-right pr-6">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('pollution-records.show', $r) }}" class="p-1.5 rounded-lg text-teal-500 hover:bg-teal-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <form method="POST" action="{{ route('pollution-records.destroy', $r) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-12 text-xs text-gray-400">No records found. <a href="{{ route('pollution-records.create') }}" class="text-teal-600 hover:underline">Add first reading →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $records->links() }}</div>@endif
</div>
@endsection
