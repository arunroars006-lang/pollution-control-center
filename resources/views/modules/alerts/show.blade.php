@extends('layouts.app')
@section('title', 'Alert #'.$alert->id)

@section('content')
@php $sc = $alert->severity_color; @endphp
<div class="page-hero bg-gradient-to-br from-red-900 via-orange-900 to-amber-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('alerts.index') }}" class="inline-flex items-center gap-1.5 text-xs text-red-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Alerts</a>
            <h1 class="text-3xl font-bold text-white">Alert #{{ $alert->id }}</h1>
            <p class="text-sm text-red-200 mt-1 opacity-80">{{ \App\Models\Alert::alertTypes()[$alert->alert_type] ?? $alert->alert_type }} — {{ $alert->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <span class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-bold uppercase
            {{ $sc === 'red' ? 'bg-red-500/20 text-red-200 border border-red-400/40' : ($sc === 'orange' ? 'bg-orange-500/20 text-orange-200 border border-orange-400/40' : 'bg-yellow-500/20 text-yellow-200 border border-yellow-400/40') }}">
            {{ ucfirst($alert->severity) }} Severity
        </span>
    </div>
</div>

@if(session('success'))<div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-sm text-green-700">{{ session('success') }}</div>@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-4">
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Alert Details</h3></div>
            <div class="card-body space-y-3">
                <div class="p-4 rounded-xl bg-{{ $sc }}-50 border border-{{ $sc }}-200">
                    <p class="font-semibold text-gray-800">{{ $alert->message }}</p>
                </div>
                @if($alert->pollutant)
                <div class="grid grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl bg-gray-50 text-center">
                        <p class="text-xs text-gray-500">Pollutant</p>
                        <p class="font-bold text-gray-800 uppercase">{{ $alert->pollutant }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-red-50 text-center">
                        <p class="text-xs text-gray-500">Measured</p>
                        <p class="font-bold text-red-700 text-lg">{{ $alert->measured_value }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-green-50 text-center">
                        <p class="text-xs text-gray-500">Threshold</p>
                        <p class="font-bold text-green-700 text-lg">{{ $alert->threshold_value }}</p>
                    </div>
                </div>
                @endif
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Status</span><span class="badge-{{ $alert->status==='resolved'?'green':($alert->status==='acknowledged'?'yellow':'red') }}">{{ ucfirst($alert->status) }}</span></div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Source</span>
                        @if($alert->station)<a href="{{ route('monitoring-stations.show',$alert->station_id) }}" class="text-cyan-600 hover:underline">{{ $alert->station->name }}</a>@elseif($alert->industry)<a href="{{ route('industries.show',$alert->industry_id) }}" class="text-indigo-600 hover:underline">{{ $alert->industry->name }}</a>@else<span>System</span>@endif
                    </div>
                </div>
                @if($alert->resolution_notes)
                <div class="p-3 rounded-xl bg-green-50 border border-green-200">
                    <p class="text-xs font-bold text-green-700 mb-1">Resolution Notes</p>
                    <p class="text-sm text-green-800">{{ $alert->resolution_notes }}</p>
                    <p class="text-xs text-green-600 mt-1">Resolved by {{ $alert->resolvedBy?->name }} on {{ $alert->resolved_at?->format('d M Y, h:i A') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="space-y-4">
        {{-- Actions --}}
        @if($alert->status === 'open')
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Actions</h3></div>
            <div class="card-body space-y-2">
                <form method="POST" action="{{ route('alerts.acknowledge', $alert) }}">@csrf
                    <button type="submit" class="w-full btn-secondary justify-center py-2.5">Acknowledge Alert</button>
                </form>
                <form method="POST" action="{{ route('alerts.resolve', $alert) }}" class="space-y-2">@csrf
                    <textarea name="resolution_notes" rows="3" class="form-input" placeholder="Resolution notes…"></textarea>
                    <button type="submit" class="w-full btn-primary justify-center py-2.5">Mark Resolved</button>
                </form>
            </div>
        </div>
        @elseif($alert->status === 'acknowledged')
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Resolve Alert</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('alerts.resolve', $alert) }}" class="space-y-2">@csrf
                    <textarea name="resolution_notes" rows="3" class="form-input" placeholder="Resolution notes…"></textarea>
                    <button type="submit" class="w-full btn-primary justify-center py-2.5">Mark Resolved</button>
                </form>
            </div>
        </div>
        @endif
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Timeline</h3></div>
            <div class="card-body space-y-3 text-xs">
                <div class="flex items-start gap-2"><span class="w-2 h-2 rounded-full bg-red-400 mt-1 flex-shrink-0"></span><div><p class="font-semibold text-gray-700">Alert Raised</p><p class="text-gray-400">{{ $alert->created_at->format('d M Y, h:i A') }}</p></div></div>
                @if($alert->acknowledged_at)<div class="flex items-start gap-2"><span class="w-2 h-2 rounded-full bg-yellow-400 mt-1 flex-shrink-0"></span><div><p class="font-semibold text-gray-700">Acknowledged by {{ $alert->acknowledgedBy?->name }}</p><p class="text-gray-400">{{ $alert->acknowledged_at->format('d M Y, h:i A') }}</p></div></div>@endif
                @if($alert->resolved_at)<div class="flex items-start gap-2"><span class="w-2 h-2 rounded-full bg-green-400 mt-1 flex-shrink-0"></span><div><p class="font-semibold text-gray-700">Resolved by {{ $alert->resolvedBy?->name }}</p><p class="text-gray-400">{{ $alert->resolved_at->format('d M Y, h:i A') }}</p></div></div>@endif
            </div>
        </div>
    </div>
</div>
@endsection
