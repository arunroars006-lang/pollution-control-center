@extends('layouts.app')

@section('title', 'Page Permissions — Role Access Control Matrix')

@section('content')

@php
    $roleColors = [
        'super-admin'   => ['bg' => 'bg-purple-600', 'light' => 'bg-purple-50 text-purple-700 border-purple-200', 'badge' => 'badge-purple'],
        'admin'         => ['bg' => 'bg-blue-600',   'light' => 'bg-blue-50 text-blue-700 border-blue-200',     'badge' => 'badge-blue'],
        'inspector'     => ['bg' => 'bg-amber-500',  'light' => 'bg-amber-50 text-amber-700 border-amber-200',  'badge' => 'badge-amber'],
        'analyst'       => ['bg' => 'bg-green-600',  'light' => 'bg-green-50 text-green-700 border-green-200',  'badge' => 'badge-green'],
        'industry-user' => ['bg' => 'bg-gray-500',   'light' => 'bg-gray-50 text-gray-700 border-gray-200',     'badge' => 'badge-gray'],
        'user'          => ['bg' => 'bg-gray-400',   'light' => 'bg-gray-50 text-gray-600 border-gray-200',     'badge' => 'badge-gray'],
    ];

    $actionIcons = [
        'view'          => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
        'create'        => 'M12 4v16m8-8H4',
        'edit'          => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'delete'        => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
        'manage'        => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'toggle-status' => 'M8 9l4-4 4 4m0 6l-4 4-4-4',
        'assign'        => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
        'generate'      => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'export'        => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4',
        'dismiss'       => 'M6 18L18 6M6 6l12 12',
    ];
@endphp

