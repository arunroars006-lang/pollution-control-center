@extends('layouts.app')
@section('title', 'Add Monitoring Station')

@section('content')
<div class="page-hero bg-gradient-to-br from-cyan-900 via-teal-900 to-emerald-900 mb-6">
    <div class="relative">
        <a href="{{ route('monitoring-stations.index') }}" class="inline-flex items-center gap-1.5 text-xs text-cyan-300 hover:text-white mb-3 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Stations
        </a>
        <h1 class="text-3xl font-bold text-white">Add Monitoring Station</h1>
        <p class="text-sm text-cyan-200 mt-1 opacity-80">Register a new air quality monitoring point</p>
    </div>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200">
    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('monitoring-stations.store') }}">
    @csrf
    <div class="space-y-5">

        {{-- Basic Info --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-100 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Station Information</h3><p class="text-xs text-gray-400">Basic identification details</p></div>
                </div>
            </div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Station Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input @error('name') border-red-400 @enderror" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Station Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" class="form-input font-mono @error('code') border-red-400 @enderror" placeholder="e.g. STN-001" required>
                    @error('code')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Station Type <span class="text-red-500">*</span></label>
                    <select name="station_type" class="form-input @error('station_type') border-red-400 @enderror">
                        @foreach(\App\Models\MonitoringStation::stationTypes() as $k => $v)
                        <option value="{{ $k }}" @selected(old('station_type')===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Center / Branch</label>
                    <select name="center_id" class="form-input">
                        <option value="">— Not linked to a center —</option>
                        @foreach($centers as $c)
                        <option value="{{ $c->id }}" @selected(old('center_id')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Installation Date</label>
                    <input type="date" name="installed_at" value="{{ old('installed_at') }}" class="form-input">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="w-4 h-4 rounded text-cyan-600">
                        <span class="text-sm font-medium text-gray-700">Active / Operational</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Location --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Location</h3><p class="text-xs text-gray-400">Physical address and GPS coordinates</p></div>
                </div>
            </div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-4">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-input" placeholder="Full address of station location">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" class="form-input" placeholder="e.g. 18.5204">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" class="form-input" placeholder="e.g. 73.8567">
                </div>
            </div>
        </div>

        {{-- Pollutants Monitored --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center"><svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Pollutants Monitored</h3><p class="text-xs text-gray-400">Select all parameters this station measures</p></div>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach(\App\Models\MonitoringStation::pollutantOptions() as $k => $label)
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 border-gray-200 cursor-pointer hover:border-teal-300 has-[:checked]:border-teal-400 has-[:checked]:bg-teal-50 transition-all">
                        <input type="checkbox" name="monitored_pollutants[]" value="{{ $k }}"
                               @checked(in_array($k, old('monitored_pollutants', [])))
                               class="w-4 h-4 text-teal-600 rounded">
                        <div>
                            <p class="text-sm font-semibold text-gray-800 uppercase">{{ $k }}</p>
                            <p class="text-[10px] text-gray-400">{{ $label }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                    <div><h3 class="text-sm font-bold text-gray-900">Contact & Notes</h3></div>
                </div>
            </div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" class="form-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" class="form-input">
                </div>
                <div class="sm:col-span-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-input">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('monitoring-stations.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save Station</button>
        </div>
    </div>
</form>
@endsection
