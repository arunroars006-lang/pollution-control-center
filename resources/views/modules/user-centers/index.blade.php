@extends('layouts.app')
@section('title', 'User–Center Assignments')

@section('content')

    <div class="page-hero-indigo">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/><circle cx="30" cy="200" r="90" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>Admin</span><span>/</span><span class="text-white font-medium">User–Center Assignments</span></nav>
                <h1 class="hero-title">User–Center Assignments</h1>
                <p class="hero-subtitle">Map users to one or more centers. Each user can be assigned to multiple branches.</p>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-indigo-100"><svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $users->total() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Users</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $users->getCollection()->filter(fn($u) => $u->centers->count() > 0)->count() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">With Assignments</p></div>
        </div>
        <div class="stat-card col-span-2 lg:col-span-1">
            <div class="stat-icon bg-amber-100"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $users->getCollection()->filter(fn($u) => $u->centers->count() === 0)->count() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Unassigned</p></div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('user-centers.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="form-label text-xs">Search</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10"
                               placeholder="Name or email..." value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="min-w-[160px]">
                    <label class="form-label text-xs">Assignment Status</label>
                    <select name="assigned" class="form-select">
                        <option value="">All Users</option>
                        <option value="yes" {{ ($filters['assigned']??'')==='yes' ? 'selected' : '' }}>Has Assignments</option>
                        <option value="no"  {{ ($filters['assigned']??'')==='no'  ? 'selected' : '' }}>No Assignments</option>
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter
                    </button>
                    @if(array_filter($filters))<a href="{{ route('user-centers.index') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">User Center Assignments</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $users->total() }} users @if($users->total()>0) · showing {{ $users->firstItem() }}–{{ $users->lastItem() }} @endif</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr><th>User</th><th>Role</th><th>Assigned Centers</th><th class="text-right pr-6">Action</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                @php $colors = ['#6366f1','#8b5cf6','#0ea5e9','#10b981','#f59e0b']; $c=$colors[$loop->index%count($colors)]; @endphp
                                <div class="avatar-md" style="background:{{ $c }}">{{ strtoupper(substr($user->name,0,1)) }}{{ strtoupper(substr(strstr($user->name,' '),1,1)) }}</div>
                                <div><p class="font-semibold text-gray-900">{{ $user->name }}</p><p class="text-xs text-gray-400">{{ $user->email }}</p></div>
                            </div>
                        </td>
                        <td>
                            @foreach($user->roles as $role)<span class="badge-indigo">{{ ucwords(str_replace('-',' ',$role->name)) }}</span>@endforeach
                            @if($user->roles->isEmpty())<span class="badge-gray">No Role</span>@endif
                        </td>
                        <td>
                            @if($user->centers->isEmpty())
                                <span class="inline-flex items-center gap-1.5 text-xs text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01"/></svg>
                                    Not assigned
                                </span>
                            @else
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($user->centers->take(3) as $center)
                                        <span class="badge-teal text-[10px]">{{ $center->code }}</span>
                                    @endforeach
                                    @if($user->centers->count() > 3)
                                        <span class="badge-gray text-[10px]">+{{ $user->centers->count()-3 }} more</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="flex justify-end pr-1">
                                <a href="{{ route('user-centers.edit', $user) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-medium transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                                    Edit Mapping
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No users found</p>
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
                @if($users->onFirstPage())<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">&laquo; Prev</span>
                @else<a href="{{ $users->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">&laquo; Prev</a>@endif
                @foreach($users->getUrlRange(max(1,$users->currentPage()-2),min($users->lastPage(),$users->currentPage()+2)) as $page => $url)
                    @if($page===$users->currentPage())<span class="px-3 py-1.5 text-xs rounded-lg bg-indigo-600 text-white font-semibold">{{ $page }}</span>
                    @else<a href="{{ $url }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">{{ $page }}</a>@endif
                @endforeach
                @if($users->hasMorePages())<a href="{{ $users->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">Next &raquo;</a>
                @else<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">Next &raquo;</span>@endif
            </div>
        </div>
        @endif
    </div>

@endsection
