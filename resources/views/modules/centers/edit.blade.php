@extends('layouts.app')
@section('title', 'Edit Center — ' . $center->name)

@section('content')

    <div class="page-hero-teal">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('centers.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('centers.index') }}" class="hover:text-white">Centers</a><span>/</span><span class="text-white font-medium">Edit Center</span></nav>
                <h1 class="hero-title">{{ $center->name }}</h1>
                <p class="hero-subtitle">Code: <strong>{{ $center->code }}</strong> &nbsp;·&nbsp; Created {{ $center->created_at->format('d M Y') }}</p>
            </div>
            <div>
                @if($center->is_active)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-400/20 text-green-100 text-xs font-semibold border border-green-400/30"><span class="w-2 h-2 rounded-full bg-green-400"></span>Active</span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-400/20 text-red-100 text-xs font-semibold border border-red-400/30"><span class="w-2 h-2 rounded-full bg-red-400"></span>Inactive</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('centers.update', $center) }}">
                @csrf @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-teal-100 flex items-center justify-center"><svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Center Identity</h3><p class="text-xs text-gray-400">Name and unique code</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div>
                            <label for="name" class="form-label">Center Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" class="form-input @error('name') border-red-400 @enderror"
                                   value="{{ old('name', $center->name) }}" required>
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="code" class="form-label">Center Code <span class="text-red-500">*</span></label>
                                <input type="text" id="code" name="code" class="form-input font-mono @error('code') border-red-400 @enderror"
                                       value="{{ old('code', $center->code) }}" maxlength="20" required>
                                <p class="form-hint">Max 20 characters. Auto-uppercased.</p>
                                @error('code')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <div class="toggle-wrap mt-6">
                                    <div class="toggle-label"><span class="toggle-title">Active Status</span><span class="toggle-desc">Inactive centers won't appear in assignments</span></div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $center->is_active) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-teal-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Location Details</h3><p class="text-xs text-gray-400">Physical address</p></div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div>
                            <label for="address" class="form-label">Street Address</label>
                            <textarea id="address" name="address" rows="2" class="form-textarea @error('address') border-red-400 @enderror"
                                      placeholder="Building / Street / Area">{{ old('address', $center->address) }}</textarea>
                            @error('address')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" name="city" class="form-input" value="{{ old('city', $center->city) }}" placeholder="e.g. Mumbai">
                            </div>
                            <div>
                                <label for="state" class="form-label">State</label>
                                <input type="text" id="state" name="state" class="form-input" value="{{ old('state', $center->state) }}" placeholder="e.g. Maharashtra">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                            <div><h3 class="text-sm font-bold text-gray-900">Contact Information</h3><p class="text-xs text-gray-400">Phone and email</p></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" id="phone" name="phone" class="form-input" value="{{ old('phone', $center->phone) }}" placeholder="+91-22-12345678">
                            </div>
                            <div>
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $center->email) }}" placeholder="center@pcc.gov">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Save Changes
                    </button>
                    <a href="{{ route('centers.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>

        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>Center Summary</div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Code</span><code class="text-xs bg-gray-100 px-2 py-0.5 rounded font-mono font-bold text-teal-700">{{ $center->code }}</code></div>
                    <div class="flex justify-between"><span class="text-gray-500">Status</span>@if($center->is_active)<span class="badge-green">Active</span>@else<span class="badge-red">Inactive</span>@endif</div>
                    <div class="flex justify-between"><span class="text-gray-500">Created</span><span class="text-gray-700">{{ $center->created_at->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Updated</span><span class="text-gray-700">{{ $center->updated_at->diffForHumans() }}</span></div>
                </div>
            </div>
            <div class="info-box border-l-4 border-l-indigo-400">
                <div class="info-box-title"><svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Quick Actions</div>
                <a href="{{ route('user-centers.index') }}" class="flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                    View User Assignments →
                </a>
            </div>
        </div>
    </div>

@endsection