<div x-data="permMatrix()">

    {{-- Hero Header --}}
    <div class="page-hero-orange">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/><circle cx="30" cy="200" r="90" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>Admin</span><span>/</span><span class="text-white font-medium">Page Permissions</span></nav>
                <h1 class="hero-title">Role Access Control Matrix</h1>
                <p class="hero-subtitle">Define exactly which pages and actions each role can access in the system.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <button type="button" @click="resetChanges()" x-show="isDirty" class="btn-ghost">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Discard
                </button>
                <button type="button" @click="submitForm()" :disabled="saving"
                        class="inline-flex items-center gap-2 bg-white text-orange-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-orange-50 transition-all shadow-md">
                    <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    <svg x-show="!saving" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span x-text="saving ? 'Saving...' : 'Save Changes'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-orange-100"><svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['total_permissions'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Permissions</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['total_roles'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Roles</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $stats['full_access'] }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Full-Access Roles</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-amber-100"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900"><span x-text="pendingChanges"></span></p><p class="text-xs font-medium text-gray-500 mt-0.5">Pending Changes</p></div>
        </div>
    </div>

    {{-- Dirty banner --}}
    <div x-show="isDirty" x-transition
         class="mb-4 flex items-center justify-between gap-3 rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800"
         style="display:none;">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            You have <strong x-text="pendingChanges"></strong> unsaved change(s). Click <strong>Save Changes</strong> to apply.
        </div>
        <button @click="submitForm()" class="btn-warning btn-sm">Save Now</button>
    </div>

    {{-- Hidden form for submission --}}
    <form id="permForm" method="POST" action="{{ route('page-permissions.update') }}" style="display:none;">
        @csrf
        @method('PUT')
        <div id="formInputs"></div>
    </form>

    {{-- Permission Matrix --}}
    <div class="card overflow-hidden">

        {{-- Sticky role header --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm" id="permTable">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-900">
                        {{-- Permission column --}}
                        <th class="sticky left-0 z-10 bg-gray-900 px-5 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider w-56">
                            Permission / Module
                        </th>

                        {{-- Role columns --}}
                        @foreach($roles as $role)
                            @php $rc = $roleColors[$role->name] ?? ['bg' => 'bg-gray-500', 'light' => 'bg-gray-50 text-gray-700 border-gray-200', 'badge' => 'badge-gray'] @endphp
                            <th class="px-3 py-4 text-center min-w-[110px]">
                                <div class="flex flex-col items-center gap-1.5">
                                    <div class="w-8 h-8 rounded-lg {{ $rc['bg'] }} flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-semibold text-white leading-tight text-center">
                                        {{ ucwords(str_replace('-', ' ', $role->name)) }}
                                    </span>
                                    <div class="flex flex-col items-center gap-0.5">
                                        <button type="button"
                                                @click="grantAll({{ $role->id }})"
                                                class="text-[10px] text-green-400 hover:text-green-300 leading-none">
                                            Grant all
                                        </button>
                                        <button type="button"
                                                @click="revokeAll({{ $role->id }})"
                                                class="text-[10px] text-red-400 hover:text-red-300 leading-none">
                                            Revoke all
                                        </button>
                                    </div>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach($grouped as $module => $permissions)
                        {{-- Module header row --}}
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <td class="sticky left-0 z-10 bg-gray-50 px-5 py-2.5" colspan="1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500">
                                        {{ $module }}
                                    </span>
                                    <span class="text-[10px] text-gray-400">({{ count($permissions) }})</span>
                                </div>
                            </td>
                            @foreach($roles as $role)
                                <td class="px-3 py-2 text-center">
                                    {{-- Module-level toggle --}}
                                    <button type="button"
                                            @click="toggleModule('{{ $module }}', {{ $role->id }})"
                                            class="text-[10px] text-gray-400 hover:text-blue-600 transition-colors leading-none">
                                        toggle
                                    </button>
                                </td>
                            @endforeach
                        </tr>

                        {{-- Permission rows --}}
                        @foreach($permissions as $permission)
                            @php
                                $parts = explode('.', $permission, 2);
                                $action = $parts[1] ?? $permission;
                                $iconPath = $actionIcons[$action] ?? $actionIcons['manage'];
                            @endphp
                            <tr class="border-b border-gray-100 hover:bg-blue-50/30 transition-colors">
                                {{-- Permission name --}}
                                <td class="sticky left-0 z-10 bg-white hover:bg-blue-50/30 px-5 py-3 transition-colors">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-md bg-gray-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-800 font-mono">{{ $permission }}</p>
                                            <p class="text-[10px] text-gray-400 capitalize">{{ ucfirst($action) }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Role checkboxes --}}
                                @foreach($roles as $role)
                                    @php $has = $matrix[$role->id][$permission] ?? false @endphp
                                    <td class="px-3 py-3 text-center">
                                        <label class="inline-flex items-center justify-center cursor-pointer group">
                                            <input type="checkbox"
                                                   class="sr-only perm-cb"
                                                   data-role="{{ $role->id }}"
                                                   data-perm="{{ $permission }}"
                                                   data-module="{{ $module }}"
                                                   x-model="matrix['{{ $role->id }}']['{{ $permission }}']"
                                                   @change="markDirty('{{ $role->id }}', '{{ $permission }}')"
                                                   {{ $has ? 'checked' : '' }}>
                                            <div class="w-6 h-6 rounded-lg flex items-center justify-center transition-all border-2"
                                                 :class="matrix['{{ $role->id }}']['{{ $permission }}']
                                                    ? 'bg-blue-600 border-blue-600'
                                                    : 'bg-white border-gray-300 group-hover:border-blue-400'">
                                                <svg x-show="matrix['{{ $role->id }}']['{{ $permission }}']"
                                                     class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </label>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>

                {{-- Footer: permission count per role --}}
                <tfoot>
                    <tr class="bg-gray-900 border-t-2 border-gray-700">
                        <td class="sticky left-0 z-10 bg-gray-900 px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            Total Granted
                        </td>
                        @foreach($roles as $role)
                            <td class="px-3 py-3 text-center">
                                <span class="text-sm font-bold text-white" x-text="countGranted({{ $role->id }})"></span>
                                <span class="text-[10px] text-gray-500 block">/ {{ $stats['total_permissions'] }}</span>
                            </td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Bottom save bar --}}
    <div x-show="isDirty" x-transition
         class="fixed bottom-0 left-0 right-0 z-50 bg-gray-900 border-t border-gray-700 px-6 py-3 flex items-center justify-between shadow-2xl"
         style="display:none;">
        <p class="text-sm text-gray-300">
            <span class="text-amber-400 font-semibold" x-text="pendingChanges"></span> unsaved change(s)
        </p>
        <div class="flex items-center gap-3">
            <button type="button" @click="resetChanges()" class="btn-secondary btn-sm">Discard</button>
            <button type="button" @click="submitForm()" class="btn-primary btn-sm" :disabled="saving">
                <span x-text="saving ? 'Saving...' : 'Save Changes'"></span>
            </button>
        </div>
    </div>

