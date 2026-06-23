@extends('layouts.app')
@section('title', 'Edit Station — '.$monitoringStation->name)

@section('content')
<div class="page-hero bg-gradient-to-br from-cyan-900 via-teal-900 to-emerald-900 mb-6">
    <div class="relative">
        <a href="{{ route('monitoring-stations.index') }}" class="inline-flex items-center gap-1.5 text-xs text-cyan-300 hover:text-white mb-3 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Stations
        </a>
        <h1 class="text-3xl font-bold text-white">Edit: {{ $monitoringStation->name }}</h1>
        <p class="text-sm text-cyan-200 mt-1 opacity-80">Code: {{ $monitoringStation->code }}</p>
    </div>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200">
    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('monitoring-stations.update', $monitoringStation) }}">
    @csrf @method('PUT')
    <div class="space-y-5">
        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Station Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $monitoringStation->name) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $monitoringStation->code) }}" class="form-input font-mono" required>
                </div>
                <div>
                    <label class="form-label">Type <span class="text-red-500">*</span></label>
                    <select name="station_type" class="form-input">
                        @foreach(\App\Models\MonitoringStation::stationTypes() as $k => $v)
                        <option value="{{ $k }}" @selected(old('station_type',$monitoringStation->station_type)===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Center</label>
                    <select name="center_id" class="form-input">
                        <option value="">— None —</option>
                        @foreach($centers as $c)
                        <option value="{{ $c->id }}" @selected(old('center_id',$monitoringStation->center_id)==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="form-label">Installation Date</label><input type="date" name="installed_at" value="{{ old('installed_at',$monitoringStation->installed_at?->format('Y-m-d')) }}" class="form-input"></div>
                <div class="flex items-center gap-3 pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$monitoringStation->is_active)) class="w-4 h-4 rounded text-cyan-600">
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
                <div class="sm:col-span-4"><label class="form-label">Address</label><input type="text" name="address" value="{{ old('address',$monitoringStation->address) }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Latitude</label><input type="number" step="0.0000001" name="latitude" value="{{ old('latitude',$monitoringStation->latitude) }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Longitude</label><input type="number" step="0.0000001" name="longitude" value="{{ old('longitude',$monitoringStation->longitude) }}" class="form-input"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Pollutants Monitored</h3></div>
            <div class="card-body">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach(\App\Models\MonitoringStation::pollutantOptions() as $k => $label)
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 border-gray-200 cursor-pointer hover:border-teal-300 has-[:checked]:border-teal-400 has-[:checked]:bg-teal-50 transition-all">
                        <input type="checkbox" name="monitored_pollutants[]" value="{{ $k }}"
                               @checked(in_array($k, old('monitored_pollutants', $monitoringStation->monitored_pollutants ?? [])))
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

        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person',$monitoringStation->contact_person) }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Contact Phone</label><input type="text" name="contact_phone" value="{{ old('contact_phone',$monitoringStation->contact_phone) }}" class="form-input"></div>
                <div class="sm:col-span-4"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-input">{{ old('notes',$monitoringStation->notes) }}</textarea></div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('monitoring-stations.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Station</button>
        </div>
    </div>
</form>
@endsection
