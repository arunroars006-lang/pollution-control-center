@extends('layouts.app')
@section('title', 'Role Management')

@section('content')

    {{-- Hero --}}
    <div class="page-hero-purple">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/><circle cx="30" cy="200" r="90" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>Admin</span><span>/</span><span class="text-white font-medium">Role Management</span></nav>
                <h1 class="hero-title">Role Management</h1>
                <p class="hero-subtitle">Define roles and configure their permissions to control system access.</p>
            </div>
            <a href="{{ route('roles.create') }}" class="inline-flex items-center gap-2 bg-white text-purple-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-purple-50 transition-all shadow-md self-start sm:self-auto whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add New Role
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $roles->count() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Roles</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $roles->sum('users_count') }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Assigned Users</p></div>
        </div>
        <div class="stat-card col-span-2 lg:col-span-1">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $roles->sum('permissions_count') }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Permissions Assigned</p></div>
        </div>
    </div>

    {{-- Roles Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">All Roles</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $roles->count() }} roles defined</p>
            </div>
            <a href="{{ route('page-permissions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-purple-600 hover:text-purple-800">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                Manage Permissions Matrix →
            </a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>#</th><th>Role Name</th><th>Permissions</th><th>Assigned Users</th><th>Created</th><th class="text-right pr-6">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($roles as $role)
                    @php
                        $dotColors = ['super-admin'=>'bg-purple-500','admin'=>'bg-blue-500','inspector'=>'bg-amber-500','analyst'=>'bg-green-500','industry-user'=>'bg-gray-400','user'=>'bg-gray-300'];
                        $dot = $dotColors[$role->name] ?? 'bg-blue-400';
                    @endphp
                    <tr>
                        <td class="text-gray-300 text-xs font-mono">{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full {{ $dot }} flex-shrink-0"></span>
                                <div>
                                    <p class="font-bold text-gray-900">{{ ucwords(str_replace('-',' ',$role->name)) }}</p>
                                    <p class="text-xs text-gray-400 font-mono">{{ $role->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($role->permissions_count > 0)
                                <span class="badge-purple">{{ $role->permissions_count }} permission{{ $role->permissions_count !== 1 ? 's' : '' }}</span>
                            @else
                                <span class="badge-gray">No permissions</span>
                            @endif
                        </td>
                        <td>
                            @if($role->users_count > 0)
                                <span class="badge-blue">{{ $role->users_count }} user{{ $role->users_count !== 1 ? 's' : '' }}</span>
                            @else
                                <span class="badge-gray">No users</span>
                            @endif
                        </td>
                        <td class="text-gray-400 text-xs">{{ $role->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-1 pr-1">
                                <a href="{{ route('roles.edit', $role) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 text-xs font-medium transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('roles.destroy', $role) }}"
                                      @submit.prevent="confirm('Delete role \'{{ addslashes(ucwords(str_replace('-',' ',$role->name))) }}\'?') && $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50 transition-colors" title="Delete Role">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No roles found</p>
                            <a href="{{ route('roles.create') }}" class="btn-primary btn-sm">Add First Role</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
