@extends('layouts.app')
@section('title', 'Edit Analyser — ' . $analyser->name)

@section('content')

    <div class="page-hero bg-gradient-to-br from-cyan-600 via-cyan-700 to-teal-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('analysers.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('analysers.index') }}" class="hover:text-white">Analysers</a><span>/</span><span class="text-white font-medium">Edit</span></nav>
                <h1 class="hero-title">{{ $analyser->name }}</h1>
                <p class="hero-subtitle">{{ $analyser->type }} · Serial: {{ $analyser->serial_number }} · {{ $analyser->center?->name }}</p>
            </div>
            @php $status = $analyser->calibration_status; @endphp
            <div class="text-right">
                @if($status === 'overdue')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-400/20 text-red-100 text-xs font-semibold border border-red-400/30">⚠ Overdue</span>
                @elseif($status === 'due-soon')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-400/20 text-amber-100 text-xs font-semibold border border-amber-400/30">⏰ Due Soon</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-400/20 text-green-100 text-xs font-semibold border border-green-400/30">✓ Calibrated</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('analysers.update', $analyser) }}">
                @csrf @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-cyan-100 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Instrument Details</h3></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label class="form-label">Analyser Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" class="form-input" value="{{ old('name', $analyser->name) }}" required>
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Analyser Type <span class="text-red-500">*</span></label>
                                <select name="type" class="form-select" required>
                                    @foreach($types as $k => $v)
                                        <option value="{{ $k }}" {{ old('type', $analyser->type) === $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Serial Number <span class="text-red-500">*</span></label>
                                <input type="text" name="serial_number" class="form-input font-mono" value="{{ old('serial_number', $analyser->serial_number) }}" required>
                                @error('serial_number')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-input" value="{{ old('manufacturer', $analyser->manufacturer) }}">
                            </div>
                            <div>
                                <label class="form-label">Model</label>
                                <input type="text" name="model" class="form-input" value="{{ old('model', $analyser->model) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Location</h3></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Center <span class="text-red-500">*</span></label>
                                <select name="center_id" class="form-select" required>
                                    @foreach($centers as $c)<option value="{{ $c->id }}" {{ old('center_id', $analyser->center_id)==$c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Location within Center</label>
                                <input type="text" name="location" class="form-input" value="{{ old('location', $analyser->location) }}">
                            </div>
                            <div>
                                <label class="form-label">Installation Date</label>
                                <input type="date" name="installation_date" class="form-input" value="{{ old('installation_date', $analyser->installation_date?->format('Y-m-d')) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center"><svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Calibration Schedule</h3></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Calibration Interval <span class="text-red-500">*</span></label>
                                <select name="calibration_interval_days" class="form-select" required>
                                    @foreach($intervals as $days => $label)<option value="{{ $days }}" {{ old('calibration_interval_days', $analyser->calibration_interval_days) == $days ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Last Calibrated On</label>
                                <input type="date" name="last_calibrated_at" class="form-input" value="{{ old('last_calibrated_at', $analyser->last_calibrated_at?->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="toggle-wrap">
                            <div class="toggle-label"><span class="toggle-title">Active</span><span class="toggle-desc">Inactive analysers won't appear in calibration logs</span></div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $analyser->is_active) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-cyan-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-cyan-600"></div>
                            </label>
                        </div>
                        <div>
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3" class="form-textarea">{{ old('notes', $analyser->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary btn-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Save Changes</button>
                    <a href="{{ route('analysers.index') }}" class="btn-secondary btn-lg">Cancel</a>
                    <a href="{{ route('calibrations.create', ['analyser_id' => $analyser->id]) }}" class="btn-success ml-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Log Calibration
                    </a>
                </div>
            </form>
        </div>

        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>Analyser Summary</div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Total Records</span><span class="font-bold text-cyan-700">{{ $analyser->calibration_records_count ?? $analyser->calibrationRecords()->count() }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Last Calibrated</span><span class="text-gray-700">{{ $analyser->last_calibrated_at?->format('d M Y') ?? 'Never' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Next Due</span><span class="{{ $status === 'overdue' ? 'text-red-600 font-semibold' : 'text-gray-700' }}">{{ $analyser->calibration_due_at?->format('d M Y') ?? 'Not set' }}</span></div>
                    @if($analyser->latestCalibration)
                    <div class="flex justify-between"><span class="text-gray-500">Last Result</span><span class="{{ $analyser->latestCalibration->result_badge_class }}">{{ ucfirst($analyser->latestCalibration->result) }}</span></div>
                    @endif
                </div>
            </div>
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>Recent Calibrations</div>
                @php $recent = $analyser->calibrationRecords()->orderByDesc('calibration_date')->take(3)->get(); @endphp
                @forelse($recent as $rec)
                <div class="flex items-center justify-between py-1.5 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-xs font-medium text-gray-700">{{ $rec->calibration_date->format('d M Y') }}</p>
                        <p class="text-[10px] text-gray-400">{{ \App\Models\CalibrationRecord::types()[$rec->calibration_type] ?? $rec->calibration_type }}</p>
                    </div>
                    <span class="{{ $rec->result_badge_class }}">{{ ucfirst($rec->result) }}</span>
                </div>
                @empty
                <p class="text-xs text-gray-400 italic">No calibrations logged yet.</p>
                @endforelse
                @if($recent->count() > 0)
                <a href="{{ route('calibrations.index', ['analyser_id' => $analyser->id]) }}" class="text-xs text-cyan-600 hover:underline mt-2 block">View all records →</a>
                @endif
            </div>
        </div>
    </div>

@endsection
