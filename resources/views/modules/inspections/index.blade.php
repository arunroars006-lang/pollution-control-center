@extends('layouts.app')
@section('title', 'Inspections')

@section('content')
<div class="page-hero bg-gradient-to-br from-violet-900 via-purple-900 to-fuchsia-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-violet-300 mb-1">Compliance</p>
            <h1 class="text-3xl font-bold text-white">Inspections</h1>
            <p class="text-sm text-violet-200 mt-1 opacity-80">Field inspection records and compliance reports</p>
        </div>
        <a href="{{ route('inspections.create') }}" class="inline-flex items-center gap-2 bg-violet-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-violet-600 transition-all shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Inspection
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
    <div class="stat-card"><div class="stat-icon bg-violet-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-green-50 to-green-100/50"><div class="stat-icon bg-green-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
        <div><p class="text-2xl font-bold text-green-700">{{ $stats['completed'] }}</p><p class="text-xs text-gray-500">Completed</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-blue-50 to-blue-100/50"><div class="stat-icon bg-blue-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
        <div><p class="text-2xl font-bold text-blue-700">{{ $stats['scheduled'] }}</p><p class="text-xs text-gray-500">Scheduled</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-red-50 to-red-100/50"><div class="stat-icon bg-red-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
        <div><p class="text-2xl font-bold text-red-700">{{ $stats['non_compliant'] }}</p><p class="text-xs text-gray-500">Non-Compliant</p></div>
    </div>
    <div class="stat-card bg-gradient-to-br from-amber-50 to-amber-100/50"><div class="stat-icon bg-amber-500"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><p class="text-2xl font-bold text-amber-700">{{ $stats['follow_up_pending'] }}</p><p class="text-xs text-gray-500">Follow-Up Due</p></div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="card mb-4">
    <div class="card-body flex flex-wrap gap-3">
        <select name="industry_id" class="form-input w-52"><option value="">All Industries</option>@foreach($industries as $i)<option value="{{ $i->id }}" @selected(request('industry_id')==$i->id)>{{ $i->name }}</option>@endforeach</select>
        <select name="type" class="form-input w-40"><option value="">All Types</option>@foreach($types as $k => $v)<option value="{{ $k }}" @selected(request('type')===$k)>{{ $v }}</option>@endforeach</select>
        <select name="status" class="form-input w-40"><option value="">All Status</option><option value="scheduled" @selected(request('status')==='scheduled')>Scheduled</option><option value="in_progress" @selected(request('status')==='in_progress')>In Progress</option><option value="completed" @selected(request('status')==='completed')>Completed</option><option value="cancelled" @selected(request('status')==='cancelled')>Cancelled</option></select>
        <select name="compliance" class="form-input w-48"><option value="">All Compliance</option>@foreach($compStatuses as $k => $v)<option value="{{ $k }}" @selected(request('compliance')===$k)>{{ $v }}</option>@endforeach</select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('inspections.index') }}" class="btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Date</th><th>Industry</th><th>Type</th><th>Inspector</th><th>Status</th><th>Compliance</th><th>Follow-Up</th><th>Report No.</th><th class="text-right pr-6">Actions</th></tr></thead>
            <tbody>
                @forelse($inspections as $ins)
                <tr>
                    <td class="font-medium text-sm">{{ $ins->inspection_date->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('industries.show', $ins->industry_id) }}" class="font-semibold text-indigo-600 hover:underline text-sm">{{ $ins->industry?->name }}</a>
                    </td>
                    <td><span class="badge-blue text-[10px]">{{ $types[$ins->inspection_type] ?? $ins->inspection_type }}</span></td>
                    <td class="text-xs text-gray-600">{{ $ins->inspector?->name ?? '—' }}</td>
                    <td><span class="{{ $ins->status_badge_class }}">{{ ucfirst($ins->status) }}</span></td>
                    <td><span class="{{ $ins->compliance_badge_class }}">{{ $compStatuses[$ins->compliance_status] ?? $ins->compliance_status }}</span></td>
                    <td class="text-xs">
                        @if($ins->follow_up_required)
                            <span class="{{ $ins->follow_up_date && $ins->follow_up_date->isPast() ? 'text-red-600 font-bold' : 'text-amber-600' }}">
                                {{ $ins->follow_up_date?->format('d M Y') ?? 'Pending' }}
                            </span>
                        @else<span class="text-gray-300">—</span>@endif
                    </td>
                    <td class="font-mono text-xs text-gray-400">{{ $ins->report_number ?? '—' }}</td>
                    <td class="text-right pr-6">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('inspections.show', $ins) }}" class="p-1.5 rounded-lg text-violet-500 hover:bg-violet-50" title="View"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="{{ route('inspections.edit', $ins) }}" class="p-1.5 rounded-lg text-blue-500 hover:bg-blue-50" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form method="POST" action="{{ route('inspections.destroy', $ins) }}" onsubmit="return confirm('Delete this inspection?')">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-12 text-sm text-gray-400">No inspections found. <a href="{{ route('inspections.create') }}" class="text-violet-600 hover:underline">Schedule first inspection →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inspections->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $inspections->links() }}</div>@endif
</div>
@endsection
