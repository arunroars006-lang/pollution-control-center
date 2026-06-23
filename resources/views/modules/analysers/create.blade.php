@extends('layouts.app')
@section('title', 'Add New Analyser')

@section('content')

    <div class="page-hero bg-gradient-to-br from-cyan-600 via-cyan-700 to-teal-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('analysers.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('analysers.index') }}" class="hover:text-white">Analysers</a><span>/</span><span class="text-white font-medium">Add New</span></nav>
                <h1 class="hero-title">Register New Analyser</h1>
                <p class="hero-subtitle">Add an instrument to the inventory and set its calibration schedule.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('analysers.store') }}">
                @csrf

                {{-- Identity --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-cyan-100 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Instrument Details</h3><p class="text-xs text-gray-400">Analyser identification and type</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label class="form-label">Analyser Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" class="form-input @error('name') border-red-400 @enderror"
                                       value="{{ old('name') }}" placeholder="e.g. Main Stack CO Analyser" required>
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Analyser Type <span class="text-red-500">*</span></label>
                                <select name="type" class="form-select @error('type') border-red-400 @enderror" required>
                                    <option value="">— Select type —</option>
                                    @foreach($types as $k => $v)
                                        <option value="{{ $k }}" {{ old('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                                @error('type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Serial Number <span class="text-red-500">*</span></label>
                                <input type="text" name="serial_number" class="form-input font-mono @error('serial_number') border-red-400 @enderror"
                                       value="{{ old('serial_number') }}" placeholder="e.g. SN-2024-001" required>
                                <p class="form-hint">Auto-uppercased. Must be unique.</p>
                                @error('serial_number')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-input" value="{{ old('manufacturer') }}" placeholder="e.g. Horiba, Thermo Fisher">
                            </div>
                            <div>
                                <label class="form-label">Model</label>
                                <input type="text" name="model" class="form-input" value="{{ old('model') }}" placeholder="e.g. APMA-370">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Location --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Location & Center</h3><p class="text-xs text-gray-400">Where this analyser is installed</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Center / Branch <span class="text-red-500">*</span></label>
                                <select name="center_id" class="form-select @error('center_id') border-red-400 @enderror" required>
                                    <option value="">— Select center —</option>
                                    @foreach($centers as $c)<option value="{{ $c->id }}" {{ old('center_id')==$c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                                </select>
                                @error('center_id')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Location within Center</label>
                                <input type="text" name="location" class="form-input" value="{{ old('location') }}" placeholder="e.g. Stack 1, Lab Room 3">
                            </div>
                            <div>
                                <label class="form-label">Installation Date</label>
                                <input type="date" name="installation_date" class="form-input" value="{{ old('installation_date') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Calibration schedule --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center"><svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Calibration Schedule</h3><p class="text-xs text-gray-400">Set calibration frequency and initial state</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Calibration Interval <span class="text-red-500">*</span></label>
                                <select name="calibration_interval_days" class="form-select" required>
                                    @foreach($intervals as $days => $label)
                                        <option value="{{ $days }}" {{ old('calibration_interval_days', 90) == $days ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Last Calibrated On</label>
                                <input type="date" name="last_calibrated_at" class="form-input" value="{{ old('last_calibrated_at') }}">
                                <p class="form-hint">Next due date auto-calculated from this.</p>
                            </div>
                        </div>
                        <div class="toggle-wrap">
                            <div class="toggle-label"><span class="toggle-title">Active Status</span><span class="toggle-desc">Inactive analysers won't appear in calibration logs</span></div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active','1') ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-cyan-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-cyan-600"></div>
                            </label>
                        </div>
                        <div>
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3" class="form-textarea" placeholder="Any additional information about this analyser...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Register Analyser
                    </button>
                    <a href="{{ route('analysers.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Analyser Types</div>
                <div class="space-y-1.5">
                    @foreach($types as $k => $v)
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-cyan-50 border border-cyan-200 text-cyan-700 text-[10px] font-bold font-mono">{{ $k }}</span>
                        <span class="text-xs text-gray-500">{{ explode(' — ', $v)[1] ?? $v }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="info-box border-l-4 border-l-amber-400">
                <div class="info-box-title text-amber-700"><svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Calibration Intervals</div>
                <ul class="text-xs text-gray-500 space-y-1.5">
                    <li><strong>30 days</strong> — High-precision, continuous monitoring</li>
                    <li><strong>90 days</strong> — Standard CEMS requirement</li>
                    <li><strong>180 days</strong> — Semi-annual review instruments</li>
                    <li><strong>365 days</strong> — Annual audit instruments</li>
                </ul>
            </div>
        </div>
    </div>

@endsection
