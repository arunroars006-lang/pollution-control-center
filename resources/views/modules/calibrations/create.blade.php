@extends('layouts.app')
@section('title', 'Log Calibration')

@section('content')

    <div class="page-hero bg-gradient-to-br from-violet-600 via-violet-700 to-indigo-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('calibrations.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('calibrations.index') }}" class="hover:text-white">Calibrations</a><span>/</span><span class="text-white font-medium">Log New</span></nav>
                <h1 class="hero-title">Log Calibration Activity</h1>
                <p class="hero-subtitle">Record the calibration result, readings, and next due date for this analyser.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="calibrationForm()">
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('calibrations.store') }}">
                @csrf

                {{-- Analyser & Date --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-violet-100 flex items-center justify-center"><svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Analyser & Calibration Details</h3><p class="text-xs text-gray-400">Select the analyser and calibration type</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Analyser <span class="text-red-500">*</span></label>
                                <select name="analyser_id" x-model="analyser_id"
                                        class="form-select @error('analyser_id') border-red-400 @enderror" required>
                                    <option value="">— Select analyser —</option>
                                    @foreach($analysers as $a)
                                        <option value="{{ $a->id }}"
                                                data-type="{{ $a->type }}"
                                                data-center="{{ $a->center?->name }}"
                                                data-serial="{{ $a->serial_number }}"
                                                {{ old('analyser_id', $selected) == $a->id ? 'selected' : '' }}>
                                            {{ $a->name }} ({{ $a->type }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('analyser_id')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Calibration Date <span class="text-red-500">*</span></label>
                                <input type="date" name="calibration_date"
                                       class="form-input @error('calibration_date') border-red-400 @enderror"
                                       value="{{ old('calibration_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                                @error('calibration_date')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Calibration Type <span class="text-red-500">*</span></label>
                                <select name="calibration_type" class="form-select @error('calibration_type') border-red-400 @enderror" required>
                                    <option value="">— Select type —</option>
                                    @foreach($types as $k => $v)
                                        <option value="{{ $k }}" {{ old('calibration_type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                                @error('calibration_type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Technician Name</label>
                                <input type="text" name="technician_name" class="form-input"
                                       value="{{ old('technician_name') }}" placeholder="Name of calibrating technician">
                            </div>
                            <div>
                                <label class="form-label">Reference Gas / Standard</label>
                                <input type="text" name="reference_gas" class="form-input"
                                       value="{{ old('reference_gas') }}" placeholder="e.g. CO 100ppm in N2, Cert. No. RG-2024">
                            </div>
                            <div>
                                <label class="form-label">Certificate Number</label>
                                <input type="text" name="certificate_number" class="form-input font-mono"
                                       value="{{ old('certificate_number') }}" placeholder="e.g. CAL-2024-001">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Readings --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-cyan-100 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Measurement Readings</h3><p class="text-xs text-gray-400">Before/after values, expected value, and tolerance</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">Reading Before</label>
                                <input type="number" step="0.0001" name="reading_before" x-model="reading_before"
                                       class="form-input" value="{{ old('reading_before') }}" placeholder="0.00">
                            </div>
                            <div>
                                <label class="form-label">Reading After</label>
                                <input type="number" step="0.0001" name="reading_after" x-model="reading_after"
                                       class="form-input" value="{{ old('reading_after') }}" placeholder="0.00">
                            </div>
                            <div>
                                <label class="form-label">Expected Value</label>
                                <input type="number" step="0.0001" name="expected_value" x-model="expected_value"
                                       class="form-input" value="{{ old('expected_value') }}" placeholder="0.00">
                            </div>
                            <div>
                                <label class="form-label">Tolerance Limit (%)</label>
                                <input type="number" step="0.01" name="tolerance_limit"
                                       class="form-input" value="{{ old('tolerance_limit') }}" placeholder="e.g. 2.00">
                            </div>
                        </div>

                        {{-- Live drift preview --}}
                        <div x-show="drift !== null" x-transition class="p-4 rounded-xl border-2 flex items-center gap-3"
                             :class="driftOk ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                                 :class="driftOk ? 'bg-green-100' : 'bg-red-100'">
                                <svg class="w-5 h-5" :class="driftOk ? 'text-green-600' : 'text-red-600'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold" :class="driftOk ? 'text-green-700' : 'text-red-700'">
                                    Drift: <span x-text="drift + '%'"></span>
                                    <span x-show="driftOk"> ✓ Within tolerance</span>
                                    <span x-show="!driftOk"> ✗ Exceeds tolerance</span>
                                </p>
                                <p class="text-xs" :class="driftOk ? 'text-green-500' : 'text-red-500'">
                                    Based on: After reading <span x-text="reading_after"></span> vs expected <span x-text="expected_value"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Result & Next Due --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Result & Scheduling</h3><p class="text-xs text-gray-400">Overall calibration outcome and next due date</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div>
                            <label class="form-label">Calibration Result <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-3">
                                @foreach(['pass' => ['bg-green-50 border-green-300 text-green-800', 'bg-green-500'], 'fail' => ['bg-red-50 border-red-300 text-red-800', 'bg-red-500'], 'conditional' => ['bg-amber-50 border-amber-300 text-amber-800', 'bg-amber-500']] as $val => [$cls, $dot])
                                <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all hover:shadow-sm"
                                       :class="result === '{{ $val }}' ? '{{ $cls }}' : 'border-gray-200 hover:border-gray-300'">
                                    <input type="radio" name="result" value="{{ $val }}" x-model="result"
                                           {{ old('result', 'pass') === $val ? 'checked' : '' }} class="sr-only">
                                    <span class="w-3 h-3 rounded-full {{ $dot }}"></span>
                                    <span class="text-sm font-semibold capitalize">{{ $val === 'conditional' ? 'Conditional' : ucfirst($val) }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('result')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Next Due Date</label>
                                <input type="date" name="next_due_date" class="form-input"
                                       value="{{ old('next_due_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                <p class="form-hint">If blank, auto-calculated from analyser interval.</p>
                            </div>
                            <div>
                                <label class="form-label">Remarks</label>
                                <textarea name="remarks" rows="3" class="form-textarea" placeholder="Any observations, issues, or notes...">{{ old('remarks') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary btn-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Save Calibration Record
                    </button>
                    <a href="{{ route('calibrations.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box border-l-4 border-l-violet-400">
                <div class="info-box-title"><svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Calibration Types</div>
                @foreach(\App\Models\CalibrationRecord::types() as $k => $v)
                <div class="flex items-start gap-2 py-1 border-b border-gray-100 last:border-0">
                    <code class="text-[10px] bg-violet-50 border border-violet-200 text-violet-700 px-1.5 py-0.5 rounded font-bold mt-0.5 whitespace-nowrap">{{ $k }}</code>
                    <span class="text-xs text-gray-500">{{ $v }}</span>
                </div>
                @endforeach
            </div>
            <div class="info-box border-l-4 border-l-green-400">
                <div class="info-box-title text-green-700"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Result Guidelines</div>
                <div class="space-y-2 text-xs text-gray-500">
                    <div class="flex gap-2"><span class="w-2 h-2 rounded-full bg-green-500 mt-1 flex-shrink-0"></span><p><strong class="text-green-700">Pass</strong> — All readings within tolerance. Analyser is accurate.</p></div>
                    <div class="flex gap-2"><span class="w-2 h-2 rounded-full bg-amber-500 mt-1 flex-shrink-0"></span><p><strong class="text-amber-700">Conditional</strong> — Minor deviation noted. Requires recheck soon.</p></div>
                    <div class="flex gap-2"><span class="w-2 h-2 rounded-full bg-red-500 mt-1 flex-shrink-0"></span><p><strong class="text-red-700">Fail</strong> — Analyser out of tolerance. Must be repaired/replaced before use.</p></div>
                </div>
            </div>
        </div>
    </div>

<script>
function calibrationForm() {
    return {
        analyser_id: '{{ old('analyser_id', $selected) }}',
        result: '{{ old('result', 'pass') }}',
        reading_before: {{ old('reading_before', 'null') }},
        reading_after: {{ old('reading_after', 'null') }},
        expected_value: {{ old('expected_value', 'null') }},
        tolerance_limit: {{ old('tolerance_limit', 2) }},
        get drift() {
            if (this.expected_value && this.reading_after !== null && this.expected_value !== 0) {
                return Math.abs(((this.reading_after - this.expected_value) / this.expected_value) * 100).toFixed(2);
            }
            return null;
        },
        get driftOk() {
            if (this.drift === null) return true;
            return parseFloat(this.drift) <= parseFloat(this.tolerance_limit || 2);
        }
    };
}
</script>
@endsection
