@extends('layouts.app')
@section('title', 'Add Pollution Reading')

@section('content')
<div class="page-hero bg-gradient-to-br from-slate-800 via-teal-900 to-cyan-900 mb-6">
    <div class="relative">
        <a href="{{ route('pollution-records.index') }}" class="inline-flex items-center gap-1.5 text-xs text-teal-300 hover:text-white mb-3 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Records
        </a>
        <h1 class="text-3xl font-bold text-white">Add Pollution Reading</h1>
        <p class="text-sm text-teal-200 mt-1 opacity-80">Enter ambient air quality measurements — AQI is calculated automatically</p>
    </div>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200">
    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('pollution-records.store') }}" x-data="{ aqi: null, cat: '' }">
    @csrf
    <div class="space-y-5">

        {{-- Station & Time --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center"><svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Station & Recording Info</h3></div>
                </div>
            </div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Monitoring Station <span class="text-red-500">*</span></label>
                    <select name="station_id" class="form-input @error('station_id') border-red-400 @enderror" required>
                        <option value="">— Select Station —</option>
                        @foreach($stations as $s)
                        <option value="{{ $s->id }}" @selected(old('station_id', request('station_id'))==$s->id)>{{ $s->name }} ({{ $s->code }})</option>
                        @endforeach
                    </select>
                    @error('station_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Recorded At <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="recorded_at" value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}" class="form-input @error('recorded_at') border-red-400 @enderror" required>
                </div>
                <div>
                    <label class="form-label">Data Source <span class="text-red-500">*</span></label>
                    <select name="source" class="form-input">
                        <option value="manual" @selected(old('source','manual')==='manual')>Manual Entry</option>
                        <option value="automatic" @selected(old('source')==='automatic')>Automatic (Sensor)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Pollutant Readings --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-100 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Pollutant Readings</h3><p class="text-xs text-gray-400">Enter available measurements — leave blank if not monitored</p></div>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @php
                        $pollutants = [
                            'pm25' => ['PM2.5', 'µg/m³', 'Used for AQI calculation'],
                            'pm10' => ['PM10',  'µg/m³', 'Used for AQI calculation'],
                            'no2'  => ['NO₂',   'µg/m³', 'Used for AQI calculation'],
                            'so2'  => ['SO₂',   'µg/m³', 'Used for AQI calculation'],
                            'co'   => ['CO',    'mg/m³', 'Carbon Monoxide'],
                            'o3'   => ['O₃',    'µg/m³', 'Ground-level Ozone'],
                            'nh3'  => ['NH₃',   'µg/m³', 'Ammonia'],
                            'pb'   => ['Pb',    'µg/m³', 'Lead'],
                        ];
                    @endphp
                    @foreach($pollutants as $field => [$label, $unit, $hint])
                    <div>
                        <label class="form-label">{{ $label }} <span class="text-xs text-gray-400 font-normal">({{ $unit }})</span></label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0" name="{{ $field }}" value="{{ old($field) }}"
                                   class="form-input pr-14 @error($field) border-red-400 @enderror"
                                   placeholder="0.00">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">{{ $unit }}</span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $hint }}</p>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4 p-4 rounded-xl bg-teal-50 border border-teal-200">
                    <p class="text-xs font-semibold text-teal-800">ℹ️ AQI is automatically calculated from PM2.5, PM10, NO₂, and SO₂ values using Indian AQI standards. Alerts are auto-generated if thresholds are exceeded.</p>
                </div>
            </div>
        </div>

        {{-- Weather --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Weather Conditions</h3><p class="text-xs text-gray-400">Optional meteorological data</p></div>
                </div>
            </div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div><label class="form-label">Temperature (°C)</label><input type="number" step="0.1" name="temperature" value="{{ old('temperature') }}" class="form-input" placeholder="e.g. 28.5"></div>
                <div><label class="form-label">Humidity (%)</label><input type="number" step="0.1" name="humidity" value="{{ old('humidity') }}" class="form-input" placeholder="0–100"></div>
                <div><label class="form-label">Wind Speed (km/h)</label><input type="number" step="0.1" name="wind_speed" value="{{ old('wind_speed') }}" class="form-input" placeholder="e.g. 12.5"></div>
                <div>
                    <label class="form-label">Wind Direction</label>
                    <select name="wind_direction" class="form-input">
                        <option value="">—</option>
                        @foreach(['N','NE','E','SE','S','SW','W','NW','Calm'] as $dir)
                        <option value="{{ $dir }}" @selected(old('wind_direction')===$dir)>{{ $dir }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-4"><label class="form-label">Notes</label><textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea></div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('pollution-records.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save Reading & Calculate AQI</button>
        </div>
    </div>
</form>
@endsection
