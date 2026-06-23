@extends('layouts.app')
@section('title', 'Raise Alert')

@section('content')
<div class="page-hero bg-gradient-to-br from-red-900 via-orange-900 to-amber-900 mb-6">
    <div class="relative">
        <a href="{{ route('alerts.index') }}" class="inline-flex items-center gap-1.5 text-xs text-red-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Alerts</a>
        <h1 class="text-3xl font-bold text-white">Raise Manual Alert</h1>
        <p class="text-sm text-red-200 mt-1 opacity-80">Create an alert for equipment faults, maintenance or manual observations</p>
    </div>
</div>

@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200"><ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form method="POST" action="{{ route('alerts.store') }}">
    @csrf
    <div class="card">
        <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <label class="form-label">Alert Type <span class="text-red-500">*</span></label>
                <select name="alert_type" class="form-input" required>
                    @foreach($types as $k => $v)<option value="{{ $k }}" @selected(old('alert_type')===$k)>{{ $v }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Severity <span class="text-red-500">*</span></label>
                <select name="severity" class="form-input" required>
                    @foreach(['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'] as $k => $v)
                    <option value="{{ $k }}" @selected(old('severity')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Pollutant (if applicable)</label>
                <input type="text" name="pollutant" value="{{ old('pollutant') }}" class="form-input uppercase" placeholder="pm25, aqi…">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Linked Station</label>
                <select name="station_id" class="form-input">
                    <option value="">— None —</option>
                    @foreach($stations as $s)<option value="{{ $s->id }}" @selected(old('station_id')==$s->id)>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Linked Industry</label>
                <select name="industry_id" class="form-input">
                    <option value="">— None —</option>
                    @foreach($industries as $i)<option value="{{ $i->id }}" @selected(old('industry_id')==$i->id)>{{ $i->name }}</option>@endforeach
                </select>
            </div>
            <div><label class="form-label">Measured Value</label><input type="number" step="0.01" name="measured_value" value="{{ old('measured_value') }}" class="form-input"></div>
            <div><label class="form-label">Threshold Value</label><input type="number" step="0.01" name="threshold_value" value="{{ old('threshold_value') }}" class="form-input"></div>
            <div class="sm:col-span-4">
                <label class="form-label">Message <span class="text-red-500">*</span></label>
                <textarea name="message" rows="3" class="form-input @error('message') border-red-400 @enderror" required>{{ old('message') }}</textarea>
                @error('message')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>
    <div class="flex justify-end gap-3 mt-4">
        <a href="{{ route('alerts.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700">Raise Alert</button>
    </div>
</form>
@endsection
