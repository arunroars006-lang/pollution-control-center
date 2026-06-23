@extends('layouts.app')
@section('title', 'Edit Inspection')

@section('content')
<div class="page-hero bg-gradient-to-br from-violet-900 via-purple-900 to-fuchsia-900 mb-6">
    <div class="relative">
        <a href="{{ route('inspections.show', $inspection) }}" class="inline-flex items-center gap-1.5 text-xs text-violet-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
        <h1 class="text-3xl font-bold text-white">Edit Inspection</h1>
        <p class="text-sm text-violet-200 mt-1 opacity-80">{{ $inspection->industry?->name }} · {{ $inspection->inspection_date->format('d M Y') }}</p>
    </div>
</div>

@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200"><ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form method="POST" action="{{ route('inspections.update', $inspection) }}" x-data="{ followUp: {{ old('follow_up_required', $inspection->follow_up_required) ? 'true' : 'false' }} }">
    @csrf @method('PUT')
    <div class="space-y-5">
        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Industry <span class="text-red-500">*</span></label><select name="industry_id" class="form-input" required>@foreach($industries as $i)<option value="{{ $i->id }}" @selected(old('industry_id',$inspection->industry_id)==$i->id)>{{ $i->name }}</option>@endforeach</select></div>
                <div><label class="form-label">Date <span class="text-red-500">*</span></label><input type="date" name="inspection_date" value="{{ old('inspection_date',$inspection->inspection_date->format('Y-m-d')) }}" class="form-input" required></div>
                <div><label class="form-label">Type <span class="text-red-500">*</span></label><select name="inspection_type" class="form-input" required>@foreach($types as $k => $v)<option value="{{ $k }}" @selected(old('inspection_type',$inspection->inspection_type)===$k)>{{ $v }}</option>@endforeach</select></div>
                <div><label class="form-label">Status <span class="text-red-500">*</span></label><select name="status" class="form-input" required>@foreach(['scheduled'=>'Scheduled','in_progress'=>'In Progress','completed'=>'Completed','cancelled'=>'Cancelled'] as $k => $v)<option value="{{ $k }}" @selected(old('status',$inspection->status)===$k)>{{ $v }}</option>@endforeach</select></div>
                <div><label class="form-label">Compliance <span class="text-red-500">*</span></label><select name="compliance_status" class="form-input" required>@foreach(\App\Models\Inspection::complianceStatuses() as $k => $v)<option value="{{ $k }}" @selected(old('compliance_status',$inspection->compliance_status)===$k)>{{ $v }}</option>@endforeach</select></div>
                <div class="sm:col-span-2"><label class="form-label">Report No.</label><input type="text" name="report_number" value="{{ old('report_number',$inspection->report_number) }}" class="form-input font-mono"></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body space-y-4">
                <div><label class="form-label">Findings</label><textarea name="findings" rows="4" class="form-input">{{ old('findings',$inspection->findings) }}</textarea></div>
                <div><label class="form-label">Violations</label><textarea name="violations" rows="3" class="form-input">{{ old('violations',$inspection->violations) }}</textarea></div>
                <div><label class="form-label">Action Required</label><textarea name="action_required" rows="3" class="form-input">{{ old('action_required',$inspection->action_required) }}</textarea></div>
                <div class="grid grid-cols-2 gap-4"><div><label class="form-label">Action Deadline</label><input type="date" name="action_deadline" value="{{ old('action_deadline',$inspection->action_deadline?->format('Y-m-d')) }}" class="form-input"></div></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body space-y-3">
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="follow_up_required" value="1" x-model="followUp" @checked(old('follow_up_required',$inspection->follow_up_required)) class="w-4 h-4 rounded text-violet-600"><span class="text-sm font-medium text-gray-700">Follow-up required</span></label>
                <div x-show="followUp" x-transition><label class="form-label">Follow-Up Date</label><input type="date" name="follow_up_date" value="{{ old('follow_up_date',$inspection->follow_up_date?->format('Y-m-d')) }}" class="form-input w-48"></div>
                <div><label class="form-label">Notes</label><textarea name="notes" rows="2" class="form-input">{{ old('notes',$inspection->notes) }}</textarea></div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('inspections.show', $inspection) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Inspection</button>
        </div>
    </div>
</form>
@endsection
