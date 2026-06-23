@extends('layouts.app')
@section('title', 'Reading — '.$pollutionRecord->station?->name)

@section('content')
@php
    $cats = \App\Models\PollutionRecord::aqiCategories();
    $cat  = $cats[$pollutionRecord->aqi_category] ?? null;
    $aqi  = $pollutionRecord->aqi ?? 0;
    $aqiClass = $aqi<=50 ? 'green' : ($aqi<=100 ? 'lime' : ($aqi<=200 ? 'yellow' : ($aqi<=300 ? 'orange' : ($aqi<=400 ? 'red' : 'purple'))));
@endphp
<div class="page-hero bg-gradient-to-br from-slate-800 via-teal-900 to-cyan-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('pollution-records.index') }}" class="inline-flex items-center gap-1.5 text-xs text-teal-300 hover:text-white mb-3 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Records
            </a>
            <h1 class="text-3xl font-bold text-white">Reading: {{ $pollutionRecord->station?->name }}</h1>
            <p class="text-sm text-teal-200 mt-1 opacity-80">{{ $pollutionRecord->recorded_at->format('l, d M Y — h:i A') }}</p>
        </div>
        <div class="text-center px-6 py-4 rounded-2xl bg-white/10 backdrop-blur-sm">
            <p class="text-xs font-bold text-teal-200 mb-0.5">AQI INDEX</p>
            <p class="text-6xl font-black text-white">{{ $pollutionRecord->aqi ?? '—' }}</p>
            <p class="text-sm font-semibold text-teal-200 mt-1">{{ $cat['label'] ?? 'Unknown' }}</p>
        </div>
    </div>
</div>

{{-- AQI Scale --}}
@if($pollutionRecord->aqi)
<div class="card mb-5">
    <div class="card-body">
        <p class="text-xs font-bold text-gray-500 mb-3 uppercase tracking-wide">Indian AQI Scale</p>
        <div class="flex rounded-xl overflow-hidden h-6">
            @foreach($cats as $k => $c)
            <div class="flex-1 {{ $k === $pollutionRecord->aqi_category ? 'ring-2 ring-gray-900 ring-inset' : '' }} bg-{{ $c['color'] }}-400 flex items-center justify-center">
                <span class="text-[9px] font-bold text-white hidden sm:block">{{ $c['range'] }}</span>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between mt-1">
            @foreach($cats as $c)
            <span class="text-[9px] text-gray-500 flex-1 text-center">{{ $c['label'] }}</span>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Pollutant details --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Pollutant Readings</h3></div>
        <div class="card-body">
            <div class="grid grid-cols-2 gap-3">
                @foreach(['pm25'=>['PM2.5','µg/m³'],'pm10'=>['PM10','µg/m³'],'no2'=>['NO₂','µg/m³'],'so2'=>['SO₂','µg/m³'],'co'=>['CO','mg/m³'],'o3'=>['O₃','µg/m³'],'nh3'=>['NH₃','µg/m³'],'pb'=>['Pb','µg/m³']] as $key => [$lbl,$unit])
                <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 text-center">
                    <p class="text-xs font-bold text-gray-500 uppercase">{{ $lbl }}</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $pollutionRecord->$key ?? '—' }}</p>
                    <p class="text-[10px] text-gray-400">{{ $unit }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Weather Conditions</h3></div>
        <div class="card-body space-y-3">
            @php $wx = ['temperature'=>['Temperature','°C'],'humidity'=>['Humidity','%'],'wind_speed'=>['Wind Speed','km/h'],'wind_direction'=>['Wind Direction','']]; @endphp
            @foreach($wx as $key => [$lbl,$unit])
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">{{ $lbl }}</span>
                <span class="font-semibold text-gray-800">{{ $pollutionRecord->$key ? $pollutionRecord->$key.$unit : '—' }}</span>
            </div>
            @endforeach
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Source</span>
                <span class="badge-blue uppercase">{{ $pollutionRecord->source }}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-sm text-gray-500">Recorded By</span>
                <span class="font-semibold text-gray-800">{{ $pollutionRecord->recordedBy?->name ?? 'System' }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Alerts triggered --}}
@if($pollutionRecord->alerts->count())
<div class="card">
    <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Alerts Triggered by This Reading</h3></div>
    <div class="card-body space-y-2">
        @foreach($pollutionRecord->alerts as $a)
        <div class="flex items-center justify-between p-3 rounded-xl bg-{{ $a->severity_color }}-50 border border-{{ $a->severity_color }}-200">
            <div>
                <p class="text-sm font-semibold text-gray-800">{{ $a->message }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Pollutant: <strong class="uppercase">{{ $a->pollutant }}</strong> · Measured: {{ $a->measured_value }} · Threshold: {{ $a->threshold_value }}</p>
            </div>
            <span class="badge-{{ $a->status === 'resolved' ? 'green' : ($a->status === 'acknowledged' ? 'yellow' : 'red') }}">{{ ucfirst($a->status) }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

@if($pollutionRecord->notes)
<div class="card mt-4">
    <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Notes</h3></div>
    <div class="card-body"><p class="text-sm text-gray-700">{{ $pollutionRecord->notes }}</p></div>
</div>
@endif
@endsection
