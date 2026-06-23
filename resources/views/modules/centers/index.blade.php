@extends('layouts.app')
@section('title', 'Centers & Branches')

@section('content')

    {{-- Hero --}}
    <div class="page-hero-teal">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/><circle cx="30" cy="200" r="90" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><span>Admin</span><span>/</span><span class="text-white font-medium">Centers & Branches</span></nav>
                <h1 class="hero-title">Centers & Branch Offices</h1>
                <p class="hero-subtitle">Manage regional pollution control centers and district branch offices.</p>
            </div>
            <a href="{{ route('centers.create') }}" class="inline-flex items-center gap-2 bg-white text-teal-700 font-semibold text-sm px-5 py-2.5 rounded-xl hover:bg-teal-50 transition-all shadow-md self-start sm:self-auto whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add New Center
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-teal-100"><svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $centers->total() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Centers</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $centers->getCollection()->where('is_active',true)->count() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Active (This Page)</p></div>
        </div>
        <div class="stat-card col-span-2 lg:col-span-1">
            <div class="stat-icon bg-red-100"><svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $centers->getCollection()->where('is_active',false)->count() }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Inactive (This Page)</p></div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-5">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('centers.index') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="form-label text-xs">Search</label>
                    <div class="relative">
                        <input type="text" name="search" class="form-input pl-10"
                               placeholder="Name, code, or city..." value="{{ $filters['search'] ?? '' }}">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="min-w-[140px]">
                    <label class="form-label text-xs">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active"   {{ ($filters['status']??'') === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($filters['status']??'') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter
                    </button>
                    @if(array_filter($filters))<a href="{{ route('centers.index') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">All Centers</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $centers->total() }} total @if($centers->total() > 0) · showing {{ $centers->firstItem() }}–{{ $centers->lastItem() }} @endif</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Center</th><th>Code</th><th>Location</th><th>Contact</th><th>Status</th><th>Created</th><th class="text-right pr-6">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($centers as $center)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $center->name }}</p>
                                    @if($center->address)<p class="text-xs text-gray-400 truncate max-w-[200px]">{{ $center->address }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td><span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-teal-50 border border-teal-200 text-teal-700 text-xs font-mono font-bold">{{ $center->code }}</span></td>
                        <td>
                            @if($center->city || $center->state)
                                <div class="flex items-center gap-1 text-sm text-gray-600">
                                    <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ collect([$center->city,$center->state])->filter()->implode(', ') }}
                                </div>
                            @else <span class="text-gray-300">—</span> @endif
                        </td>
                        <td class="text-xs text-gray-500">
                            @if($center->phone)<div>{{ $center->phone }}</div>@endif
                            @if($center->email)<div>{{ $center->email }}</div>@endif
                            @if(!$center->phone && !$center->email)<span class="text-gray-300">—</span>@endif
                        </td>
                        <td>
                            @if($center->is_active)
                                <span class="badge-green"><span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1 inline-block"></span>Active</span>
                            @else
                                <span class="badge-red"><span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1 inline-block"></span>Inactive</span>
                            @endif
                        </td>
                        <td class="text-gray-400 text-xs">{{ $center->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-1 pr-1">
                                <a href="{{ route('centers.edit', $center) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100 text-xs font-medium transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit
                                </a>
                                <form method="POST" action="{{ route('centers.toggle-active', $center) }}"
                                      @submit.prevent="confirm('{{ $center->is_active ? 'Deactivate' : 'Activate' }} {{ addslashes($center->name) }}?') && $el.submit()">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-1.5 rounded-lg {{ $center->is_active ? 'text-amber-500 hover:bg-amber-50' : 'text-green-600 hover:bg-green-50' }} transition-colors">
                                        @if($center->is_active)<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/></svg>
                                        @else<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>@endif
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('centers.destroy', $center) }}"
                                      @submit.prevent="confirm('Delete {{ addslashes($center->name) }}?') && $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-16">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p class="text-sm text-gray-500 font-medium">No centers found</p>
                            <a href="{{ route('centers.create') }}" class="btn-primary btn-sm">Add First Center</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($centers->hasPages())
        <div class="card-footer flex items-center justify-between">
            <p class="text-xs text-gray-500">Showing {{ $centers->firstItem() }} – {{ $centers->lastItem() }} of {{ $centers->total() }}</p>
            <div class="flex items-center gap-1">
                @if($centers->onFirstPage())<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">&laquo; Prev</span>
                @else<a href="{{ $centers->previousPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">&laquo; Prev</a>@endif
                @foreach($centers->getUrlRange(max(1,$centers->currentPage()-2),min($centers->lastPage(),$centers->currentPage()+2)) as $page => $url)
                    @if($page===$centers->currentPage())<span class="px-3 py-1.5 text-xs rounded-lg bg-teal-600 text-white font-semibold">{{ $page }}</span>
                    @else<a href="{{ $url }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">{{ $page }}</a>@endif
                @endforeach
                @if($centers->hasMorePages())<a href="{{ $centers->nextPageUrl() }}" class="px-3 py-1.5 text-xs rounded-lg text-gray-600 border border-gray-200 hover:bg-gray-50">Next &raquo;</a>
                @else<span class="px-3 py-1.5 text-xs rounded-lg text-gray-300 border border-gray-200">Next &raquo;</span>@endif
            </div>
        </div>
        @endif
    </div>

@endsection
