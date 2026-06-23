@extends('layouts.app')
@section('title', 'Add New Role')

@section('content')

    {{-- Hero --}}
    <div class="page-hero-purple">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('roles.index') }}" class="btn-ghost btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back
            </a>
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('roles.index') }}" class="hover:text-white">Roles</a><span>/</span><span class="text-white font-medium">Add New Role</span></nav>
                <h1 class="hero-title">Create New Role</h1>
                <p class="hero-subtitle">Define a role name and assign the permissions it should have.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form --}}
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('roles.store') }}">
                @csrf

                {{-- Role Name --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Role Identity</h3>
                                <p class="text-xs text-gray-400">Give this role a unique, descriptive name</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <label for="name" class="form-label">Role Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name"
                               class="form-input @error('name') border-red-400 @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. field-officer, data-analyst" required>
                        <p class="form-hint">Use lowercase letters and hyphens only (e.g. <code class="bg-gray-100 px-1 rounded text-xs">field-officer</code>).</p>
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Permissions --}}
                @if(!empty($groupedPermissions))
                <div class="card" x-data="permissionsPicker()">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Assign Permissions</h3>
                                <p class="text-xs text-gray-400">Check the permissions this role should have</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="selectAll()" class="btn-secondary btn-sm">Select All</button>
                            <button type="button" @click="deselectAll()" class="btn-secondary btn-sm">Clear All</button>
                        </div>
                    </div>
                    <div class="card-body space-y-6">
                        @foreach($groupedPermissions as $group => $permissions)
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500">{{ $group }}</span>
                                    <span class="text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">{{ count($permissions) }}</span>
                                </div>
                                <button type="button" @click="toggleGroup('{{ $group }}')" class="text-xs text-purple-600 hover:text-purple-800 font-medium">Toggle all</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($permissions as $permission)
                                @php $action = explode('.', $permission)[1] ?? $permission; @endphp
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50/50 cursor-pointer transition-all">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                           class="perm-checkbox w-4 h-4 rounded text-purple-600 focus:ring-purple-500"
                                           data-group="{{ $group }}"
                                           {{ in_array($permission, old('permissions', [])) ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-800 font-mono">{{ $permission }}</p>
                                        <p class="text-[10px] text-gray-400 capitalize">{{ ucfirst($action) }} access</p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Create Role
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Role Naming Tips</div>
                <ul class="text-xs text-gray-500 space-y-2">
                    <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 mt-1 flex-shrink-0"></span>Use lowercase with hyphens: <code class="bg-gray-100 px-1 rounded">field-officer</code></li>
                    <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 mt-1 flex-shrink-0"></span>Make it descriptive of the job function</li>
                    <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 mt-1 flex-shrink-0"></span>Role names cannot contain spaces</li>
                    <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 mt-1 flex-shrink-0"></span>Role names must be unique</li>
                </ul>
            </div>
            <div class="info-box border-l-4 border-l-blue-400">
                <div class="info-box-title"><svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>About Permissions</div>
                <p class="text-xs text-gray-500 leading-relaxed">Permissions are page-level access controls. Use the <a href="{{ route('page-permissions.index') }}" class="text-blue-600 hover:underline">Page Permissions matrix</a> for a full overview of role access.</p>
            </div>
        </div>

    </div>

<script>
function permissionsPicker() {
    return {
        selectAll() { document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = true); },
        deselectAll() { document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false); },
        toggleGroup(group) {
            const boxes = document.querySelectorAll(`.perm-checkbox[data-group="${group}"]`);
            const allChecked = Array.from(boxes).every(cb => cb.checked);
            boxes.forEach(cb => cb.checked = !allChecked);
        }
    };
}
</script>
@endsection
