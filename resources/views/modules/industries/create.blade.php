@extends('layouts.app')
@section('title', 'Register Industry')

@section('content')
<div class="page-hero bg-gradient-to-br from-indigo-900 via-purple-900 to-violet-900 mb-6">
    <div class="relative">
        <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-1.5 text-xs text-indigo-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Industries</a>
        <h1 class="text-3xl font-bold text-white">Register New Industry</h1>
        <p class="text-sm text-indigo-200 mt-1 opacity-80">Add industrial facility to pollution compliance tracking</p>
    </div>
</div>

@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200"><ul class="list-disc list-inside text-sm text-red-700 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form method="POST" action="{{ route('industries.store') }}">
    @csrf
    <div class="space-y-5">

        <div class="card">
            <div class="card-header"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center"><svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div><div><h3 class="text-sm font-bold text-gray-900">Industry Details</h3></div></div></div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Industry Name <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name') }}" class="form-input @error('name') border-red-400 @enderror" required>@error('name')<p class="form-error">{{ $message }}</p>@enderror</div>
                <div class="sm:col-span-2">
                    <label class="form-label">Industry Type <span class="text-red-500">*</span></label>
                    <select name="industry_type" class="form-input @error('industry_type') border-red-400 @enderror" required>
                        <option value="">— Select Type —</option>
                        @foreach($types as $k => $v)<option value="{{ $k }}" @selected(old('industry_type')===$k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div class="sm:col-span-2"><label class="form-label">Registration Number</label><input type="text" name="registration_number" value="{{ old('registration_number') }}" class="form-input @error('registration_number') border-red-400 @enderror">@error('registration_number')<p class="form-error">{{ $message }}</p>@enderror</div>
                <div><label class="form-label">GST Number</label><input type="text" name="gst_number" value="{{ old('gst_number') }}" class="form-input"></div>
                <div>
                    <label class="form-label">Center</label>
                    <select name="center_id" class="form-input"><option value="">— None —</option>@foreach($centers as $c)<option value="{{ $c->id }}" @selected(old('center_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
                </div>
                <div class="sm:col-span-4"><label class="form-label">Address <span class="text-red-500">*</span></label><textarea name="address" rows="2" class="form-input @error('address') border-red-400 @enderror" required>{{ old('address') }}</textarea></div>
                <div class="sm:col-span-2"><label class="form-label">Latitude</label><input type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" class="form-input"></div>
                <div class="sm:col-span-2"><label class="form-label">Longitude</label><input type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" class="form-input"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div><div><h3 class="text-sm font-bold text-gray-900">Pollution Consent & Compliance</h3></div></div></div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Consent / NOC Number</label><input type="text" name="consent_number" value="{{ old('consent_number') }}" class="form-input"></div>
                <div><label class="form-label">Issued On</label><input type="date" name="consent_issued_at" value="{{ old('consent_issued_at') }}" class="form-input"></div>
                <div><label class="form-label">Valid Until</label><input type="date" name="consent_valid_until" value="{{ old('consent_valid_until') }}" class="form-input"></div>
                <div class="sm:col-span-2">
                    <label class="form-label">Compliance Status <span class="text-red-500">*</span></label>
                    <select name="compliance_status" class="form-input" required>
                        @foreach($statuses as $k => $v)<option value="{{ $k }}" @selected(old('compliance_status','under_review')===$k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-6 sm:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',true)) class="w-4 h-4 rounded text-indigo-600">
                        <span class="text-sm font-medium text-gray-700">Active / Operational</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Contact Information</h3></div>
            <div class="card-body grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2"><label class="form-label">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person') }}" class="form-input"></div>
                <div><label class="form-label">Phone</label><input type="text" name="contact_phone" value="{{ old('contact_phone') }}" class="form-input"></div>
                <div><label class="form-label">Email</label><input type="email" name="contact_email" value="{{ old('contact_email') }}" class="form-input"></div>
                <div class="sm:col-span-4"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-input">{{ old('notes') }}</textarea></div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('industries.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Register Industry</button>
        </div>
    </div>
</form>
@endsection
