@extends('layouts.app')
@section('title', $industry->name)

@section('content')
<div class="page-hero bg-gradient-to-br from-indigo-900 via-purple-900 to-violet-900 mb-6">
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('industries.index') }}" class="inline-flex items-center gap-1.5 text-xs text-indigo-300 hover:text-white mb-3 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back to Industries</a>
            <h1 class="text-3xl font-bold text-white">{{ $industry->name }}</h1>
            <p class="text-sm text-indigo-200 mt-1 opacity-80">{{ \App\Models\Industry::industryTypes()[$industry->industry_type] ?? '' }} · {{ $industry->center?->name ?? 'No center' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('inspections.create', ['industry_id'=>$industry->id]) }}" class="inline-flex items-center gap-2 bg-emerald-500 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-emerald-600 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Inspection
            </a>
            <a href="{{ route('industries.edit', $industry) }}" class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">Edit</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    {{-- Details --}}
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Industry Details</h3><span class="{{ $industry->compliance_badge_class }}">{{ \App\Models\Industry::complianceStatuses()[$industry->compliance_status] ?? '' }}</span></div>
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Reg. Number</span><span class="font-mono font-medium text-gray-700">{{ $industry->registration_number ?? '—' }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">GST</span><span class="font-medium text-gray-700">{{ $industry->gst_number ?? '—' }}</span></div>
            <div class="py-1.5 border-b border-gray-50"><span class="text-gray-500">Address</span><p class="font-medium text-gray-700 mt-0.5">{{ $industry->address }}</p></div>
            <div class="flex justify-between py-1.5"><span class="text-gray-500">Status</span><span class="{{ $industry->is_active ? 'badge-green' : 'badge-gray' }}">{{ $industry->is_active ? 'Active' : 'Inactive' }}</span></div>
        </div>
    </div>

    {{-- Consent --}}
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Pollution Consent</h3></div>
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Consent No.</span><span class="font-medium text-gray-700">{{ $industry->consent_number ?? '—' }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Issued On</span><span class="font-medium text-gray-700">{{ $industry->consent_issued_at?->format('d M Y') ?? '—' }}</span></div>
            <div class="py-1.5 border-b border-gray-50">
                <div class="flex justify-between">
                    <span class="text-gray-500">Valid Until</span>
                    @php $cs = $industry->consent_status; @endphp
                    <span class="font-bold {{ $cs === 'expired' ? 'text-red-600' : ($cs === 'expiring' ? 'text-orange-600' : 'text-green-600') }}">
                        {{ $industry->consent_valid_until?->format('d M Y') ?? '—' }}
                    </span>
                </div>
                @if($cs !== 'unknown')<p class="text-xs {{ $cs === 'expired' ? 'text-red-400' : ($cs === 'expiring' ? 'text-orange-400' : 'text-green-400') }} mt-0.5">{{ ucfirst($cs) }}</p>@endif
            </div>
        </div>
    </div>

    {{-- Contact --}}
    <div class="card">
        <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Contact</h3></div>
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Person</span><span class="font-medium text-gray-700">{{ $industry->contact_person ?? '—' }}</span></div>
            <div class="flex justify-between py-1.5 border-b border-gray-50"><span class="text-gray-500">Phone</span><span class="font-medium text-gray-700">{{ $industry->contact_phone ?? '—' }}</span></div>
            <div class="flex justify-between py-1.5"><span class="text-gray-500">Email</span><span class="font-medium text-gray-700">{{ $industry->contact_email ?? '—' }}</span></div>
        </div>
    </div>
</div>

{{-- Inspection History --}}
<div class="card">
    <div class="card-header">
        <h3 class="text-sm font-bold text-gray-900">Inspection History</h3>
        <a href="{{ route('inspections.create', ['industry_id'=>$industry->id]) }}" class="text-xs text-emerald-600 hover:underline">+ New Inspection</a>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Date</th><th>Type</th><th>Inspector</th><th>Status</th><th>Compliance</th><th>Report No.</th><th class="text-right pr-6">View</th></tr></thead>
            <tbody>
                @forelse($industry->inspections as $ins)
                <tr>
                    <td class="font-medium text-sm">{{ $ins->inspection_date->format('d M Y') }}</td>
                    <td><span class="badge-blue text-[10px]">{{ \App\Models\Inspection::inspectionTypes()[$ins->inspection_type] ?? $ins->inspection_type }}</span></td>
                    <td class="text-xs text-gray-600">{{ $ins->inspector?->name ?? '—' }}</td>
                    <td><span class="{{ $ins->status_badge_class }}">{{ ucfirst($ins->status) }}</span></td>
                    <td><span class="{{ $ins->compliance_badge_class }}">{{ \App\Models\Inspection::complianceStatuses()[$ins->compliance_status] ?? $ins->compliance_status }}</span></td>
                    <td class="font-mono text-xs text-gray-400">{{ $ins->report_number ?? '—' }}</td>
                    <td class="text-right pr-6">
                        <a href="{{ route('inspections.show', $ins) }}" class="p-1.5 rounded-lg text-indigo-500 hover:bg-indigo-50 inline-flex"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-8 text-xs text-gray-400">No inspections recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
