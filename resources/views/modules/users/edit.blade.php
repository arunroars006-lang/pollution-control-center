@extends('layouts.app')
@section('title', 'Edit User — ' . $user->name)

@section('content')
<div x-data="userEditForm()">

    {{-- Hero Header --}}
    <div class="page-hero-blue">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="20" r="120" fill="white"/><circle cx="50" cy="180" r="80" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('users.index') }}" class="btn-ghost btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
            <div class="flex items-center gap-4 flex-1">
                <div class="avatar-lg bg-white/20">
                    {{ strtoupper(substr($user->name,0,1)) }}{{ strtoupper(substr(strstr($user->name,' '),1,1)) }}
                </div>
                <div>
                    <nav class="hero-breadcrumb"><a href="{{ route('users.index') }}" class="hover:text-white">Users</a><span>/</span><span class="text-white font-medium">Edit User</span></nav>
                    <h1 class="hero-title">{{ $user->name }}</h1>
                    <p class="hero-subtitle">{{ $user->email }} &nbsp;·&nbsp; Joined {{ $user->created_at->format('d M Y') }}</p>
                </div>
                <div class="ml-auto">
                    @if($user->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-400/20 text-green-100 text-xs font-semibold border border-green-400/30">
                            <span class="w-2 h-2 rounded-full bg-green-400"></span>Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-400/20 text-red-100 text-xs font-semibold border border-red-400/30">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>Inactive
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(!$user->is_active)
        <div class="mb-5 flex items-center gap-3 rounded-xl bg-amber-50 border border-amber-200 px-5 py-3.5 text-sm text-amber-800">
            <svg class="w-5 h-5 flex-shrink-0 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            This account is <strong class="mx-1">inactive</strong>. The user cannot log in until reactivated.
        </div>
    @endif

    {{-- 2-Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form (2/3) --}}
        <div class="lg:col-span-2 space-y-5">
            <form action="{{ route('users.update', $user) }}" method="POST" @submit="submitting = true" novalidate>
                @csrf @method('PUT')

                {{-- Personal Information --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Personal Information</h3>
                                <p class="text-xs text-gray-400">Update user identity details</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label class="form-label" for="name">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name"
                                       class="form-input @error('name') border-red-400 @enderror"
                                       value="{{ old('name', $user->name) }}" placeholder="e.g. Arun Kumar">
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="email">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email"
                                       class="form-input @error('email') border-red-400 @enderror"
                                       value="{{ old('email', $user->email) }}" placeholder="user@pcc.gov">
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="phone">Phone <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                                <input type="tel" id="phone" name="phone"
                                       class="form-input @error('phone') border-red-400 @enderror"
                                       value="{{ old('phone', $user->phone) }}" placeholder="+91-XXXXXXXXXX">
                                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Role --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Role & Access Level</h3>
                                <p class="text-xs text-gray-400">Current: <span class="font-semibold text-purple-600">{{ ucwords(str_replace('-',' ',$user->roles->first()?->name ?? 'None')) }}</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <label class="form-label" for="role">Assign Role <span class="text-red-500">*</span></label>
                        <select id="role" name="role" x-model="selectedRole"
                                class="form-select @error('role') border-red-400 @enderror">
                            <option value="">— Select a role —</option>
                            @foreach($roles as $value => $label)
                                <option value="{{ $value }}" {{ old('role', $user->roles->first()?->name) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('role')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Reset Password --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Reset Password</h3>
                                <p class="text-xs text-gray-400">Leave blank to keep the current password</p>
                            </div>
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" x-model="changePassword" class="w-4 h-4 rounded text-blue-600">
                            <span class="text-xs font-medium text-gray-600">Change password</span>
                        </label>
                    </div>
                    <div x-show="changePassword" class="card-body space-y-5" style="display:none;">
                        <div>
                            <label class="form-label">New Password</label>
                            <div class="relative">
                                <input :type="showPassword?'text':'password'" id="password" name="password" x-model="password"
                                       class="form-input pr-12 @error('password') border-red-400 @enderror"
                                       placeholder="Minimum 8 characters">
                                <button type="button" @click="showPassword=!showPassword" class="absolute inset-y-0 right-0 px-4 text-gray-400 hover:text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            @error('password')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Confirm New Password</label>
                            <input :type="showPassword?'text':'password'" id="password_confirmation" name="password_confirmation"
                                   x-model="passwordConfirm" class="form-input" placeholder="Re-enter new password">
                            <p x-show="passwordConfirm.length>0 && password!==passwordConfirm" class="form-error">Passwords do not match.</p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg" :disabled="submitting">
                        <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <svg x-show="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="submitting?'Saving...':'Save Changes'"></span>
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-secondary btn-lg">Cancel</a>
                    <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="ml-auto"
                          @submit.prevent="confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?') && $el.submit()">
                        @csrf @method('PATCH')
                        <button type="submit" class="{{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                            {{ $user->is_active ? 'Deactivate' : 'Activate' }} User
                        </button>
                    </form>
                </div>
            </form>

            {{-- Danger Zone --}}
            <div class="card border border-red-200">
                <div class="card-header bg-red-50/50">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <h3 class="text-sm font-bold text-red-700">Danger Zone</h3>
                    </div>
                </div>
                <div class="card-body flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Delete this user account</p>
                        <p class="text-xs text-gray-500 mt-0.5">This action is permanent and cannot be undone.</p>
                    </div>
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                          @submit.prevent="confirm('Permanently delete {{ addslashes($user->name) }}?') && $el.submit()">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Account Summary
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">User ID</span>
                        <span class="font-mono text-xs text-gray-700">{{ substr($user->public_id, 0, 8) }}…</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        @if($user->is_active)<span class="badge-green">Active</span>@else<span class="badge-red">Inactive</span>@endif
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Current Role</span>
                        <span class="font-semibold text-gray-800">{{ ucwords(str_replace('-',' ',$user->roles->first()?->name ?? 'None')) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Joined</span>
                        <span class="text-gray-700">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Last Updated</span>
                        <span class="text-gray-700">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="info-box border-l-4 border-l-blue-400">
                <div class="info-box-title">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Quick Actions
                </div>
                <div class="space-y-2">
                    <a href="{{ route('user-centers.edit', $user) }}" class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Manage Center Assignments
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function userEditForm() {
    return {
        selectedRole: '{{ $user->roles->first()?->name ?? '' }}',
        changePassword: false, password: '', passwordConfirm: '',
        showPassword: false, submitting: false,
    };
}
</script>
@endsection
