@extends('layouts.app')
@section('title', 'Inspection — '.$inspection->industry?->name)

@section('content')
<div class="page-hero bg-gradient-to-br from-violet-900 via-purple-900 to-fuchsia-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('inspections.index') }}" class="inline-flex items-center gap-1.5 text-xs text-violet-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Inspections</a>
            <h1 class="text-3xl font-bold text-white">Inspection Report</h1>
            <p class="text-sm text-violet-200 mt-1 opacity-80">{{ $inspection->industry?->name }} · {{ $inspection->inspection_date->format('d M Y') }}</p>
        </div>
        <div class="flex gap-2">
            <span class="{{ $inspection->compliance_badge_class }} text-sm px-3 py-1.5">{{ \App\Models\Inspection::complianceStatuses()[$inspection->compliance_status] ?? '' }}</span>
            <a href="{{ route('inspections.edit', $inspection) }}" class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">Edit</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Inspection Info</h3></div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Industry</span><a href="{{ route('industries.show', $inspection->industry_id) }}" class="text-indigo-600 hover:underline font-medium">{{ $inspection->industry?->name }}</a></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Date</span><span class="font-medium">{{ $inspection->inspection_date->format('d M Y') }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Type</span><span class="badge-blue text-[10px]">{{ \App\Models\Inspection::inspectionTypes()[$inspection->inspection_type] ?? '' }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Status</span><span class="{{ $inspection->status_badge_class }}">{{ ucfirst($inspection->status) }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Inspector</span><span class="font-medium">{{ $inspection->inspector?->name ?? '—' }}</span></div>
            <div class="flex justify-between py-1.5"><span class="text-gray-500">Report No.</span><span class="font-mono text-xs">{{ $inspection->report_number ?? '—' }}</span></div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        @if($inspection->findings)
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Findings / Observations</h3></div>
            <div class="card-body"><p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $inspection->findings }}</p></div>
        </div>
        @endif

        @if($inspection->violations)
        <div class="card border-red-200">
            <div class="card-header"><h3 class="text-sm font-bold text-red-700">Violations Noted</h3></div>
            <div class="card-body"><p class="text-sm text-red-700 whitespace-pre-wrap bg-red-50 p-3 rounded-lg">{{ $inspection->violations }}</p></div>
        </div>
        @endif

        @if($inspection->action_required)
        <div class="card border-amber-200">
            <div class="card-header"><h3 class="text-sm font-bold text-amber-700">Action Required</h3>
                @if($inspection->action_deadline)<span class="text-xs {{ $inspection->action_deadline->isPast() ? 'text-red-500 font-bold' : 'text-amber-500' }}">Deadline: {{ $inspection->action_deadline->format('d M Y') }}</span>@endif
            </div>
            <div class="card-body"><p class="text-sm text-amber-800 whitespace-pre-wrap bg-amber-50 p-3 rounded-lg">{{ $inspection->action_required }}</p></div>
        </div>
        @endif

        @if($inspection->follow_up_required)
        <div class="card border-blue-200">
            <div class="card-header"><h3 class="text-sm font-bold text-blue-700">Follow-Up Required</h3>
                @if($inspection->follow_up_date)<span class="text-xs {{ $inspection->follow_up_date->isPast() ? 'text-red-500 font-bold' : 'text-blue-500' }}">{{ $inspection->follow_up_date->format('d M Y') }}</span>@endif
            </div>
        </div>
        @endif
    </div>
</div>

@if($inspection->notes)
<div class="card"><div class="card-header"><h3 class="text-sm font-bold text-gray-900">Notes</h3></div><div class="card-body"><p class="text-sm text-gray-700">{{ $inspection->notes }}</p></div></div>
@endif
@endsection
