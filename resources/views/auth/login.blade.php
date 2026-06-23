@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<div class="min-h-screen flex" x-data="loginPage()">

    {{-- ─── LEFT PANEL: Vehicle / Road Scene ─────────────────────────────── --}}
    <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden">

        {{-- Sky gradient background --}}
        <div class="absolute inset-0 bg-gradient-to-b from-sky-300 via-sky-100 to-amber-50"></div>

        {{-- Sun --}}
        <div class="absolute top-12 right-28 w-24 h-24 bg-amber-300 rounded-full opacity-90 shadow-2xl"
             style="box-shadow: 0 0 60px 20px rgba(251,191,36,0.4)"></div>

        {{-- Clouds --}}
        <div class="absolute top-16 left-16 opacity-80">
            <div class="flex items-end gap-0">
                <div class="w-10 h-10 bg-white rounded-full"></div>
                <div class="w-16 h-16 bg-white rounded-full -ml-4"></div>
                <div class="w-12 h-12 bg-white rounded-full -ml-3"></div>
                <div class="w-8 h-8 bg-white rounded-full -ml-2"></div>
            </div>
            <div class="h-8 bg-white rounded-xl -mt-4 mx-2"></div>
        </div>
        <div class="absolute top-8 left-52 opacity-60 scale-75">
            <div class="flex items-end gap-0">
                <div class="w-8 h-8 bg-white rounded-full"></div>
                <div class="w-12 h-12 bg-white rounded-full -ml-3"></div>
                <div class="w-10 h-10 bg-white rounded-full -ml-2"></div>
            </div>
            <div class="h-6 bg-white rounded-xl -mt-3 mx-1"></div>
        </div>
        <div class="absolute top-24 right-60 opacity-50 scale-90">
            <div class="flex items-end">
                <div class="w-10 h-10 bg-white rounded-full"></div>
                <div class="w-14 h-14 bg-white rounded-full -ml-3"></div>
                <div class="w-9 h-9 bg-white rounded-full -ml-2"></div>
            </div>
            <div class="h-7 bg-white rounded-xl -mt-3 mx-2"></div>
        </div>

        {{-- Hills / Ground --}}
        <div class="absolute bottom-0 left-0 right-0">

            {{-- Far hills --}}
            <svg class="absolute bottom-36 left-0 right-0 w-full" viewBox="0 0 1200 200" preserveAspectRatio="none">
                <ellipse cx="200" cy="200" rx="300" ry="120" fill="#86efac" opacity="0.5"/>
                <ellipse cx="700" cy="200" rx="350" ry="100" fill="#4ade80" opacity="0.4"/>
                <ellipse cx="1100" cy="200" rx="250" ry="110" fill="#86efac" opacity="0.5"/>
            </svg>

            {{-- Trees row --}}
            <div class="absolute bottom-28 left-0 right-0 flex justify-around px-12">
                @foreach([0,1,2,3,4,5] as $i)
                <div class="flex flex-col items-center" style="transform: scale({{ 0.7 + ($i % 3) * 0.15 }})">
                    <div class="w-0 h-0 border-l-[18px] border-r-[18px] border-b-[30px] border-l-transparent border-r-transparent border-b-green-600 -mb-1"></div>
                    <div class="w-0 h-0 border-l-[22px] border-r-[22px] border-b-[36px] border-l-transparent border-r-transparent border-b-green-500 -mb-1"></div>
                    <div class="w-0 h-0 border-l-[28px] border-r-[28px] border-b-[44px] border-l-transparent border-r-transparent border-b-green-400"></div>
                    <div class="w-5 h-8 bg-amber-700 rounded-sm"></div>
                </div>
                @endforeach
            </div>

            {{-- Green ground strip --}}
            <div class="h-28 bg-gradient-to-b from-green-400 to-green-600"></div>

            {{-- Road --}}
            <div class="relative bg-gray-700 h-24 overflow-hidden">
                {{-- Road texture --}}
                <div class="absolute inset-0 opacity-20"
                     style="background: repeating-linear-gradient(90deg, transparent, transparent 40px, rgba(255,255,255,0.1) 40px, rgba(255,255,255,0.1) 42px)"></div>
                {{-- Centre dashes --}}
                <div class="absolute top-1/2 left-0 right-0 -translate-y-1/2 flex gap-8 px-6 animate-roadDash">
                    @foreach(range(1,30) as $i)
                    <div class="flex-shrink-0 w-16 h-2 bg-amber-300 rounded-full opacity-80"></div>
                    @endforeach
                </div>
                {{-- Road edge lines --}}
                <div class="absolute top-2 left-0 right-0 h-1.5 bg-white opacity-60 rounded"></div>
                <div class="absolute bottom-2 left-0 right-0 h-1.5 bg-white opacity-60 rounded"></div>
            </div>

            {{-- Footpath / pavement --}}
            <div class="h-6 bg-gray-400"></div>
        </div>

        {{-- Vehicles on road --}}
        {{-- Car 1 (moving left to right) --}}
        <div class="absolute" style="bottom: 102px; left: 8%; animation: driveRight 12s linear infinite;">
            <svg viewBox="0 0 120 55" width="120" height="55">
                {{-- Body --}}
                <rect x="8" y="22" width="104" height="26" rx="6" fill="#3b82f6"/>
                {{-- Roof --}}
                <path d="M30 22 C35 8 85 8 90 22" fill="#2563eb"/>
                {{-- Windows --}}
                <rect x="34" y="12" width="20" height="14" rx="3" fill="#bae6fd" opacity="0.9"/>
                <rect x="58" y="12" width="22" height="14" rx="3" fill="#bae6fd" opacity="0.9"/>
                {{-- Wheels --}}
                <circle cx="30" cy="48" r="9" fill="#1f2937"/>
                <circle cx="30" cy="48" r="5" fill="#6b7280"/>
                <circle cx="90" cy="48" r="9" fill="#1f2937"/>
                <circle cx="90" cy="48" r="5" fill="#6b7280"/>
                {{-- Headlights --}}
                <rect x="104" y="28" width="8" height="5" rx="2" fill="#fef08a"/>
                {{-- Tail lights --}}
                <rect x="8" y="28" width="6" height="5" rx="2" fill="#fca5a5"/>
            </svg>
        </div>

        {{-- Car 2 (smaller, different color) --}}
        <div class="absolute" style="bottom: 102px; left: 38%; animation: driveRight 18s linear infinite 4s;">
            <svg viewBox="0 0 100 48" width="100" height="48">
                <rect x="6" y="18" width="88" height="22" rx="5" fill="#10b981"/>
                <path d="M24 18 C28 7 72 7 76 18" fill="#059669"/>
                <rect x="28" y="10" width="16" height="11" rx="2" fill="#a7f3d0" opacity="0.9"/>
                <rect x="48" y="10" width="18" height="11" rx="2" fill="#a7f3d0" opacity="0.9"/>
                <circle cx="24" cy="40" r="8" fill="#1f2937"/>
                <circle cx="24" cy="40" r="4" fill="#6b7280"/>
                <circle cx="76" cy="40" r="8" fill="#1f2937"/>
                <circle cx="76" cy="40" r="4" fill="#6b7280"/>
                <rect x="88" y="22" width="6" height="4" rx="1.5" fill="#fef08a"/>
            </svg>
        </div>

        {{-- Truck (inspection/control vehicle) --}}
        <div class="absolute" style="bottom: 102px; left: 62%; animation: driveRight 22s linear infinite 8s;">
            <svg viewBox="0 0 160 65" width="160" height="65">
                {{-- Truck body --}}
                <rect x="45" y="12" width="110" height="40" rx="5" fill="#f97316"/>
                {{-- Cab --}}
                <rect x="5" y="20" width="50" height="32" rx="5" fill="#ea580c"/>
                {{-- Window --}}
                <rect x="12" y="25" width="30" height="18" rx="3" fill="#fed7aa" opacity="0.85"/>
                {{-- PCC Logo on truck --}}
                <rect x="60" y="18" width="85" height="28" rx="3" fill="#fed7aa" opacity="0.4"/>
                <text x="103" y="35" text-anchor="middle" font-size="9" font-weight="bold" fill="#ea580c">PCC UNIT</text>
                {{-- Wheels --}}
                <circle cx="28" cy="54" r="10" fill="#1f2937"/>
                <circle cx="28" cy="54" r="5" fill="#6b7280"/>
                <circle cx="100" cy="54" r="10" fill="#1f2937"/>
                <circle cx="100" cy="54" r="5" fill="#6b7280"/>
                <circle cx="130" cy="54" r="10" fill="#1f2937"/>
                <circle cx="130" cy="54" r="5" fill="#6b7280"/>
                {{-- Headlights --}}
                <rect x="0" y="28" width="8" height="6" rx="2" fill="#fef08a"/>
            </svg>
        </div>

        {{-- Strong dark overlay so text is readable over the bright sky --}}
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900/70 via-slate-800/50 to-transparent pointer-events-none"></div>
        {{-- Extra dark patch behind text area only --}}
        <div class="absolute top-0 left-0 w-full h-72 bg-gradient-to-b from-slate-900/60 to-transparent pointer-events-none"></div>

        {{-- App branding overlay --}}
        <div class="absolute top-0 left-0 right-0 p-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-2xl bg-white/90 flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-white font-bold text-lg leading-tight" style="text-shadow:0 2px 8px rgba(0,0,0,0.7)">Pollution Control</h2>
                    <p class="text-white/90 text-xs font-medium">Management System</p>
                </div>
            </div>

            <div class="max-w-sm">
                <h1 class="text-4xl font-extrabold text-white leading-tight" style="text-shadow:0 3px 12px rgba(0,0,0,0.8)">
                    Monitoring.<br>Controlling.<br>
                    <span class="text-amber-300" style="text-shadow:0 3px 12px rgba(0,0,0,0.6)">Protecting.</span>
                </h1>
                <p class="mt-4 text-white text-base leading-relaxed font-medium" style="text-shadow:0 2px 8px rgba(0,0,0,0.8)">
                    Real-time pollution monitoring and control across all regional centers and branch offices.
                </p>

                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="bg-slate-900/60 backdrop-blur-sm rounded-2xl p-4 border border-white/20 shadow-xl">
                        <p class="text-2xl font-bold text-white">{{ \App\Models\Center::where('is_active',true)->count() }}</p>
                        <p class="text-white/80 text-xs mt-0.5">Active Centers</p>
                    </div>
                    <div class="bg-slate-900/60 backdrop-blur-sm rounded-2xl p-4 border border-white/20 shadow-xl">
                        <p class="text-2xl font-bold text-white">{{ \App\Models\User::where('is_active',true)->count() }}</p>
                        <p class="text-white/80 text-xs mt-0.5">Field Officers</p>
                    </div>
                    <div class="bg-slate-900/60 backdrop-blur-sm rounded-2xl p-4 border border-white/20 shadow-xl">
                        <p class="text-2xl font-bold text-amber-300">24/7</p>
                        <p class="text-white/80 text-xs mt-0.5">Monitoring</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── RIGHT PANEL: Login Form ─────────────────────────────────────── --}}
    <div class="flex-1 lg:w-2/5 flex flex-col min-h-screen bg-gray-50">

        {{-- Mobile header --}}
        <div class="lg:hidden bg-gradient-to-r from-sky-400 to-green-500 px-6 py-8 text-center">
            <div class="inline-flex items-center gap-2 mb-2">
                <div class="w-9 h-9 rounded-xl bg-white/90 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-white font-bold text-lg">Pollution Control Center</span>
            </div>
        </div>

        {{-- Form panel --}}
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">

                {{-- Selected center display --}}
                <div x-show="selectedCenterName"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mb-6 flex items-center gap-3 px-5 py-3.5 rounded-2xl bg-teal-50 border-2 border-teal-300"
                     style="display:none;">
                    <div class="w-10 h-10 rounded-xl bg-teal-500 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-teal-600 font-semibold uppercase tracking-wider">Signing in at</p>
                        <p class="text-base font-bold text-teal-800" x-text="selectedCenterName"></p>
                    </div>
                </div>

                {{-- Card --}}
                <div class="bg-white rounded-3xl shadow-2xl shadow-gray-200/80 border border-gray-100 overflow-hidden">

                    {{-- Card header --}}
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-7 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <svg class="w-full h-full" viewBox="0 0 200 100" fill="none">
                                <circle cx="180" cy="0" r="80" fill="white"/>
                                <circle cx="20" cy="100" r="60" fill="white"/>
                            </svg>
                        </div>
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-xl font-bold text-white">Welcome Back</h1>
                                    <p class="text-blue-100 text-xs">Sign in to your account to continue</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form body --}}
                    <div class="px-8 py-7">

                        {{-- Validation errors --}}
                        @if($errors->any())
                            <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    @foreach($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}" @submit="submitting = true" novalidate>
                            @csrf

                            {{-- Center selection --}}
                            <div class="mb-5">
                                <label class="form-label" for="center_id">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Select Your Center <span class="text-red-500">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <select id="center_id" name="center_id"
                                            @change="onCenterChange($event)"
                                            class="form-select pl-10 {{ $errors->has('center_id') ? 'border-red-400 focus:border-red-400 focus:ring-red-200' : 'focus:border-teal-500 focus:ring-teal-200' }}">
                                        <option value="">— Select your center —</option>
                                        @foreach($centers as $center)
                                            <option value="{{ $center->id }}"
                                                    data-name="{{ $center->name }}"
                                                    data-code="{{ $center->code }}"
                                                    {{ old('center_id') == $center->id ? 'selected' : '' }}>
                                                {{ $center->name }} ({{ $center->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-teal-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                </div>
                                @error('center_id')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-5">
                                <label class="form-label" for="email">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                                        Email Address <span class="text-red-500">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <input type="email" id="email" name="email"
                                           class="form-input pl-10 {{ $errors->has('email') ? 'border-red-400' : '' }}"
                                           value="{{ old('email') }}"
                                           placeholder="your.email@pcc.gov"
                                           autocomplete="email" autofocus>
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            {{-- Password --}}
                            <div class="mb-5">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="form-label mb-0" for="password">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            Password <span class="text-red-500">*</span>
                                        </span>
                                    </label>
                                    <a href="#" class="text-xs text-blue-500 hover:text-blue-700 hover:underline font-medium">Forgot password?</a>
                                </div>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                           class="form-input pl-10 pr-12 {{ $errors->has('password') ? 'border-red-400' : '' }}"
                                           placeholder="Enter your password"
                                           autocomplete="current-password">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <button type="button" @click="showPassword = !showPassword"
                                            class="absolute inset-y-0 right-0 px-3.5 text-gray-400 hover:text-gray-600 transition-colors">
                                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                    </button>
                                </div>
                                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            {{-- Remember me --}}
                            <div class="mb-7 flex items-center justify-between">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-400 border-gray-300">
                                    <span class="text-sm text-gray-600">Keep me signed in</span>
                                </label>
                            </div>

                            {{-- Submit button --}}
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-3 py-3.5 px-6 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold text-sm rounded-2xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-200 shadow-lg shadow-blue-200 disabled:opacity-60 disabled:cursor-not-allowed"
                                    :disabled="submitting" :class="{ 'opacity-75': submitting }">
                                <svg x-show="submitting" class="w-5 h-5 animate-spin flex-shrink-0" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                <svg x-show="!submitting" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                <span x-text="submitting ? 'Signing in...' : 'Sign In'"></span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="mt-8 text-center">
                    <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Pollution Control Center. All rights reserved.</p>
                    <p class="text-xs text-gray-300 mt-1">Secure Government Portal — Authorized Users Only</p>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
@keyframes driveRight {
    0%   { transform: translateX(-200px); }
    100% { transform: translateX(calc(60vw + 200px)); }
}
@keyframes roadDash {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-128px); }
}
.animate-roadDash {
    animation: roadDash 2s linear infinite;
}
</style>

<script>
function loginPage() {
    return {
        selectedCenterName: '{{ old('center_id') ? \App\Models\Center::find(old('center_id'))?->name : '' }}',
        showPassword: false,
        submitting: false,
        onCenterChange(event) {
            const option = event.target.options[event.target.selectedIndex];
            this.selectedCenterName = option.dataset.name || '';
        }
    };
}
</script>
@endsection
