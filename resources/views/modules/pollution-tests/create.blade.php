@extends('layouts.app')
@section('title', 'New Pollution Test Entry')

@section('content')

    <div class="page-hero bg-gradient-to-br from-emerald-600 via-teal-700 to-cyan-800 mb-6">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="350" cy="10" r="130" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('pollution-tests.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div>
                <nav class="hero-breadcrumb"><a href="{{ route('pollution-tests.index') }}" class="hover:text-white">PUC Tests</a><span>/</span><span class="text-white font-medium">New Entry</span></nav>
                <h1 class="hero-title">Vehicle Pollution Test Entry</h1>
                <p class="hero-subtitle">Enter registration number to auto-fill vehicle details, then record emission readings.</p>
            </div>
        </div>
    </div>

    {{-- Emission limits reference (inline JSON for Alpine.js) --}}
    @php
    $limitsJson = json_encode([
        'petrol'   => ['BS-VI' => ['co'=>0.5,'hc'=>200],   'BS-IV' => ['co'=>0.5,'hc'=>750],   'BS-III' => ['co'=>3.5,'hc'=>1500],   'OTHER' => ['co'=>4.5,'hc'=>3000]],
        'diesel'   => ['BS-VI' => ['smoke'=>50],            'BS-IV' => ['smoke'=>65],            'BS-III' => ['smoke'=>75],            'OTHER' => ['smoke'=>75]],
        'cng'      => ['BS-VI' => ['co'=>0.5,'hc'=>200],   'BS-IV' => ['co'=>0.5,'hc'=>300],   'BS-III' => ['co'=>1.5,'hc'=>1500],   'OTHER' => ['co'=>1.5,'hc'=>1500]],
        'lpg'      => ['BS-VI' => ['co'=>0.5,'hc'=>200],   'BS-IV' => ['co'=>0.5,'hc'=>300],   'BS-III' => ['co'=>1.5,'hc'=>1500],   'OTHER' => ['co'=>1.5,'hc'=>1500]],
        'electric' => [],
        'hybrid'   => ['BS-VI' => ['co'=>0.5,'hc'=>200],   'BS-IV' => ['co'=>0.5,'hc'=>750],   'OTHER' => ['co'=>4.5,'hc'=>3000]],
    ]);
    @endphp

    <div x-data="pucEntry({{ $limitsJson }})" class="space-y-5">

        <form method="POST" action="{{ route('pollution-tests.store') }}" @submit="prepareSubmit">
            @csrf

            {{-- STEP 1: Vehicle Identification ─────────────────────────────── --}}
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        </div>
                        <div><h3 class="text-sm font-bold text-gray-900">Step 1 — Vehicle Identification</h3><p class="text-xs text-gray-400">Enter registration number to auto-load vehicle details</p></div>
                    </div>
                    <div x-show="vehicleFound" x-transition class="flex items-center gap-2 text-xs text-green-600 font-semibold bg-green-50 px-3 py-1.5 rounded-full border border-green-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Vehicle Found — Details Auto-filled
                    </div>
                </div>
                <div class="card-body space-y-5">
                    {{-- Registration Number with lookup --}}
                    <div class="flex gap-3 items-end">
                        <div class="flex-1">
                            <label class="form-label">Registration Number <span class="text-red-500">*</span></label>
                            <input type="text" name="registration_number" x-model="regNumber"
                                   @input.debounce.500ms="lookupVehicle"
                                   class="form-input uppercase font-mono text-lg tracking-widest font-bold @error('registration_number') border-red-400 @enderror"
                                   placeholder="KA-01-AB-1234" value="{{ old('registration_number', $preReg) }}"
                                   required>
                            @error('registration_number')<p class="form-error">{{ $message }}</p>@enderror
                            <p class="form-hint">Auto-searches as you type. Existing vehicle details will be filled automatically.</p>
                        </div>
                        <div x-show="loading" class="mb-3">
                            <div class="w-8 h-8 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="form-label">Vehicle Type <span class="text-red-500">*</span></label>
                            <select name="vehicle_type" x-model="vehicleType" class="form-select @error('vehicle_type') border-red-400 @enderror" required>
                                <option value="">— Select —</option>
                                @foreach(\App\Models\Vehicle::vehicleTypes() as $k=>$v)<option value="{{ $k }}">{{ $k }} — {{ explode('(', $v)[0] }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Fuel Type <span class="text-red-500">*</span></label>
                            <select name="fuel_type" x-model="fuelType" @change="onFuelChange" class="form-select @error('fuel_type') border-red-400 @enderror" required>
                                <option value="">— Select —</option>
                                @foreach(\App\Models\Vehicle::fuelTypes() as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Emission Standard</label>
                            <select name="emission_standard" x-model="emissionStd" @change="updateLimits" class="form-select">
                                @foreach(\App\Models\Vehicle::emissionStandards() as $k=>$v)<option value="{{ $k }}" {{ old('emission_standard','BS-VI')===$k?'selected':'' }}>{{ $k }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Year of Manufacture</label>
                            <input type="number" name="year_of_manufacture" x-model="yearOfMfr" class="form-input" min="1980" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                        </div>
                        <div>
                            <label class="form-label">Make / Brand</label>
                            <input type="text" name="make" x-model="make" class="form-input" placeholder="Maruti, Hyundai, Bajaj...">
                        </div>
                        <div>
                            <label class="form-label">Model</label>
                            <input type="text" name="vehicle_model" x-model="vehicleModel" class="form-input" placeholder="Swift, i20, Activa...">
                        </div>
                        <div>
                            <label class="form-label">Engine CC</label>
                            <input type="number" name="engine_capacity_cc" x-model="engineCC" class="form-input" placeholder="e.g. 1200">
                        </div>
                        <div>
                            <label class="form-label">Odometer (km)</label>
                            <input type="number" name="odometer_reading" class="form-input" placeholder="e.g. 45000">
                        </div>
                    </div>

                    {{-- Owner Details — phone is required --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" x-model="ownerName" class="form-input" placeholder="Full name">
                        </div>
                        <div>
                            <label class="form-label">
                                Mobile Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="tel" name="owner_phone" x-model="ownerPhone"
                                       class="form-input pl-10 @error('owner_phone') border-red-400 @enderror"
                                       placeholder="9876543210" required>
                                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            @error('owner_phone')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Address</label>
                            <input type="text" name="owner_address" class="form-input" placeholder="City, State">
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 2: Test Setup ───────────────────────────────────────────── --}}
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        <div><h3 class="text-sm font-bold text-gray-900">Step 2 — Test Setup</h3><p class="text-xs text-gray-400">Center, analyser, date and time</p></div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="form-label">Center <span class="text-red-500">*</span></label>
                            <select name="center_id" class="form-select @error('center_id') border-red-400 @enderror" required>
                                <option value="">— Select —</option>
                                @foreach($centers as $c)
                                    <option value="{{ $c->id }}" {{ old('center_id', $defaultCenter ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                            @error('center_id')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Analyser</label>
                            <select name="analyser_id" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($analysers as $a)<option value="{{ $a->id }}" {{ old('analyser_id')==$a->id?'selected':'' }}>{{ $a->name }} ({{ $a->type }})</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Test Date <span class="text-red-500">*</span></label>
                            <input type="date" name="test_date" class="form-input" value="{{ old('test_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Test Time</label>
                            <input type="time" name="test_time" class="form-input" value="{{ old('test_time', date('H:i')) }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 3: Emission Readings ───────────────────────────────────── --}}
            <div class="card" x-show="fuelType !== ''">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center"><svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Step 3 — Emission Readings</h3>
                            <p class="text-xs text-gray-400">Enter measured values from the analyser</p>
                        </div>
                    </div>
                    {{-- Limits badge --}}
                    <div x-show="limits !== null" class="text-xs text-gray-600 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                        <p class="font-bold text-amber-800 mb-0.5">Permissible Limits (<span x-text="emissionStd"></span>)</p>
                        <template x-if="fuelType !== 'diesel' && fuelType !== 'electric'">
                            <div class="flex gap-3">
                                <span>CO ≤ <strong x-text="limits?.co + '%'"></strong></span>
                                <span>HC ≤ <strong x-text="limits?.hc + ' ppm'"></strong></span>
                            </div>
                        </template>
                        <template x-if="fuelType === 'diesel'">
                            <span>Smoke ≤ <strong x-text="limits?.smoke + ' HSU'"></strong></span>
                        </template>
                        <template x-if="fuelType === 'electric'">
                            <span class="text-green-700">Electric vehicles are exempt from emission testing.</span>
                        </template>
                    </div>
                </div>

                <div class="card-body space-y-5">

                    {{-- Petrol / CNG / LPG / Hybrid --}}
                    <div x-show="fuelType !== 'diesel' && fuelType !== 'electric'" class="space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">CO at Idle (%)</label>
                                <div class="relative">
                                    <input type="number" step="0.001" name="co_percentage" x-model="co"
                                           @input="checkReadings"
                                           class="form-input pr-10" :class="coStatus === 'fail' ? 'border-red-400 bg-red-50' : (coStatus === 'pass' ? 'border-green-400' : '')"
                                           placeholder="e.g. 0.25">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold"
                                          :class="coStatus === 'fail' ? 'text-red-500' : (coStatus === 'pass' ? 'text-green-500' : 'text-gray-300')">
                                        <span x-text="coStatus === 'fail' ? '✗' : (coStatus === 'pass' ? '✓' : '')"></span>
                                    </span>
                                </div>
                                <div x-show="coStatus" class="text-[10px] mt-1 font-medium"
                                     :class="coStatus === 'fail' ? 'text-red-500' : 'text-green-600'"
                                     x-text="coStatus === 'fail' ? '⚠ Exceeds limit (' + limits?.co + '%)' : '✓ Within limit'"></div>
                            </div>
                            <div>
                                <label class="form-label">HC (ppm)</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="hc_ppm" x-model="hc"
                                           @input="checkReadings"
                                           class="form-input pr-10" :class="hcStatus === 'fail' ? 'border-red-400 bg-red-50' : (hcStatus === 'pass' ? 'border-green-400' : '')"
                                           placeholder="e.g. 120">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold"
                                          :class="hcStatus === 'fail' ? 'text-red-500' : (hcStatus === 'pass' ? 'text-green-500' : 'text-gray-300')">
                                        <span x-text="hcStatus === 'fail' ? '✗' : (hcStatus === 'pass' ? '✓' : '')"></span>
                                    </span>
                                </div>
                                <div x-show="hcStatus" class="text-[10px] mt-1 font-medium"
                                     :class="hcStatus === 'fail' ? 'text-red-500' : 'text-green-600'"
                                     x-text="hcStatus === 'fail' ? '⚠ Exceeds limit (' + limits?.hc + ' ppm)' : '✓ Within limit'"></div>
                            </div>
                            <div>
                                <label class="form-label">CO₂ (%)</label>
                                <input type="number" step="0.001" name="co2_percentage" class="form-input" placeholder="e.g. 13.5">
                            </div>
                            <div>
                                <label class="form-label">O₂ (%)</label>
                                <input type="number" step="0.001" name="o2_percentage" class="form-input" placeholder="e.g. 1.2">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">Lambda (λ)</label>
                                <input type="number" step="0.0001" name="lambda" class="form-input" placeholder="e.g. 1.0000">
                            </div>
                            <div>
                                <label class="form-label">CO at High Idle (%)</label>
                                <input type="number" step="0.001" name="co_high_idle" class="form-input" placeholder="Optional">
                            </div>
                            <div>
                                <label class="form-label">HC at High Idle (ppm)</label>
                                <input type="number" step="0.1" name="hc_high_idle" class="form-input" placeholder="Optional">
                            </div>
                        </div>
                    </div>

                    {{-- Diesel --}}
                    <div x-show="fuelType === 'diesel'" class="space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="form-label">Smoke Opacity <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="smoke_opacity" x-model="smoke"
                                           @input="checkReadings"
                                           class="form-input pr-20" :class="smokeStatus === 'fail' ? 'border-red-400 bg-red-50' : (smokeStatus === 'pass' ? 'border-green-400' : '')"
                                           placeholder="e.g. 45.0">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold"
                                          :class="smokeStatus === 'fail' ? 'text-red-500' : (smokeStatus === 'pass' ? 'text-green-500' : 'text-gray-300')"
                                          x-text="smokeStatus === 'fail' ? '✗' : (smokeStatus === 'pass' ? '✓' : '')"></span>
                                </div>
                                <div x-show="smokeStatus" class="text-[10px] mt-1 font-medium"
                                     :class="smokeStatus === 'fail' ? 'text-red-500' : 'text-green-600'"
                                     x-text="smokeStatus === 'fail' ? '⚠ Exceeds limit (' + limits?.smoke + ' HSU)' : '✓ Within limit'"></div>
                            </div>
                            <div>
                                <label class="form-label">Smoke Unit</label>
                                <select name="smoke_unit" class="form-select">
                                    <option value="HSU">HSU (Hartridge Smoke Unit)</option>
                                    <option value="%">% Opacity</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Electric --}}
                    <div x-show="fuelType === 'electric'" class="p-5 rounded-xl bg-green-50 border border-green-200 text-center">
                        <svg class="w-10 h-10 text-green-500 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <p class="text-sm font-bold text-green-700">Electric Vehicle — Emission Exempt</p>
                        <p class="text-xs text-green-600 mt-1">Electric vehicles are not subject to PUC emission testing. Certificate will be issued automatically.</p>
                    </div>

                    {{-- Live result preview --}}
                    <div x-show="liveResult !== null" x-transition>
                        <div class="p-4 rounded-xl border-2 flex items-center gap-4"
                             :class="liveResult === 'pass' ? 'bg-green-50 border-green-300' : 'bg-red-50 border-red-300'">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0"
                                 :class="liveResult === 'pass' ? 'bg-green-100' : 'bg-red-100'">
                                <svg class="w-6 h-6" :class="liveResult === 'pass' ? 'text-green-600' : 'text-red-600'"
                                     fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <template x-if="liveResult === 'pass'"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></template>
                                    <template x-if="liveResult !== 'pass'"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></template>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-base" :class="liveResult === 'pass' ? 'text-green-700' : 'text-red-700'"
                                   x-text="liveResult === 'pass' ? '✓  LIKELY TO PASS — Readings within limits' : '✗  LIKELY TO FAIL — One or more readings exceed limits'"></p>
                                <p class="text-xs mt-0.5" :class="liveResult === 'pass' ? 'text-green-500' : 'text-red-500'">
                                    This is a live preview. Final result is determined on submission.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Manual fail override --}}
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200 flex items-center gap-3">
                        <input type="checkbox" name="result_override" value="fail" id="forceFailChk" class="w-4 h-4 accent-red-600">
                        <label for="forceFailChk" class="text-xs text-gray-600 font-medium">
                            Force FAIL result (override automatic evaluation — use for obvious visual defects)
                        </label>
                    </div>
                </div>
            </div>

            {{-- STEP 4: Payment ─────────────────────────────────────────────── --}}
            <div class="card" x-data="{ payType: '{{ old('payment_type', 'cash') }}' }">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 002 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div><h3 class="text-sm font-bold text-gray-900">Step 4 — Payment Collection</h3><p class="text-xs text-gray-400">Record the fee collected for this test</p></div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

                        {{-- Payment Type --}}
                        <div class="sm:col-span-2">
                            <label class="form-label">Payment Type <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-5 gap-2">
                                @foreach(\App\Models\PollutionTest::paymentTypes() as $key => $label)
                                @php
                                    $icons = ['cash'=>'💵','card'=>'💳','upi'=>'📱','online'=>'🌐','free'=>'🎁'];
                                    $colors = ['cash'=>'green','card'=>'blue','upi'=>'purple','online'=>'cyan','free'=>'gray'];
                                    $c = $colors[$key];
                                @endphp
                                <label class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 cursor-pointer transition-all text-center"
                                       :class="payType === '{{ $key }}'
                                           ? 'border-{{ $c }}-400 bg-{{ $c }}-50 shadow-sm'
                                           : 'border-gray-200 hover:border-gray-300'">
                                    <input type="radio" name="payment_type" value="{{ $key }}" x-model="payType" class="sr-only">
                                    <span class="text-xl">{{ $icons[$key] }}</span>
                                    <span class="text-xs font-semibold text-gray-700 leading-tight">{{ explode('/', $label)[0] }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('payment_type')<p class="form-error mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Amount --}}
                        <div class="sm:col-span-2" x-show="payType !== 'free'" x-transition>
                            <label class="form-label">Amount Collected (₹) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-base">₹</span>
                                <input type="number" name="payment_amount" step="0.01" min="0"
                                       value="{{ old('payment_amount') }}"
                                       class="form-input pl-8 text-lg font-bold @error('payment_amount') border-red-400 @enderror"
                                       placeholder="0.00">
                            </div>
                            @error('payment_amount')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2 flex items-center" x-show="payType === 'free'" x-transition>
                            <div class="w-full p-4 rounded-xl bg-gray-50 border border-gray-200 text-center">
                                <p class="text-sm text-gray-500">No payment collected — marked as <strong>Free / Exempt</strong></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- STEP 5: Certificate Validity & Remarks ──────────────────────── --}}
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div><h3 class="text-sm font-bold text-gray-900">Step 5 — Certificate Validity &amp; Remarks</h3><p class="text-xs text-gray-400">Set how long the PUC certificate will be valid</p></div>
                    </div>
                </div>
                <div class="card-body space-y-5">

                    {{-- Certificate Expiry Duration -------------------------------- --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Certificate Validity <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                <input type="number" name="cert_duration"
                                       min="1" max="60" value="{{ old('cert_duration', 6) }}"
                                       class="form-input w-24 text-center font-bold text-base"
                                       placeholder="6" required>
                                <select name="cert_unit" class="form-select flex-1">
                                    <option value="months" {{ old('cert_unit','months')==='months'?'selected':'' }}>Months</option>
                                    <option value="years"  {{ old('cert_unit')==='years'?'selected':'' }}>Years</option>
                                </select>
                            </div>
                            <p class="form-hint">e.g. 6 Months or 1 Year</p>
                        </div>
                        <div>
                            <label class="form-label">Expiry Notes</label>
                            <textarea name="expiry_notes" rows="2"
                                      class="form-textarea text-sm"
                                      placeholder="e.g. Valid for 6 months as per BS-VI norms&#10;Renewal required by Dec 2026">{{ old('expiry_notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Remarks --}}
                    <div>
                        <label class="form-label">Remarks / Observations</label>
                        <textarea name="remarks" rows="3" class="form-textarea" placeholder="Any notes about the vehicle condition, test observations, etc.">{{ old('remarks') }}</textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn-primary btn-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Submit &amp; Generate Certificate
                        </button>
                        <a href="{{ route('pollution-tests.index') }}" class="btn-secondary btn-lg">Cancel</a>
                    </div>
                </div>
            </div>

        </form>
    </div>

<script>
function pucEntry(allLimits) {
    return {
        regNumber: '{{ old('registration_number', $preReg ?? '') }}',
        vehicleType: '{{ old('vehicle_type') }}',
        fuelType: '{{ old('fuel_type') }}',
        emissionStd: '{{ old('emission_standard', 'BS-VI') }}',
        yearOfMfr: '{{ old('year_of_manufacture') }}',
        make: '{{ old('make') }}',
        vehicleModel: '{{ old('vehicle_model') }}',
        engineCC: '{{ old('engine_capacity_cc') }}',
        ownerName: '{{ old('owner_name') }}',
        ownerPhone: '{{ old('owner_phone') }}',
        vehicleFound: false,
        loading: false,
        limits: null,
        co: {{ old('co_percentage', 'null') }},
        hc: {{ old('hc_ppm', 'null') }},
        smoke: {{ old('smoke_opacity', 'null') }},
        coStatus: null,
        hcStatus: null,
        smokeStatus: null,
        liveResult: null,

        init() {
            this.updateLimits();
            if (this.co || this.hc || this.smoke) this.checkReadings();
        },

        async lookupVehicle() {
            const reg = this.regNumber.trim();
            if (reg.length < 4) return;
            this.loading = true;
            try {
                const resp = await fetch(`/vehicles/lookup?reg=${encodeURIComponent(reg)}`);
                const data = await resp.json();
                if (data.found) {
                    this.vehicleFound = true;
                    this.vehicleType  = data.vehicle_type  || this.vehicleType;
                    this.fuelType     = data.fuel_type     || this.fuelType;
                    this.emissionStd  = data.emission_standard || this.emissionStd;
                    this.yearOfMfr    = data.year_of_manufacture || this.yearOfMfr;
                    this.make         = data.make          || this.make;
                    this.vehicleModel = data.model         || this.vehicleModel;
                    this.ownerName    = data.owner_name    || this.ownerName;
                    this.ownerPhone   = data.owner_phone   || this.ownerPhone;
                    this.updateLimits();
                } else {
                    this.vehicleFound = false;
                }
            } catch(e) {}
            this.loading = false;
        },

        onFuelChange() {
            this.updateLimits();
            this.checkReadings();
        },

        updateLimits() {
            const fuel = this.fuelType;
            const std  = this.emissionStd || 'BS-VI';
            if (!fuel || !allLimits[fuel]) { this.limits = null; return; }
            this.limits = allLimits[fuel][std] || allLimits[fuel]['OTHER'] || null;
        },

        checkReadings() {
            if (!this.limits) { this.liveResult = null; return; }
            const fuel = this.fuelType;

            if (fuel === 'electric') { this.liveResult = 'pass'; return; }

            if (fuel === 'diesel') {
                const s = parseFloat(this.smoke);
                if (!isNaN(s)) {
                    this.smokeStatus = s > (this.limits.smoke || 999) ? 'fail' : 'pass';
                    this.liveResult  = this.smokeStatus;
                }
            } else {
                const co = parseFloat(this.co);
                const hc = parseFloat(this.hc);
                this.coStatus = !isNaN(co) ? (co > (this.limits.co || 999) ? 'fail' : 'pass') : null;
                this.hcStatus = !isNaN(hc) ? (hc > (this.limits.hc || 999) ? 'fail' : 'pass') : null;
                const statuses = [this.coStatus, this.hcStatus].filter(Boolean);
                this.liveResult = statuses.length ? (statuses.includes('fail') ? 'fail' : 'pass') : null;
            }
        },

        prepareSubmit() { /* allow default submit */ }
    };
}
</script>
@endsection
