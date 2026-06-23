@extends('layouts.app')
@section('title', 'Edit Role — ' . ucwords(str_replace('-', ' ', $role->name)))

@section('content')

    {{-- Hero --}}
    <div class="page-hero-purple">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('roles.index') }}" class="btn-ghost btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back
            </a>
            <div class="flex-1">
                <nav class="hero-breadcrumb"><a href="{{ route('roles.index') }}" class="hover:text-white">Roles</a><span>/</span><span class="text-white font-medium">Edit Role</span></nav>
                <h1 class="hero-title">{{ ucwords(str_replace('-', ' ', $role->name)) }}</h1>
                <p class="hero-subtitle">Update role name or modify its permissions.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ $role->users()->count() }}</p>
                    <p class="text-xs text-purple-200">Users</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-white">{{ $role->permissions()->count() }}</p>
                    <p class="text-xs text-purple-200">Permissions</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form --}}
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('roles.update', $role) }}">
                @csrf @method('PUT')

                {{-- Role Name --}}
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Role Identity</h3>
                                <p class="text-xs text-gray-400">Change the slug used to identify this role</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <label for="name" class="form-label">Role Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name"
                               class="form-input @error('name') border-red-400 @enderror"
                               value="{{ old('name', $role->name) }}"
                               placeholder="e.g. field-officer" required>
                        <p class="form-hint">Use lowercase letters and hyphens only.</p>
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
                                <h3 class="text-sm font-bold text-gray-900">Permissions</h3>
                                <p class="text-xs text-gray-400">Currently <span class="font-semibold text-green-600">{{ $role->permissions()->count() }}</span> permissions assigned</p>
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
                                           {{ in_array($permission, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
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
                @else
                <div class="card">
                    <div class="card-body text-center py-10 text-gray-400">
                        <p class="text-sm font-medium">No permissions defined yet.</p>
                        <p class="text-xs mt-1">Create permissions first from the Page Permissions screen.</p>
                    </div>
                </div>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary btn-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Save Changes
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>Role Details</div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Slug</span><code class="text-xs bg-gray-100 px-2 py-0.5 rounded text-gray-700">{{ $role->name }}</code></div>
                    <div class="flex justify-between"><span class="text-gray-500">Guard</span><span class="text-gray-700">{{ $role->guard_name }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Created</span><span class="text-gray-700">{{ $role->created_at->format('d M Y') }}</span></div>
                </div>
            </div>
            @if($role->users()->count() > 0)
            <div class="info-box border-l-4 border-l-amber-400">
                <div class="info-box-title text-amber-700"><svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>Active Users</div>
                <p class="text-xs text-gray-500">This role is assigned to <strong class="text-gray-800">{{ $role->users()->count() }}</strong> user(s). Changing permissions will affect them immediately.</p>
            </div>
            @endif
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
