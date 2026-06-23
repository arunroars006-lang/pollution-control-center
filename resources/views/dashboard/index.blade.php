@extends('layouts.app')
@section('title', 'Analytics Dashboard')

@section('content')

    {{-- Hero ──────────────────────────────────────────────────────────────── --}}
    <div class="page-hero bg-gradient-to-br from-gray-900 via-blue-950 to-indigo-950 mb-6">
        <div class="absolute inset-0 opacity-5"><svg class="w-full h-full" viewBox="0 0 800 300" fill="none"><circle cx="700" cy="-30" r="260" fill="white"/><circle cx="80" cy="330" r="160" fill="white"/><circle cx="400" cy="150" r="80" fill="white"/></svg></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 mb-1">Pollution Control Center</p>
                <h1 class="text-3xl font-bold text-white">Analytics Dashboard</h1>
                <p class="text-sm text-blue-200 mt-1 opacity-80">Live operational data — {{ now()->format('l, d M Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('pollution-tests.create') }}" class="inline-flex items-center gap-2 bg-emerald-500 text-white font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-emerald-600 transition-all shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    New Test Entry
                </a>
            </div>
        </div>
    </div>

    {{-- Alerts ─────────────────────────────────────────────────────────────── --}}
    @if($overdueAnalysers > 0 || $expiringCerts > 0)
    <div class="flex flex-wrap gap-3 mb-6">
        @if($overdueAnalysers > 0)
        <a href="{{ route('analysers.index', ['status'=>'overdue']) }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium hover:bg-red-100 transition-colors">
            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            <strong>{{ $overdueAnalysers }}</strong> analyser(s) overdue for calibration
        </a>
        @endif
        @if($dueSoonAnalysers > 0)
        <a href="{{ route('analysers.index', ['status'=>'due-soon']) }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-sm font-medium hover:bg-amber-100 transition-colors">
            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <strong>{{ $dueSoonAnalysers }}</strong> analyser(s) due within 14 days
        </a>
        @endif
        @if($expiringCerts > 0)
        <a href="{{ route('pollution-tests.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-orange-50 border border-orange-200 text-orange-700 text-sm font-medium hover:bg-orange-100 transition-colors">
            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <strong>{{ $expiringCerts }}</strong> PUC certificate(s) expiring in 30 days
        </a>
        @endif
    </div>
    @endif

    {{-- ROW 1: Today's KPIs ─────────────────────────────────────────────── --}}
    <div class="mb-2">
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Today's Performance</p>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="stat-card col-span-2 lg:col-span-1 bg-gradient-to-br from-blue-50 to-blue-100/50">
            <div class="stat-icon bg-blue-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div><p class="text-3xl font-bold text-gray-900">{{ $todayTests }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Tests Today</p></div>
        </div>
        <div class="stat-card bg-gradient-to-br from-green-50 to-green-100/50">
            <div class="stat-icon bg-green-600"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
            <div><p class="text-3xl font-bold text-green-700">{{ $todayPassed }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Passed</p></div>
        </div>
        <div class="stat-card bg-gradient-to-br from-red-50 to-red-100/50">
            <div class="stat-icon bg-red-500"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></div>
            <div><p class="text-3xl font-bold text-red-700">{{ $todayFailed }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Failed</p></div>
        </div>
        <div class="stat-card bg-gradient-to-br from-emerald-50 to-emerald-100/50">
            <div class="stat-icon bg-emerald-600">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 002 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div><p class="text-3xl font-bold text-emerald-700">₹{{ number_format($todayRevenue, 0) }}</p><p class="text-xs font-medium text-gray-500 mt-0.5">Revenue Today</p></div>
        </div>
        <div class="stat-card bg-gradient-to-br from-violet-50 to-violet-100/50">
            <div class="stat-icon {{ $todayPassRate >= 80 ? 'bg-green-500' : ($todayPassRate >= 60 ? 'bg-amber-500' : 'bg-red-500') }}">
                <p class="text-xs font-black text-white">%</p>
            </div>
            <div>
                <p class="text-3xl font-bold {{ $todayPassRate >= 80 ? 'text-green-700' : ($todayPassRate >= 60 ? 'text-amber-700' : 'text-red-700') }}">{{ $todayPassRate }}%</p>
                <p class="text-xs font-medium text-gray-500 mt-0.5">Pass Rate Today</p>
            </div>
        </div>
    </div>

    {{-- ROW 2: This Month + 7-day chart ────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

        {{-- Month Summary --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">{{ now()->format('F Y') }}</h3><span class="badge-blue">This Month</span></div>
            <div class="card-body space-y-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Total Tests</span>
                    <span class="text-xl font-bold text-gray-900">{{ $monthTests }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Revenue</span>
                    <span class="text-xl font-bold text-emerald-700">₹{{ number_format($monthRevenue, 0) }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-500">Pass Rate</span>
                    <span class="text-xl font-bold {{ $monthPassRate >= 80 ? 'text-green-700' : ($monthPassRate >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $monthPassRate }}%</span>
                </div>
                <div class="pt-2">
                    <div class="flex justify-between text-xs text-gray-400 mb-1.5">
                        <span>Pass</span><span>{{ $monthPassed }} / {{ $monthTests }}</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden flex">
                        @if($monthTests > 0)
                            <div class="h-full bg-green-500 rounded-l-full" style="width:{{ round($monthPassed/$monthTests*100) }}%"></div>
                            <div class="h-full bg-red-400 rounded-r-full" style="width:{{ round(($monthTests-$monthPassed)/$monthTests*100) }}%"></div>
                        @endif
                    </div>
                </div>
                {{-- Payment type breakdown --}}
                @if($revenueByPayment->count())
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-xs font-semibold text-gray-500 mb-2">Revenue by Payment Type</p>
                    @foreach($revenueByPayment as $pType => $row)
                    @php $icons=['cash'=>'💵','card'=>'💳','upi'=>'📱','online'=>'🌐','free'=>'🎁']; @endphp
                    <div class="flex items-center justify-between text-xs py-1">
                        <span class="text-gray-600">{{ $icons[$pType] ?? '💰' }} {{ \App\Models\PollutionTest::paymentTypes()[$pType] ?? $pType }}</span>
                        <div class="flex items-center gap-3">
                            <span class="text-gray-400">{{ $row->count }} tests</span>
                            <span class="font-semibold text-gray-700">₹{{ number_format($row->total ?? 0, 0) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- 7-Day Tests Bar Chart --}}
        <div class="card lg:col-span-2">
            <div class="card-header">
                <div><h3 class="text-sm font-bold text-gray-900">Tests — Last 7 Days</h3><p class="text-xs text-gray-400 mt-0.5">Daily test count and pass/fail split</p></div>
            </div>
            <div class="card-body">
                <div class="flex items-end justify-between gap-2 h-40">
                    @foreach($last7 as $day)
                    @php
                        $barH     = $maxDayTests > 0 ? round($day['tests']/$maxDayTests * 100) : 0;
                        $passH    = $day['tests'] > 0 ? round($day['passed']/$day['tests'] * $barH) : 0;
                        $failH    = $barH - $passH;
                        $isToday  = $day['date'] === today()->format('d M');
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-1 group relative">
                        {{-- Tooltip --}}
                        <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] rounded px-2 py-1 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                            {{ $day['date'] }}: {{ $day['tests'] }} tests · ₹{{ number_format($day['revenue'], 0) }}
                        </div>
                        {{-- Bar --}}
                        <div class="w-full flex flex-col justify-end rounded-t-md overflow-hidden" style="height:120px">
                            @if($day['tests'] > 0)
                                <div class="w-full bg-red-300 rounded-t-none" style="height:{{ $failH }}%"></div>
                                <div class="w-full bg-green-500 {{ $isToday ? 'opacity-100' : 'opacity-70' }}" style="height:{{ $passH }}%"></div>
                            @else
                                <div class="w-full bg-gray-100 rounded-t-md" style="height:15px"></div>
                            @endif
                        </div>
                        {{-- Value --}}
                        <span class="text-xs font-bold {{ $isToday ? 'text-blue-600' : 'text-gray-500' }}">{{ $day['tests'] ?: '' }}</span>
                        {{-- Label --}}
                        <span class="text-[10px] font-semibold {{ $isToday ? 'text-blue-600 underline' : 'text-gray-400' }}">{{ $day['label'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-50">
                    <span class="flex items-center gap-1.5 text-xs text-gray-500"><span class="w-3 h-3 rounded-sm bg-green-500 opacity-70"></span>Pass</span>
                    <span class="flex items-center gap-1.5 text-xs text-gray-500"><span class="w-3 h-3 rounded-sm bg-red-300"></span>Fail</span>
                    <span class="ml-auto text-xs text-gray-400">Hover bars for details</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 3: Revenue chart + Fuel + Vehicle type ──────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

        {{-- 7-day Revenue Chart --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Revenue — Last 7 Days</h3></div>
            <div class="card-body space-y-2">
                @foreach($last7 as $day)
                @php $pct = $maxDayRevenue > 0 ? round($day['revenue']/$maxDayRevenue * 100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-0.5">
                        <span class="text-gray-500 font-medium {{ $day['date'] === today()->format('d M') ? 'text-blue-600 font-bold' : '' }}">{{ $day['label'] }} <span class="text-gray-300">{{ $day['date'] }}</span></span>
                        <span class="font-semibold text-gray-700">{{ $day['revenue'] > 0 ? '₹'.number_format($day['revenue'],0) : '—' }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full transition-all" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
                <div class="pt-3 border-t border-gray-50 text-center">
                    <p class="text-xs text-gray-400">7-day total</p>
                    <p class="text-xl font-bold text-emerald-700">₹{{ number_format($last7->sum('revenue'), 0) }}</p>
                </div>
            </div>
        </div>

        {{-- By Fuel Type --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">By Fuel Type</h3><span class="badge-gray">This Month</span></div>
            <div class="card-body space-y-3">
                @php
                    $fuelColors = ['petrol'=>'orange','diesel'=>'gray','cng'=>'green','lpg'=>'yellow','electric'=>'cyan','hybrid'=>'blue','unknown'=>'gray'];
                    $fuelEmoji  = ['petrol'=>'⛽','diesel'=>'🛢','cng'=>'🔵','lpg'=>'🟡','electric'=>'⚡','hybrid'=>'🔋','unknown'=>'❓'];
                @endphp
                @forelse($byFuel as $fuel => $data)
                @php
                    $pct  = $maxFuelCount > 0 ? round($data['count']/$maxFuelCount*100) : 0;
                    $rate = $data['count'] > 0 ? round($data['passed']/$data['count']*100) : 0;
                    $col  = $fuelColors[$fuel] ?? 'gray';
                @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700">{{ $fuelEmoji[$fuel] ?? '⛽' }} {{ strtoupper($fuel) }}</span>
                        <div class="flex items-center gap-2 text-gray-400">
                            <span>{{ $data['count'] }} tests</span>
                            <span class="{{ $rate >= 80 ? 'text-green-600' : ($rate >= 60 ? 'text-amber-600' : 'text-red-600') }} font-bold">{{ $rate }}%</span>
                            <span class="text-emerald-600 font-medium">₹{{ number_format($data['revenue'], 0) }}</span>
                        </div>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden flex">
                        <div class="h-full bg-green-500 rounded-l-full" style="width:{{ $data['count']>0 ? round($data['passed']/$data['count']*100) : 0 }}%"></div>
                        <div class="h-full bg-red-300" style="width:{{ $data['count']>0 ? round(($data['count']-$data['passed'])/$data['count']*100) : 0 }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">No tests this month yet.</p>
                @endforelse
            </div>
        </div>

        {{-- By Vehicle Type --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">By Vehicle Type</h3><span class="badge-gray">This Month</span></div>
            <div class="card-body space-y-3">
                @php
                    $vtLabels = \App\Models\Vehicle::vehicleTypes();
                    $vtColors = ['2W'=>'blue','3W'=>'green','4W'=>'purple','LCV'=>'amber','HCV'=>'red','BUS'=>'indigo','TRACTOR'=>'yellow','OTHER'=>'gray'];
                @endphp
                @forelse($byVehicleType as $vt => $count)
                @php $pct = $maxVtCount > 0 ? round($count/$maxVtCount*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700">{{ $vt }}</span>
                        <span class="text-gray-500">{{ $count }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">No tests this month yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ROW 4: All-time + Center-wise + Calibration ─────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

        {{-- All-time totals --}}
        <div class="card bg-gradient-to-br from-slate-800 to-slate-900 text-white">
            <div class="card-header border-b border-white/10">
                <h3 class="text-sm font-bold text-white">All Time Overview</h3>
                <span class="text-xs opacity-50 text-white">Since inception</span>
            </div>
            <div class="card-body space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="text-2xl font-bold text-white">{{ number_format($totalTests) }}</p>
                        <p class="text-[10px] text-white/60 mt-0.5">Total Tests</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="text-2xl font-bold text-emerald-300">₹{{ number_format($totalRevenue, 0) }}</p>
                        <p class="text-[10px] text-white/60 mt-0.5">Total Revenue</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="text-2xl font-bold text-white">{{ number_format($totalVehicles) }}</p>
                        <p class="text-[10px] text-white/60 mt-0.5">Registered Vehicles</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="text-2xl font-bold {{ $overallRate >= 80 ? 'text-green-300' : ($overallRate >= 60 ? 'text-amber-300' : 'text-red-300') }}">{{ $overallRate }}%</p>
                        <p class="text-[10px] text-white/60 mt-0.5">Overall Pass Rate</p>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-3">
                    <p class="text-[10px] text-white/50 mb-1.5">Pass vs Fail (all time)</p>
                    <div class="h-3 rounded-full bg-white/10 overflow-hidden flex">
                        @if($totalTests > 0)
                        <div class="h-full bg-green-500" style="width:{{ round($totalPassed/$totalTests*100) }}%"></div>
                        <div class="h-full bg-red-400" style="width:{{ round(($totalTests-$totalPassed)/$totalTests*100) }}%"></div>
                        @endif
                    </div>
                    <div class="flex justify-between text-[10px] mt-1 text-white/40">
                        <span>Pass: {{ number_format($totalPassed) }}</span>
                        <span>Fail: {{ number_format($totalTests - $totalPassed) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Center-wise --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Center Performance</h3><span class="badge-gray">This Month</span></div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead><tr><th>Center</th><th class="text-center">Tests</th><th class="text-center">Rate</th><th class="text-right">Revenue</th></tr></thead>
                    <tbody>
                        @forelse($byCenter as $c)
                        <tr>
                            <td class="font-medium text-xs text-gray-800">{{ $c['name'] }}</td>
                            <td class="text-center text-xs font-bold text-gray-700">{{ $c['tests'] }}</td>
                            <td class="text-center">
                                <span class="text-xs font-bold {{ $c['rate'] >= 80 ? 'text-green-600' : ($c['rate'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $c['rate'] }}%</span>
                            </td>
                            <td class="text-right text-xs font-semibold text-emerald-600">₹{{ number_format($c['revenue'], 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-6 text-xs text-gray-400">No data this month</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Calibration status --}}
        <div class="card">
            <div class="card-header"><h3 class="text-sm font-bold text-gray-900">Analyser & Calibration</h3></div>
            <div class="card-body space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl bg-cyan-50 border border-cyan-100 text-center">
                        <p class="text-2xl font-bold text-cyan-700">{{ $calibStats['total_analysers'] }}</p>
                        <p class="text-[10px] text-cyan-600 mt-0.5">Total Analysers</p>
                    </div>
                    <div class="p-3 rounded-xl {{ $calibStats['overdue'] > 0 ? 'bg-red-50 border border-red-100' : 'bg-green-50 border border-green-100' }} text-center">
                        <p class="text-2xl font-bold {{ $calibStats['overdue'] > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $calibStats['overdue'] }}</p>
                        <p class="text-[10px] {{ $calibStats['overdue'] > 0 ? 'text-red-500' : 'text-green-500' }} mt-0.5">Overdue</p>
                    </div>
                    <div class="p-3 rounded-xl {{ $calibStats['due_soon'] > 0 ? 'bg-amber-50 border border-amber-100' : 'bg-gray-50 border border-gray-100' }} text-center">
                        <p class="text-2xl font-bold {{ $calibStats['due_soon'] > 0 ? 'text-amber-600' : 'text-gray-400' }}">{{ $calibStats['due_soon'] }}</p>
                        <p class="text-[10px] {{ $calibStats['due_soon'] > 0 ? 'text-amber-500' : 'text-gray-400' }} mt-0.5">Due Soon</p>
                    </div>
                    <div class="p-3 rounded-xl bg-violet-50 border border-violet-100 text-center">
                        <p class="text-sm font-bold text-violet-700 leading-tight">{{ $calibStats['last_calibration'] }}</p>
                        <p class="text-[10px] text-violet-500 mt-0.5">Last Calibration</p>
                    </div>
                </div>
                <div class="flex gap-2 pt-1">
                    <a href="{{ route('analysers.index') }}" class="flex-1 text-center py-2 rounded-lg bg-cyan-50 text-cyan-700 text-xs font-semibold hover:bg-cyan-100 transition-colors">Analysers</a>
                    <a href="{{ route('calibrations.index') }}" class="flex-1 text-center py-2 rounded-lg bg-violet-50 text-violet-700 text-xs font-semibold hover:bg-violet-100 transition-colors">Calibration Log</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 5: Recent Tests ─────────────────────────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-gray-900">Recent Tests</h3>
                <p class="text-xs text-gray-400 mt-0.5">Last 10 entries across all centers</p>
            </div>
            <a href="{{ route('pollution-tests.index') }}" class="text-xs text-emerald-600 hover:underline font-medium">View all →</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Time</th><th>Reg. Number</th><th>Vehicle</th><th>Fuel</th><th>CO%</th><th>HC</th><th>Smoke</th><th>Result</th><th>Payment</th><th>Certificate</th>
                </tr></thead>
                <tbody>
                    @forelse($recentTests as $test)
                    <tr>
                        <td class="text-xs text-gray-400">
                            <div>{{ $test->test_date->format('d M') }}</div>
                            <div>{{ $test->test_time ? \Carbon\Carbon::parse($test->test_time)->format('h:i A') : '' }}</div>
                        </td>
                        <td>
                            <a href="{{ route('vehicles.show', $test->vehicle_id) }}" class="font-bold font-mono text-emerald-700 hover:underline text-xs">
                                {{ $test->vehicle?->registration_number }}
                            </a>
                        </td>
                        <td class="text-xs text-gray-500">{{ $test->vehicle?->make }} {{ $test->vehicle?->model }}</td>
                        <td><span class="inline-flex px-2 py-0.5 rounded bg-blue-50 border border-blue-200 text-blue-700 text-[10px] font-bold uppercase">{{ $test->vehicle?->fuel_type }}</span></td>
                        <td class="text-xs {{ $test->co_limit && $test->co_percentage > $test->co_limit ? 'text-red-600 font-bold' : 'text-gray-500' }}">{{ $test->co_percentage !== null ? $test->co_percentage.'%' : '—' }}</td>
                        <td class="text-xs {{ $test->hc_limit && $test->hc_ppm > $test->hc_limit ? 'text-red-600 font-bold' : 'text-gray-500' }}">{{ $test->hc_ppm !== null ? $test->hc_ppm : '—' }}</td>
                        <td class="text-xs {{ $test->smoke_limit && $test->smoke_opacity > $test->smoke_limit ? 'text-red-600 font-bold' : 'text-gray-500' }}">{{ $test->smoke_opacity !== null ? $test->smoke_opacity.' '.$test->smoke_unit : '—' }}</td>
                        <td><span class="{{ $test->result_badge_class }} font-bold">{{ strtoupper($test->result) }}</span></td>
                        <td class="text-xs">
                            @if($test->payment_type)
                            <div class="font-semibold text-gray-700">{{ $test->payment_type === 'free' ? 'Free' : '₹'.number_format($test->payment_amount ?? 0,0) }}</div>
                            <div class="text-gray-400 uppercase text-[10px]">{{ $test->payment_type }}</div>
                            @else <span class="text-gray-300">—</span> @endif
                        </td>
                        <td class="font-mono text-[10px] text-gray-400">{{ $test->certificate_number ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center py-10 text-xs text-gray-400">No tests recorded yet. <a href="{{ route('pollution-tests.create') }}" class="text-emerald-600 hover:underline">Start first test →</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
