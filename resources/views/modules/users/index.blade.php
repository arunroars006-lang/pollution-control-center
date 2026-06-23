@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div x-data="{}">

    {{-- Hero Header --}}
    <div class="page-hero-blue">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 400 200" fill="none">
                <circle cx="350" cy="20" r="120" fill="white"/>
                <circle cx="50" cy="180" r="80" fill="white"/>
            </svg>
        </div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb">
                    <span>Admin</span><span>/</span><span class="text-white font-medium">User Management</span>
                </nav>
                <h1 class="hero-title">User Management</h1>
                <p class="hero-subtitle">Manage system users, assign roles, and control account access.</p>
            </div>
            <a href="{{ route('users.create') }}"
               class="inline-flex items-center gap-2 bg-white text-blue-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-blue-50 transition-all shadow-md self-start sm:self-auto whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add New User
            </a>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-blue-100">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900">{{ $users->total() }}</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Total Users</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900">{{ $users->getCollection()->where('is_active', true)->count() }}</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Active</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-purple-100">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900">{{ $users->getCollection()->filter(fn($u) => $u->hasRole('admin') || $u->hasRole('super-admin'))->count() }}</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Admins</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-amber-100">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900">{{ $users->getCollection()->filter(fn($u) => $u->hasRole('inspector'))->count() }}</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Inspectors</p>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="form-label text-xs">Search</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10"
                               placeholder="Name or email..." value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="min-w-[160px]">
                    <label class="form-label text-xs">Role</label>
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ ($filters['role'] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-[140px]">
                    <label class="form-label text-xs">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active"   {{ ($filters['status'] ?? '') === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter
                    </button>
                    @if(array_filter($filters))
                        <a href="{{ route('users.index') }}" class="btn-secondary">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">All Users</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $users->total() }} total · showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-right pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @php $colors = ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4']; $c = $colors[$loop->index % count($colors)]; @endphp
                                    <div class="avatar-md" style="background:{{ $c }}">
                                        {{ strtoupper(substr($user->name,0,1)) }}{{ strtoupper(substr(strstr($user->name,' '),1,1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($user->roles as $role)
                                    @php $rc=['super-admin'=>'badge-purple','admin'=>'badge-blue','inspector'=>'badge-amber','analyst'=>'badge-green','industry-user'=>'badge-gray','user'=>'badge-gray'] @endphp
                                    <span class="{{ $rc[$role->name] ?? 'badge-gray' }}">{{ ucwords(str_replace('-',' ',$role->name)) }}</span>
                                @endforeach
                                @if($user->roles->isEmpty()) <span class="badge-gray">No Role</span> @endif
                            </td>
                            <td class="text-gray-500 text-xs">{{ $user->phone ?? '—' }}</td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge-green"><span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1 inline-block"></span>Active</span>
                                @else
                                    <span class="badge-red"><span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1 inline-block"></span>Inactive</span>
                                @endif
                            </td>
                            <td class="text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1 pr-1">
                                    <a href="{{ route('users.edit', $user) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-medium transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('users.toggle-active', $user) }}"
                                          @submit.prevent="confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?') && $el.submit()">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="p-1.5 rounded-lg {{ $user->is_active ? 'text-amber-500 hover:bg-amber-50' : 'text-green-600 hover:bg-green-50' }} transition-colors"
                                                title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                            @if($user->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @endif
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          @submit.prevent="confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.') && $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50 transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-16">
                            <div class="flex flex-col items-center gap-3 text-gray-300">
                                <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <p class="text-sm text-gray-500 font-medium">No users found</p>
                                <a href="{{ route('users.create') }}" class="btn-primary btn-sm">Add First User</a>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="card-footer flex items-center justify-between">
            <p class="text-xs text-gray-500">Showing {{ $users->firstItem() }} – {{ $users->lastItem() }} of {{ $users->total() }}</p>
            <div class="flex items-center gap-1">
                @if($users->onFirstPage())
                    <span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">&laquo; Prev</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">&laquo; Prev</a>
                @endif
                @foreach($users->getUrlRange(max(1,$users->currentPage()-2), min($users->lastPage(),$users->currentPage()+2)) as $page => $url)
                    @if($page === $users->currentPage())
                        <span class="px-3 py-1.5 text-xs rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach
                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">Next &raquo;</a>
                @else
                    <span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">Next &raquo;</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
