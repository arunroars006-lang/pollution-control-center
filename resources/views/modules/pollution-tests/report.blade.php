@extends('layouts.app')
@section('title', 'PUC Test Report')

@section('content')

    <div class="page-hero bg-gradient-to-br from-slate-700 via-slate-800 to-gray-900 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/><circle cx="40" cy="190" r="80" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('pollution-tests.index') }}" class="hover:text-white">PUC Tests</a><span>/</span><span class="text-white font-medium">Report</span></nav>
                <h1 class="hero-title">Vehicle Pollution Test Report</h1>
                <p class="hero-subtitle">Summary of emission test results, pass/fail analysis, and vehicle type breakdown.</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white/20 text-white border border-white/30 font-medium text-sm px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all self-start sm:self-auto no-print">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / PDF
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-6 no-print">
        <div class="card-body py-4">
            <form method="GET" action="{{ route('pollution-tests.report') }}" class="flex flex-wrap gap-3 items-end">
                <div class="min-w-[180px]">
                    <label class="form-label text-xs">Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($centers as $c)<option value="{{ $c->id }}" {{ ($filters['center_id']??'')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach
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
                        <option value="">All</option>
                        <option value="pass" {{ ($filters['result']??'')==='pass'?'selected':'' }}>Pass</option>
                        <option value="fail" {{ ($filters['result']??'')==='fail'?'selected':'' }}>Fail</option>
                    </select>
                </div>
                <div class="min-w-[130px]">
                    <label class="form-label text-xs">Fuel Type</label>
                    <select name="fuel_type" class="form-select">
                        <option value="">All Fuels</option>
                        @foreach(\App\Models\Vehicle::fuelTypes() as $k=>$v)<option value="{{ $k }}" {{ ($filters['fuel_type']??'')===$k?'selected':'' }}>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div class="flex gap-2 pb-0.5">
                    <button type="submit" class="btn-primary">Generate</button>
                    @if(array_filter($filters))<a href="{{ route('pollution-tests.report') }}" class="btn-secondary">Clear</a>@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-slate-100"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $total }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Total Tests</p></div>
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
                <p class="text-base font-bold {{ $pass_rate >= 80 ? 'text-green-600' : ($pass_rate >= 60 ? 'text-amber-600' : 'text-red-600') }}">%</p>
            </div>
            <div><p class="text-3xl font-bold {{ $pass_rate >= 80 ? 'text-green-700' : ($pass_rate >= 60 ? 'text-amber-700' : 'text-red-700') }}">{{ $pass_rate }}%</p><p class="text-xs font-medium text-gray-500 mt-0.5">Pass Rate</p></div>
        </div>
    </div>

    {{-- Pass Rate Bar --}}
    @if($total > 0)
    <div class="card mb-6">
        <div class="card-body py-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-gray-700">Overall Pass Rate</h3>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>Pass ({{ $passed }})</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span>Fail ({{ $failed }})</span>
                </div>
            </div>
            <div class="h-5 w-full rounded-full bg-gray-100 overflow-hidden flex">
                @if($passed > 0)<div class="h-full bg-green-500" style="width:{{ round($passed/$total*100) }}%"></div>@endif
                @if($failed > 0)<div class="h-full bg-red-400" style="width:{{ round($failed/$total*100) }}%"></div>@endif
            </div>
        </div>
    </div>

    {{-- Breakdown --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">By Fuel Type</h3></div>
            <div class="card-body space-y-3">
                @foreach($by_fuel as $fuel => $data)
                @php $pct = $data['count'] > 0 ? round($data['count']/$total*100) : 0; $rate = $data['count'] > 0 ? round($data['passed']/$data['count']*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700 uppercase">{{ $fuel }}</span>
                        <span class="text-gray-500">{{ $data['count'] }} tests · <span class="{{ $rate >= 80 ? 'text-green-600' : ($rate >= 60 ? 'text-amber-600' : 'text-red-600') }} font-bold">{{ $rate }}% pass</span></span>
                    </div>
                    <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden flex">
                        <div class="h-full bg-green-500 rounded-full" style="width:{{ round($data['passed']/$data['count']*100) }}%"></div>
                        <div class="h-full bg-red-400" style="width:{{ round(($data['count']-$data['passed'])/$data['count']*100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">By Vehicle Type</h3></div>
            <div class="card-body space-y-3">
                @foreach($by_type as $type => $count)
                @php $pct = $total > 0 ? round($count/$total*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700">{{ $type }}</span>
                        <span class="text-gray-500">{{ $count }} ({{ $pct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Detailed Table --}}
    <div class="card">
        <div class="card-header">
            <div><h3 class="text-base font-bold text-gray-900">Detailed Records</h3><p class="text-xs text-gray-400 mt-0.5">{{ $total }} records</p></div>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>#</th><th>Test Date</th><th>Reg. No.</th><th>Vehicle</th><th>Fuel</th><th>Center</th><th>CO%</th><th>HC ppm</th><th>Smoke</th><th>Result</th><th>Certificate</th><th>Valid Until</th>
                </tr></thead>
                <tbody>
                    @forelse($records as $i => $rec)
                    <tr>
                        <td class="text-gray-300 text-xs font-mono">{{ str_pad($i+1,3,'0',STR_PAD_LEFT) }}</td>
                        <td class="font-medium text-xs text-gray-800">{{ $rec->test_date->format('d M Y') }}</td>
                        <td><a href="{{ route('vehicles.show', $rec->vehicle_id) }}" class="font-bold font-mono text-emerald-600 hover:underline text-xs">{{ $rec->vehicle?->registration_number }}</a></td>
                        <td class="text-xs text-gray-600">{{ $rec->vehicle?->make }} {{ $rec->vehicle?->model }}</td>
                        <td><span class="inline-flex px-2 py-0.5 rounded bg-blue-50 border border-blue-200 text-blue-700 text-[10px] font-bold uppercase">{{ $rec->vehicle?->fuel_type }}</span></td>
                        <td class="text-xs text-gray-500">{{ $rec->center?->name ?? '—' }}</td>
                        <td class="text-xs {{ $rec->co_limit && $rec->co_percentage > $rec->co_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">{{ $rec->co_percentage !== null ? $rec->co_percentage.'%' : '—' }}</td>
                        <td class="text-xs {{ $rec->hc_limit && $rec->hc_ppm > $rec->hc_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">{{ $rec->hc_ppm !== null ? $rec->hc_ppm : '—' }}</td>
                        <td class="text-xs {{ $rec->smoke_limit && $rec->smoke_opacity > $rec->smoke_limit ? 'text-red-600 font-bold' : 'text-gray-600' }}">{{ $rec->smoke_opacity !== null ? $rec->smoke_opacity.' '.$rec->smoke_unit : '—' }}</td>
                        <td><span class="{{ $rec->result_badge_class }} font-bold">{{ strtoupper($rec->result) }}</span></td>
                        <td class="font-mono text-[10px] text-gray-500">{{ $rec->certificate_number ?? '—' }}</td>
                        <td class="text-xs {{ $rec->valid_until && $rec->valid_until->isPast() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">{{ $rec->valid_until?->format('d M Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="12" class="text-center py-10 text-gray-400 text-sm">No records match the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($total > 0)
        <div class="card-footer text-xs text-gray-400 flex justify-between">
            <span>Total: {{ $total }} · Passed: {{ $passed }} · Failed: {{ $failed }} · Pass Rate: {{ $pass_rate }}%</span>
            <span>Generated: {{ now()->format('d M Y, H:i A') }}</span>
        </div>
        @endif
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            .page-hero { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>

@endsection
