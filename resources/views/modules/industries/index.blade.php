@extends('layouts.app')
@section('title', 'Industries')

@section('content')
<div class="page-hero bg-gradient-to-br from-indigo-900 via-purple-900 to-violet-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-300 mb-1">Compliance</p>
            <h1 class="text-3xl font-bold text-white">Industries</h1>
            <p class="text-sm text-indigo-200 mt-1 opacity-80">Industrial emission compliance registry</p>
        </div>
        <a href="{{ route('industries.create') }}" class="inline-flex items-center gap-2 bg-indigo-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-indigo-600 transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Register Industry
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
    <div class="stat-card"><div class="stat-icon bg-indigo-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-green-50 to-green-100/50">
        <div class="stat-icon bg-green-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><p class="text-2xl font-bold text-green-700">{{ $stats['compliant'] }}</p><p class="text-xs text-gray-500">Compliant</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-red-50 to-red-100/50">
        <div class="stat-icon bg-red-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><p class="text-2xl font-bold text-red-700">{{ $stats['non_compliant'] }}</p><p class="text-xs text-gray-500">Non-Compliant</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-yellow-50 to-yellow-100/50">
        <div class="stat-icon bg-yellow-500"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><p class="text-2xl font-bold text-yellow-700">{{ $stats['under_review'] }}</p><p class="text-xs text-gray-500">Under Review</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-orange-50 to-orange-100/50">
        <div class="stat-icon bg-orange-500"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
        <div><p class="text-2xl font-bold text-orange-600">{{ $stats['consent_expiring'] }}</p><p class="text-xs text-gray-500">Consent Expiring</p></div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card mb-4">
    <div class="card-body flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or registration…" class="form-input flex-1 min-w-[200px]">
        <select name="type" class="form-input w-52"><option value="">All Types</option>@foreach($types as $k => $v)<option value="{{ $k }}" @selected(request('type')===$k)>{{ $v }}</option>@endforeach</select>
        <select name="compliance" class="form-input w-44"><option value="">All Status</option>@foreach($statuses as $k => $v)<option value="{{ $k }}" @selected(request('compliance')===$k)>{{ $v }}</option>@endforeach</select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('industries.index') }}" class="btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Industry</th><th>Type</th><th>Registration</th><th>Center</th><th>Consent Valid Until</th><th>Compliance</th><th>Last Inspection</th><th class="text-right pr-6">Actions</th></tr></thead>
            <tbody>
                @forelse($industries as $i)
                <tr>
                    <td>
                        <div class="font-semibold text-gray-900">{{ $i->name }}</div>
                        <div class="text-xs text-gray-400">{{ Str::limit($i->address, 35) }}</div>
                    </td>
                    <td class="text-xs text-gray-600">{{ $types[$i->industry_type] ?? $i->industry_type }}</td>
                    <td class="font-mono text-xs text-gray-500">{{ $i->registration_number ?? '—' }}</td>
                    <td class="text-xs text-gray-500">{{ $i->center?->name ?? '—' }}</td>
                    <td>
                        @if($i->consent_valid_until)
                            @php $cs = $i->consent_status; @endphp
                            <div class="text-xs font-medium {{ $cs === 'expired' ? 'text-red-600' : ($cs === 'expiring' ? 'text-orange-600' : 'text-green-600') }}">
                                {{ $i->consent_valid_until->format('d M Y') }}
                            </div>
                            <div class="text-[10px] text-gray-400">{{ $i->consent_number }}</div>
                        @else <span class="text-gray-300 text-xs">Not set</span> @endif
                    </td>
                    <td><span class="{{ $i->compliance_badge_class }}">{{ $statuses[$i->compliance_status] ?? $i->compliance_status }}</span></td>
                    <td class="text-xs text-gray-500">{{ $i->latestInspection?->inspection_date?->format('d M Y') ?? '—' }}</td>
                    <td class="text-right pr-6">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('industries.show', $i) }}" class="p-1.5 rounded-lg text-indigo-500 hover:bg-indigo-50" title="View"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="{{ route('inspections.create', ['industry_id'=>$i->id]) }}" class="p-1.5 rounded-lg text-emerald-500 hover:bg-emerald-50" title="New Inspection"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></a>
                            <a href="{{ route('industries.edit', $i) }}" class="p-1.5 rounded-lg text-blue-500 hover:bg-blue-50" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form method="POST" action="{{ route('industries.destroy', $i) }}" onsubmit="return confirm('Remove this industry?')">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-12 text-sm text-gray-400">No industries registered. <a href="{{ route('industries.create') }}" class="text-indigo-600 hover:underline">Register first →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($industries->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $industries->links() }}</div>@endif
</div>
@endsection
