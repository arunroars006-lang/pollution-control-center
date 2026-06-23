@extends('layouts.app')
@section('title', $monitoringStation->name)

@section('content')
<div class="page-hero bg-gradient-to-br from-cyan-900 via-teal-900 to-emerald-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('monitoring-stations.index') }}" class="inline-flex items-center gap-1.5 text-xs text-cyan-300 hover:text-white mb-3 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Stations
            </a>
            <h1 class="text-3xl font-bold text-white">{{ $monitoringStation->name }}</h1>
            <p class="text-sm text-cyan-200 mt-1 opacity-80">{{ $monitoringStation->code }} · {{ ucfirst($monitoringStation->station_type) }} · {{ $monitoringStation->center?->name ?? 'No center' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pollution-records.create', ['station_id'=>$monitoringStation->id]) }}" class="inline-flex items-center gap-2 bg-emerald-500 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-emerald-600 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Reading
            </a>
            <a href="{{ route('monitoring-stations.edit', $monitoringStation) }}" class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">Edit</a>
        </div>
    </div>
</div>

{{-- Latest AQI --}}
@if($monitoringStation->latestRecord)
@php $rec = $monitoringStation->latestRecord; $cats = \App\Models\PollutionRecord::aqiCategories(); $cat = $cats[$rec->aqi_category] ?? null; @endphp
<div class="card mb-5">
    <div class="card-body">
        <div class="flex flex-wrap items-center gap-6">
            <div class="text-center px-6 py-4 rounded-2xl {{ $rec->aqi <= 50 ? 'bg-green-50 border border-green-200' : ($rec->aqi <= 100 ? 'bg-lime-50 border border-lime-200' : ($rec->aqi <= 200 ? 'bg-yellow-50 border border-yellow-200' : ($rec->aqi <= 300 ? 'bg-orange-50 border border-orange-200' : 'bg-red-50 border border-red-200'))) }}">
                <p class="text-xs font-bold text-gray-500 mb-1">AQI</p>
                <p class="text-5xl font-black {{ $rec->aqi <= 50 ? 'text-green-700' : ($rec->aqi <= 100 ? 'text-lime-700' : ($rec->aqi <= 200 ? 'text-yellow-700' : ($rec->aqi <= 300 ? 'text-orange-700' : 'text-red-700'))) }}">{{ $rec->aqi ?? '—' }}</p>
                <p class="text-sm font-semibold mt-1 {{ $rec->aqi <= 50 ? 'text-green-600' : ($rec->aqi <= 100 ? 'text-lime-600' : ($rec->aqi <= 200 ? 'text-yellow-600' : ($rec->aqi <= 300 ? 'text-orange-600' : 'text-red-600'))) }}">{{ $cat['label'] ?? '' }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $rec->recorded_at->format('d M Y, h:i A') }}</p>
            </div>
            <div class="grid grid-cols-4 sm:grid-cols-8 gap-3 flex-1">
                @foreach(['pm25'=>'PM2.5','pm10'=>'PM10','no2'=>'NO₂','so2'=>'SO₂','co'=>'CO','o3'=>'O₃','nh3'=>'NH₃','pb'=>'Pb'] as $key => $lbl)
                @if($rec->$key !== null)
                <div class="text-center p-2 rounded-lg bg-gray-50 border border-gray-100">
                    <p class="text-[10px] font-bold text-gray-500 uppercase">{{ $lbl }}</p>
                    <p class="text-base font-bold text-gray-800">{{ $rec->$key }}</p>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- Reading history --}}
<div class="card">
    <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Reading History</h3><span class="badge-gray">Last 30 entries</span></div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Date & Time</th><th>AQI</th><th>PM2.5</th><th>PM10</th><th>NO₂</th><th>SO₂</th><th>CO</th><th>O₃</th><th>Temp</th><th>Humidity</th></tr></thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td class="text-xs font-medium text-gray-700">{{ $r->recorded_at->format('d M Y, h:i A') }}</td>
                    <td>
                        @php $cat = \App\Models\PollutionRecord::aqiCategories()[$r->aqi_category] ?? null; @endphp
                        <span class="font-bold {{ $r->aqi <= 50 ? 'text-green-600' : ($r->aqi <= 100 ? 'text-lime-600' : ($r->aqi <= 200 ? 'text-yellow-600' : ($r->aqi <= 300 ? 'text-orange-600' : 'text-red-600'))) }}">{{ $r->aqi ?? '—' }}</span>
                    </td>
                    <td class="text-xs">{{ $r->pm25 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->pm10 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->no2 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->so2 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->co ?? '—' }}</td>
                    <td class="text-xs">{{ $r->o3 ?? '—' }}</td>
                    <td class="text-xs">{{ $r->temperature !== null ? $r->temperature.'°C' : '—' }}</td>
                    <td class="text-xs">{{ $r->humidity !== null ? $r->humidity.'%' : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-8 text-xs text-gray-400">No readings yet. <a href="{{ route('pollution-records.create', ['station_id'=>$monitoringStation->id]) }}" class="text-cyan-600 hover:underline">Add first reading →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
