@extends('layouts.app')
@section('title', 'New Inspection')

@section('content')
<div class="page-hero bg-gradient-to-br from-violet-900 via-purple-900 to-fuchsia-900 mb-6">
    <div class="relative">
        <a href="{{ route('inspections.index') }}" class="inline-flex items-center gap-1.5 text-xs text-violet-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Inspections</a>
        <h1 class="text-3xl font-bold text-white">New Inspection Report</h1>
        <p class="text-sm text-violet-200 mt-1 opacity-80">Record findings from an industrial site inspection</p>
    </div>
</div>

@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200"><ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form method="POST" action="{{ route('inspections.store') }}" x-data="{ followUp: {{ old('follow_up_required') ? 'true' : 'false' }} }">
    @csrf
    <div class="space-y-5">
        <div class="card">
            <div class="card-header"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-violet-100 flex items-center justify-center"><svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div><div><h3 class="text-sm font-bold text-gray-900">Inspection Details</h3></div></div></div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Industry <span class="text-red-500">*</span></label>
                    <select name="industry_id" class="form-input @error('industry_id') border-red-400 @enderror" required>
                        <option value="">— Select Industry —</option>
                        @foreach($industries as $i)<option value="{{ $i->id }}" @selected(old('industry_id', $selected)==$i->id)>{{ $i->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Inspection Date <span class="text-red-500">*</span></label>
                    <input type="date" name="inspection_date" value="{{ old('inspection_date', today()->format('Y-m-d')) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Inspection Type <span class="text-red-500">*</span></label>
                    <select name="inspection_type" class="form-input" required>
                        @foreach($types as $k => $v)<option value="{{ $k }}" @selected(old('inspection_type')===$k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="form-input" required>
                        @foreach(['scheduled'=>'Scheduled','in_progress'=>'In Progress','completed'=>'Completed','cancelled'=>'Cancelled'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('status','completed')===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Compliance Status <span class="text-red-500">*</span></label>
                    <select name="compliance_status" class="form-input" required>
                        @foreach(\App\Models\Inspection::complianceStatuses() as $k => $v)
                        <option value="{{ $k }}" @selected(old('compliance_status')===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Report Number</label>
                    <input type="text" name="report_number" value="{{ old('report_number') }}" class="form-input font-mono @error('report_number') border-red-400 @enderror" placeholder="Auto-generated if blank">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Findings & Violations</h3></div>
            <div class="card-body space-y-4">
                <div>
                    <label class="form-label">Findings / Observations</label>
                    <textarea name="findings" rows="4" class="form-input" placeholder="Detailed findings from the inspection…">{{ old('findings') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Violations Noted</label>
                    <textarea name="violations" rows="3" class="form-input" placeholder="List any compliance violations observed…">{{ old('violations') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Action Required</label>
                    <textarea name="action_required" rows="3" class="form-input" placeholder="Actions the industry must take…">{{ old('action_required') }}</textarea>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Action Deadline</label>
                        <input type="date" name="action_deadline" value="{{ old('action_deadline') }}" class="form-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Follow-Up</h3></div>
            <div class="card-body space-y-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="follow_up_required" value="1" x-model="followUp" @checked(old('follow_up_required')) class="w-4 h-4 rounded text-violet-600">
                    <span class="text-sm font-medium text-gray-700">Follow-up inspection required</span>
                </label>
                <div x-show="followUp" x-transition>
                    <label class="form-label">Follow-Up Date</label>
                    <input type="date" name="follow_up_date" value="{{ old('follow_up_date') }}" class="form-input w-48">
                </div>
                <div>
                    <label class="form-label">Additional Notes</label>
                    <textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('inspections.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save Inspection Report</button>
        </div>
    </div>
</form>
@endsection
