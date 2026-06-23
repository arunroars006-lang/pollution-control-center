@extends('layouts.app')
@section('title', 'Add New User')

@section('content')
<div x-data="userForm()">

    {{-- Hero Header --}}
    <div class="page-hero-blue">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="20" r="120" fill="white"/><circle cx="50" cy="180" r="80" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('users.index') }}" class="btn-ghost btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
            <div>
                <nav class="hero-breadcrumb">
                    <a href="{{ route('users.index') }}" class="hover:text-white">Users</a><span>/</span><span class="text-white font-medium">Add New User</span>
                </nav>
                <h1 class="hero-title">Create New User Account</h1>
                <p class="hero-subtitle">Fill in the details below to register a new system user.</p>
            </div>
        </div>
    </div>

    {{-- 2-Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form (2/3) --}}
        <div class="lg:col-span-2 space-y-5">
            <form action="{{ route('users.store') }}" method="POST" @submit="submitting = true" novalidate>
                @csrf

                {{-- Personal Information --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Personal Information</h3>
                                <p class="text-xs text-gray-400">Basic user identity details</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">

                        {{-- Live avatar preview --}}
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 border border-gray-200">
                            <div class="avatar-xl" :style="`background:${avatarColor}`">
                                <span x-text="initials">?</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900" x-text="name || 'Full Name'"></p>
                                <p class="text-sm text-gray-500" x-text="email || 'email@example.com'"></p>
                                <span :class="roleBadgeClass" class="badge mt-1.5" x-text="roleLabel || 'No Role'"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label class="form-label" for="name">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" x-model="name"
                                       class="form-input @error('name') border-red-400 @enderror"
                                       placeholder="e.g. Arun Kumar" value="{{ old('name') }}" autocomplete="off">
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="email">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" x-model="email"
                                       class="form-input @error('email') border-red-400 @enderror"
                                       placeholder="user@pcc.gov" value="{{ old('email') }}" autocomplete="off">
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label" for="phone">Phone <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                                <input type="tel" id="phone" name="phone"
                                       class="form-input @error('phone') border-red-400 @enderror"
                                       placeholder="+91-XXXXXXXXXX" value="{{ old('phone') }}">
                                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Role Assignment --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Role & Access Level</h3>
                                <p class="text-xs text-gray-400">Define what this user can do in the system</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <label class="form-label" for="role">Assign Role <span class="text-red-500">*</span></label>
                        <select id="role" name="role" x-model="selectedRole"
                                class="form-select @error('role') border-red-400 @enderror">
                            <option value="">— Select a role —</option>
                            @foreach($roles as $value => $label)
                                <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('role')<p class="form-error">{{ $message }}</p>@enderror
                        <div x-show="selectedRole" x-transition class="mt-3 p-4 rounded-xl bg-blue-50 border border-blue-100 text-sm text-blue-800" style="display:none;">
                            <span x-text="roleDescriptions[selectedRole]"></span>
                        </div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Set Password</h3>
                                <p class="text-xs text-gray-400">Minimum 8 characters required</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body space-y-5">
                        <div>
                            <label class="form-label" for="password">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                       x-model="password"
                                       class="form-input pr-12 @error('password') border-red-400 @enderror"
                                       placeholder="Minimum 8 characters">
                                <button type="button" @click="showPassword=!showPassword"
                                        class="absolute inset-y-0 right-0 px-4 text-gray-400 hover:text-gray-600">
                                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <div class="mt-2.5" x-show="password.length > 0">
                                <div class="flex gap-1 mb-1">
                                    <div class="h-1.5 flex-1 rounded-full transition-colors" :class="passwordStrength>=1 ? strengthColors[passwordStrength-1] : 'bg-gray-200'"></div>
                                    <div class="h-1.5 flex-1 rounded-full transition-colors" :class="passwordStrength>=2 ? strengthColors[passwordStrength-1] : 'bg-gray-200'"></div>
                                    <div class="h-1.5 flex-1 rounded-full transition-colors" :class="passwordStrength>=3 ? strengthColors[passwordStrength-1] : 'bg-gray-200'"></div>
                                    <div class="h-1.5 flex-1 rounded-full transition-colors" :class="passwordStrength>=4 ? strengthColors[passwordStrength-1] : 'bg-gray-200'"></div>
                                </div>
                                <p class="text-xs" :class="strengthTextColors[passwordStrength-1]||'text-gray-400'" x-text="strengthLabels[passwordStrength-1]||''"></p>
                            </div>
                            @error('password')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="password_confirmation">Confirm Password <span class="text-red-500">*</span></label>
                            <input :type="showPassword ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                                   x-model="passwordConfirm" class="form-input" placeholder="Re-enter password">
                            <p x-show="passwordConfirm.length>0 && password!==passwordConfirm" class="form-error">Passwords do not match.</p>
                            <p x-show="passwordConfirm.length>0 && password===passwordConfirm" class="text-green-600 text-xs mt-1.5 flex items-center gap-1" style="display:none;">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Passwords match
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg" :disabled="submitting">
                        <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <svg x-show="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        <span x-text="submitting ? 'Creating...' : 'Create User Account'"></span>
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>

            </form>
        </div>

        {{-- Info Sidebar (1/3) --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Role Descriptions
                </div>
                <div class="space-y-3">
                    @foreach([
                        ['Super Admin','badge-purple','Full system access including user and permission management.'],
                        ['Admin','badge-blue','Manage users, stations, industries, and all data.'],
                        ['Inspector','badge-amber','Submit pollution records, conduct field inspections.'],
                        ['Analyst','badge-green','Read-only access; generate and export reports.'],
                        ['Industry User','badge-gray','View own compliance data and submit self-reports.'],
                        ['User','badge-gray','Basic read access to public data only.'],
                    ] as [$label, $badge, $desc])
                        <div class="flex items-start gap-2.5">
                            <span class="{{ $badge }} mt-0.5">{{ $label }}</span>
                            <p class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="info-box border-l-4 border-l-amber-400">
                <div class="info-box-title text-amber-700">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Password Policy
                </div>
                <ul class="text-xs text-gray-500 space-y-1.5">
                    <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></span>Minimum 8 characters</li>
                    <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></span>Include uppercase letters</li>
                    <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></span>Include numbers</li>
                    <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></span>Include special characters</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<script>
function userForm() {
    return {
        name: '{{ old('name') }}', email: '{{ old('email') }}',
        selectedRole: '{{ old('role') }}', password: '', passwordConfirm: '',
        showPassword: false, submitting: false,
        avatarColors: ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4'],
        get initials() { return this.name ? this.name.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase() : '?'; },
        get avatarColor() { const i=this.name.charCodeAt(0)%this.avatarColors.length||0; return this.avatarColors[i]||'#3b82f6'; },
        get roleLabel() { return {'super-admin':'Super Admin','admin':'Admin','inspector':'Inspector','analyst':'Analyst','industry-user':'Industry User','user':'User'}[this.selectedRole]||''; },
        get roleBadgeClass() { return {'super-admin':'badge-purple','admin':'badge-blue','inspector':'badge-amber','analyst':'badge-green','industry-user':'badge-gray','user':'badge-gray'}[this.selectedRole]||'badge-gray'; },
        roleDescriptions: { 'super-admin':'Full system access. Can manage everything including other admins.','admin':'Manage users, stations, industries, and view all data.','inspector':'Conduct field inspections, submit pollution records.','analyst':'Read-only access to all data. Can generate reports.','industry-user':'Can only view own industry compliance data.','user':'Basic read access to public data.' },
        get passwordStrength() { const p=this.password; if(!p)return 0; let s=0; if(p.length>=8)s++; if(/[A-Z]/.test(p))s++; if(/[0-9]/.test(p))s++; if(/[^A-Za-z0-9]/.test(p))s++; return s; },
        strengthColors:['bg-red-400','bg-amber-400','bg-yellow-400','bg-green-500'],
        strengthLabels:['Too weak','Weak','Good','Strong'],
        strengthTextColors:['text-red-500','text-amber-500','text-yellow-600','text-green-600'],
    };
}
</script>
@endsection
