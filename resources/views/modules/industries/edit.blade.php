@extends('layouts.app')
@section('title', 'Edit Industry — '.$industry->name)

@section('content')
<div class="page-hero bg-gradient-to-br from-indigo-900 via-purple-900 to-violet-900 mb-6">
    <div class="relative">
        <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-1.5 text-xs text-indigo-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
        <h1 class="text-3xl font-bold text-white">Edit: {{ $industry->name }}</h1>
    </div>
</div>

@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200"><ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form method="POST" action="{{ route('industries.update', $industry) }}">
    @csrf @method('PUT')
    <div class="space-y-5">
        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Name <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name',$industry->name) }}" class="form-input" required></div>
                <div class="sm:col-span-2"><label class="form-label">Type <span class="text-red-500">*</span></label><select name="industry_type" class="form-input" required>@foreach($types as $k => $v)<option value="{{ $k }}" @selected(old('industry_type',$industry->industry_type)===$k)>{{ $v }}</option>@endforeach</select></div>
                <div class="sm:col-span-2"><label class="form-label">Registration No.</label><input type="text" name="registration_number" value="{{ old('registration_number',$industry->registration_number) }}" class="form-input"></div>
                <div><label class="form-label">GST Number</label><input type="text" name="gst_number" value="{{ old('gst_number',$industry->gst_number) }}" class="form-input"></div>
                <div><label class="form-label">Center</label><select name="center_id" class="form-input"><option value="">— None —</option>@foreach($centers as $c)<option value="{{ $c->id }}" @selected(old('center_id',$industry->center_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="sm:col-span-4"><label class="form-label">Address <span class="text-red-500">*</span></label><textarea name="address" rows="2" class="form-input" required>{{ old('address',$industry->address) }}</textarea></div>
                <div class="sm:col-span-2"><label class="form-label">Latitude</label><input type="number" step="0.0000001" name="latitude" value="{{ old('latitude',$industry->latitude) }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Longitude</label><input type="number" step="0.0000001" name="longitude" value="{{ old('longitude',$industry->longitude) }}" class="form-input"></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Consent Number</label><input type="text" name="consent_number" value="{{ old('consent_number',$industry->consent_number) }}" class="form-input"></div>
                <div><label class="form-label">Issued On</label><input type="date" name="consent_issued_at" value="{{ old('consent_issued_at',$industry->consent_issued_at?->format('Y-m-d')) }}" class="form-input"></div>
                <div><label class="form-label">Valid Until</label><input type="date" name="consent_valid_until" value="{{ old('consent_valid_until',$industry->consent_valid_until?->format('Y-m-d')) }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Compliance Status <span class="text-red-500">*</span></label><select name="compliance_status" class="form-input" required>@foreach($statuses as $k => $v)<option value="{{ $k }}" @selected(old('compliance_status',$industry->compliance_status)===$k)>{{ $v }}</option>@endforeach</select></div>
                <div class="flex items-center gap-3 pt-6"><label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$industry->is_active)) class="w-4 h-4 rounded text-indigo-600"><span class="text-sm font-medium text-gray-700">Active</span></label></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person',$industry->contact_person) }}" class="form-input"></div>
                <div><label class="form-label">Phone</label><input type="text" name="contact_phone" value="{{ old('contact_phone',$industry->contact_phone) }}" class="form-input"></div>
                <div><label class="form-label">Email</label><input type="email" name="contact_email" value="{{ old('contact_email',$industry->contact_email) }}" class="form-input"></div>
                <div class="sm:col-span-4"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-input">{{ old('notes',$industry->notes) }}</textarea></div>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('industries.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Industry</button>
        </div>
    </div>
</form>
@endsection
