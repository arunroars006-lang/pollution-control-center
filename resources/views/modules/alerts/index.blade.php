@extends('layouts.app')
@section('title', 'Alerts')

@section('content')
<div class="page-hero bg-gradient-to-br from-red-900 via-orange-900 to-amber-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-red-300 mb-1">Monitoring</p>
            <h1 class="text-3xl font-bold text-white">Alerts</h1>
            <p class="text-sm text-red-200 mt-1 opacity-80">Threshold breaches and system notifications</p>
        </div>
        <a href="{{ route('alerts.create') }}" class="inline-flex items-center gap-2 bg-red-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-red-600 transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Raise Alert
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
    <div class="stat-card bg-gradient-to-br from-red-50 to-red-100/50">
        <div class="stat-icon bg-red-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
        <div><p class="text-2xl font-bold text-red-700">{{ $stats['total_open'] }}</p><p class="text-xs text-gray-500">Open Alerts</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-rose-50 to-rose-100/50">
        <div class="stat-icon bg-rose-700"><p class="text-xs font-black text-white">!</p></div>
        <div><p class="text-2xl font-bold text-rose-700">{{ $stats['critical'] }}</p><p class="text-xs text-gray-500">Critical</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-orange-50 to-orange-100/50">
        <div class="stat-icon bg-orange-500"><p class="text-xs font-black text-white">↑</p></div>
        <div><p class="text-2xl font-bold text-orange-700">{{ $stats['high'] }}</p><p class="text-xs text-gray-500">High</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-yellow-50 to-yellow-100/50">
        <div class="stat-icon bg-yellow-500"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        <div><p class="text-2xl font-bold text-yellow-700">{{ $stats['acknowledged'] }}</p><p class="text-xs text-gray-500">Acknowledged</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-green-50 to-green-100/50">
        <div class="stat-icon bg-green-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
        <div><p class="text-2xl font-bold text-green-700">{{ $stats['resolved_today'] }}</p><p class="text-xs text-gray-500">Resolved Today</p></div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card mb-4">
    <div class="card-body flex flex-wrap gap-3">
        <select name="status" class="form-input w-40">
            <option value="">All Status</option>
            <option value="open" @selected(request('status')==='open')>Open</option>
            <option value="acknowledged" @selected(request('status')==='acknowledged')>Acknowledged</option>
            <option value="resolved" @selected(request('status')==='resolved')>Resolved</option>
        </select>
        <select name="severity" class="form-input w-36">
            <option value="">All Severity</option>
            <option value="critical" @selected(request('severity')==='critical')>Critical</option>
            <option value="high" @selected(request('severity')==='high')>High</option>
            <option value="medium" @selected(request('severity')==='medium')>Medium</option>
            <option value="low" @selected(request('severity')==='low')>Low</option>
        </select>
        <select name="type" class="form-input w-52">
            <option value="">All Types</option>
            @foreach(\App\Models\Alert::alertTypes() as $k => $v)
            <option value="{{ $k }}" @selected(request('type')===$k)>{{ $v }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('alerts.index') }}" class="btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Time</th><th>Source</th><th>Type</th><th>Message</th><th>Severity</th><th>Status</th><th class="text-right pr-6">Actions</th></tr></thead>
            <tbody>
                @forelse($alerts as $a)
                @php $sc = $a->severity_color; @endphp
                <tr class="{{ $a->status === 'open' && in_array($a->severity, ['critical','high']) ? 'bg-red-50/40' : '' }}">
                    <td class="text-xs text-gray-500">{{ $a->created_at->format('d M') }}<br>{{ $a->created_at->format('h:i A') }}</td>
                    <td>
                        @if($a->station)<a href="{{ route('monitoring-stations.show', $a->station_id) }}" class="text-cyan-600 hover:underline text-xs font-semibold">{{ $a->station->name }}</a>@endif
                        @if($a->industry)<a href="{{ route('industries.show', $a->industry_id) }}" class="text-indigo-600 hover:underline text-xs font-semibold">{{ $a->industry->name }}</a>@endif
                        @if(!$a->station && !$a->industry)<span class="text-gray-400 text-xs">System</span>@endif
                    </td>
                    <td><span class="badge-gray text-[10px]">{{ \App\Models\Alert::alertTypes()[$a->alert_type] ?? $a->alert_type }}</span></td>
                    <td class="text-xs text-gray-700 max-w-xs">{{ Str::limit($a->message, 80) }}</td>
                    <td>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold uppercase
                            {{ $sc === 'red' ? 'bg-red-100 text-red-700' : ($sc === 'orange' ? 'bg-orange-100 text-orange-700' : ($sc === 'yellow' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700')) }}">
                            {{ ucfirst($a->severity) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-{{ $a->status === 'resolved' ? 'green' : ($a->status === 'acknowledged' ? 'yellow' : 'red') }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </td>
                    <td class="text-right pr-6">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('alerts.show', $a) }}" class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-50" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            @if($a->status === 'open')
                            <form method="POST" action="{{ route('alerts.acknowledge', $a) }}">@csrf
                                <button type="submit" class="p-1.5 rounded-lg text-yellow-500 hover:bg-yellow-50" title="Acknowledge"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                            </form>
                            @endif
                            @if(in_array($a->status, ['open','acknowledged']))
                            <form method="POST" action="{{ route('alerts.resolve', $a) }}">@csrf
                                <button type="submit" class="p-1.5 rounded-lg text-green-500 hover:bg-green-50" title="Resolve"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-12 text-sm text-gray-400">No alerts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($alerts->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $alerts->links() }}</div>@endif
</div>
@endsection
