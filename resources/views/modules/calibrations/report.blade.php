@extends('layouts.app')
@section('title', 'Calibration Report')

@section('content')

    <div class="page-hero bg-gradient-to-br from-slate-700 via-slate-800 to-gray-900 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/><circle cx="40" cy="190" r="80" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('calibrations.index') }}" class="hover:text-white">Calibrations</a><span>/</span><span class="text-white font-medium">Report</span></nav>
                <h1 class="hero-title">Calibration Compliance Report</h1>
                <p class="hero-subtitle">Analyser calibration performance report — pass/fail analysis, drift trends, and compliance status.</p>
            </div>
            <div class="flex gap-2 self-start sm:self-auto">
                <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white/20 text-white border border-white/30 font-medium text-sm px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print / PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-6 no-print">
        <div class="card-header">
            <h3 class="text-sm font-bold text-gray-700">Report Filters</h3>
            <p class="text-xs text-gray-400">Narrow the report scope</p>
        </div>
        <div class="card-body py-4">
            <form method="GET" action="{{ route('calibrations.report') }}" class="flex flex-wrap gap-3 items-end">
                <div class="min-w-[180px]">
                    <label class="form-label text-xs">Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($centers as $c)<option value="{{ $c->id }}" {{ ($filters['center_id']??'')==$c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[180px]">
                    <label class="form-label text-xs">Analyser</label>
                    <select name="analyser_id" class="form-select">
                        <option value="">All Analysers</option>
                        @foreach($analysers as $a)<option value="{{ $a->id }}" {{ ($filters['analyser_id']??'')==$a->id ? 'selected' : '' }}>{{ $a->name }}</option>@endforeach
                    </select>
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Date From</label>
                    <input type="date" name="date_from" class="form-input" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Date To</label>
                    <input type="date" name="date_to" class="form-input" value="{{ $filters['date_to'] ?? '' }}">
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Result</label>
                    <select name="result" class="form-select">
                        <option value="">All Results</option>
                        <option value="pass" {{ ($filters['result']??'')==='pass'?'selected':'' }}>Pass</option>
                        <option value="fail" {{ ($filters['result']??'')==='fail'?'selected':'' }}>Fail</option>
                        <option value="conditional" {{ ($filters['result']??'')==='conditional'?'selected':'' }}>Conditional</option>
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary">Generate Report</button>
                    @if(array_filter($filters))<a href="{{ route('calibrations.report') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Report Header (for print) --}}
    <div class="hidden print:block text-center mb-8 pb-6 border-b-2 border-gray-300">
        <h1 class="text-2xl font-bold text-gray-900">Analyser Calibration Compliance Report</h1>
        <p class="text-sm text-gray-500 mt-1">Generated on {{ now()->format('d M Y, H:i A') }}</p>
        @if(array_filter($filters))<p class="text-sm text-gray-500">Filters: {{ collect($filters)->filter()->map(fn($v,$k) => "$k: $v")->join(' | ') }}</p>@endif
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-slate-100"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $total }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Records</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-green-700">{{ $passed }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Passed</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-100"><svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <div><p class="text-3xl font-bold text-red-700">{{ $failed }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Failed</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon {{ $pass_rate >= 80 ? 'bg-green-100' : ($pass_rate >= 60 ? 'bg-amber-100' : 'bg-red-100') }}">
                <p class="text-xl font-bold {{ $pass_rate >= 80 ? 'text-green-600' : ($pass_rate >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $pass_rate }}%</p>
            </div>
            <div>
                <p class="text-3xl font-bold {{ $pass_rate >= 80 ? 'text-green-700' : ($pass_rate >= 60 ? 'text-amber-700' : 'text-red-700') }}">{{ $pass_rate }}%</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Overall Pass Rate</p>
            </div>
        </div>
    </div>

    {{-- Pass Rate Visual --}}
    @if($total > 0)
    <div class="card mb-6">
        <div class="card-body py-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-gray-700">Pass Rate Overview</h3>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>Pass ({{ $passed }})</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span>Fail ({{ $failed }})</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span>Conditional ({{ $total - $passed - $failed }})</span>
                </div>
            </div>
            <div class="h-5 w-full rounded-full bg-gray-100 overflow-hidden flex">
                @if($passed > 0)<div class="h-full bg-green-500 transition-all" style="width:{{ $total > 0 ? round($passed/$total*100) : 0 }}%" title="Pass: {{ $passed }}"></div>@endif
                @if(($total-$passed-$failed) > 0)<div class="h-full bg-amber-400 transition-all" style="width:{{ $total > 0 ? round(($total-$passed-$failed)/$total*100) : 0 }}%" title="Conditional"></div>@endif
                @if($failed > 0)<div class="h-full bg-red-400 transition-all" style="width:{{ $total > 0 ? round($failed/$total*100) : 0 }}%" title="Fail: {{ $failed }}"></div>@endif
            </div>
        </div>
    </div>
    @endif

    {{-- Summary by Analyser --}}
    @if($by_analyser->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Performance by Analyser</h3></div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead><tr><th>Analyser</th><th class="text-center">Total</th><th class="text-center">Pass</th><th class="text-center">Fail</th><th class="text-center">Rate</th></tr></thead>
                    <tbody>
                        @foreach($by_analyser as $id => $a)
                        <tr>
                            <td class="font-medium text-gray-800">{{ $a['name'] }}</td>
                            <td class="text-center text-gray-700">{{ $a['count'] }}</td>
                            <td class="text-center"><span class="badge-green">{{ $a['passed'] }}</span></td>
                            <td class="text-center"><span class="{{ $a['failed'] > 0 ? 'badge-red' : 'badge-gray' }}">{{ $a['failed'] }}</span></td>
                            <td class="text-center">
                                @php $rate = $a['count'] > 0 ? round($a['passed']/$a['count']*100) : 0; @endphp
                                <span class="font-bold {{ $rate >= 80 ? 'text-green-600' : ($rate >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $rate }}%</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">By Calibration Type</h3></div>
            <div class="card-body space-y-3">
                @foreach($by_type as $type => $count)
                @php $label = \App\Models\CalibrationRecord::types()[$type] ?? $type; $pct = $total > 0 ? round($count/$total*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-600 font-medium">{{ $label }}</span>
                        <span class="text-gray-500">{{ $count }} ({{ $pct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-violet-500 rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Detailed Records Table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">Detailed Calibration Records</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $total }} records in this report</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>#</th><th>Date</th><th>Analyser</th><th>Center</th><th>Type</th><th>Technician</th><th>Before</th><th>After</th><th>Drift</th><th>Result</th><th>Next Due</th>
                </tr></thead>
                <tbody>
                    @forelse($records as $i => $rec)
                    <tr>
                        <td class="text-gray-300 text-xs font-mono">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</td>
                        <td class="font-medium text-gray-800">{{ $rec->calibration_date->format('d M Y') }}</td>
                        <td>
                            <p class="text-sm font-medium">{{ $rec->analyser?->name }}</p>
                            <span class="text-[10px] text-cyan-600 font-mono">{{ $rec->analyser?->type }}</span>
                        </td>
                        <td class="text-xs text-gray-500">{{ $rec->analyser?->center?->name ?? '—' }}</td>
                        <td><span class="badge-indigo text-[10px]">{{ \App\Models\CalibrationRecord::types()[$rec->calibration_type] ?? $rec->calibration_type }}</span></td>
                        <td class="text-xs text-gray-600">{{ $rec->technician_name ?? '—' }}</td>
                        <td class="text-xs text-gray-500">{{ $rec->reading_before !== null ? number_format($rec->reading_before,3) : '—' }}</td>
                        <td class="text-xs font-semibold text-gray-800">{{ $rec->reading_after !== null ? number_format($rec->reading_after,3) : '—' }}</td>
                        <td>
                            @if($rec->drift_percentage !== null)
                            <span class="{{ $rec->drift_percentage > 5 ? 'text-red-600 font-bold' : ($rec->drift_percentage > 2 ? 'text-amber-600' : 'text-green-600') }} text-xs">
                                {{ number_format($rec->drift_percentage,2) }}%
                            </span>
                            @else <span class="text-gray-300 text-xs">—</span> @endif
                        </td>
                        <td><span class="{{ $rec->result_badge_class }}">{{ ucfirst($rec->result) }}</span></td>
                        <td class="text-xs {{ $rec->next_due_date && $rec->next_due_date->isPast() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                            {{ $rec->next_due_date?->format('d M Y') ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="text-center py-16 text-gray-400">
                        <p class="text-sm font-medium">No records match the selected filters.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($total > 0)
        <div class="card-footer text-xs text-gray-400 flex items-center justify-between">
            <span>Total: {{ $total }} records · Passed: {{ $passed }} · Failed: {{ $failed }} · Pass rate: {{ $pass_rate }}%</span>
            <span>Report generated: {{ now()->format('d M Y, H:i A') }}</span>
        </div>
        @endif
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            .page-hero { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: white; }
        }
    </style>

@endsection