</div>

@php
    $allPermissions = collect($grouped)->flatten()->values()->toArray();
    $roleIds = $roles->pluck('id')->toArray();
@endphp

<script>
const INITIAL_MATRIX  = @json($matrix);
const ALL_PERMISSIONS = @json($allPermissions);
const ALL_ROLE_IDS    = @json($roleIds);

// Group-to-permissions map
const GROUP_MAP = @json(collect($grouped)->map(fn($perms, $group) => $perms)->toArray());

function permMatrix() {
    // Deep-copy initial state
    const initial = JSON.parse(JSON.stringify(INITIAL_MATRIX));

    // Build a full matrix with false defaults for all roles × permissions
    const buildFull = (src) => {
        const m = {};
        ALL_ROLE_IDS.forEach(rid => {
            m[rid] = {};
            ALL_PERMISSIONS.forEach(p => {
                m[rid][p] = !!(src[rid] && src[rid][p]);
            });
        });
        return m;
    };

    return {
        matrix: buildFull(initial),
        original: buildFull(initial),
        saving: false,

        get isDirty() {
            return JSON.stringify(this.matrix) !== JSON.stringify(this.original);
        },

        get pendingChanges() {
            let count = 0;
            ALL_ROLE_IDS.forEach(rid => {
                ALL_PERMISSIONS.forEach(p => {
                    if ((this.matrix[rid][p] || false) !== (this.original[rid][p] || false)) count++;
                });
            });
            return count;
        },

        markDirty() { /* reactivity handled by x-model */ },

        countGranted(roleId) {
            const r = this.matrix[roleId] || {};
            return Object.values(r).filter(Boolean).length;
        },

        grantAll(roleId) {
            ALL_PERMISSIONS.forEach(p => { this.matrix[roleId][p] = true; });
        },

        revokeAll(roleId) {
            ALL_PERMISSIONS.forEach(p => { this.matrix[roleId][p] = false; });
        },

        toggleModule(module, roleId) {
            const perms = GROUP_MAP[module] || [];
            const allOn = perms.every(p => this.matrix[roleId][p]);
            perms.forEach(p => { this.matrix[roleId][p] = !allOn; });
        },

        resetChanges() {
            this.matrix = JSON.parse(JSON.stringify(this.original));
        },

        submitForm() {
            this.saving = true;
            const container = document.getElementById('formInputs');
            container.innerHTML = '';

            ALL_ROLE_IDS.forEach(rid => {
                ALL_PERMISSIONS.forEach(p => {
                    if (this.matrix[rid][p]) {
                        const input = document.createElement('input');
                        input.type  = 'hidden';
                        input.name  = `matrix[${rid}][]`;
                        input.value = p;
                        container.appendChild(input);
                    }
                });
            });

            document.getElementById('permForm').submit();
        }
    };
}
</script>

<style>
/* Make the permission label column sticky */
.sticky { position: sticky; }
</style>

@endsection
