@extends('layouts.app')
@section('title', 'Edit Center Assignments — ' . $user->name)

@php
    $centersJson = $centers->map(function ($c) {
        return [
            'id'   => $c->id,
            'name' => strtolower($c->name),
            'code' => strtolower($c->code),
            'city' => strtolower($c->city ?? ''),
        ];
    })->values();
@endphp

@section('content')

    <div class="page-hero-indigo">
        <div class="absolute inset-0 opacity-10"><svg class="w-full h-full" viewBox="0 0 400 200" fill="none"><circle cx="360" cy="-10" r="140" fill="white"/></svg></div>
        <div class="relative flex items-center gap-4">
            <a href="{{ route('user-centers.index') }}" class="btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</a>
            <div class="flex items-center gap-4 flex-1">
                <div class="avatar-lg bg-white/20">{{ strtoupper(substr($user->name,0,1)) }}{{ strtoupper(substr(strstr($user->name,' '),1,1)) }}</div>
                <div>
                    <nav class="hero-breadcrumb"><a href="{{ route('user-centers.index') }}" class="hover:text-white">User–Center</a><span>/</span><span class="text-white font-medium">Edit Mapping</span></nav>
                    <h1 class="hero-title">{{ $user->name }}</h1>
                    <p class="hero-subtitle">{{ $user->email }} &nbsp;·&nbsp; {{ ucwords(str_replace('-',' ',$user->roles->first()?->name ?? 'No Role')) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div x-data="centerMapping()" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Center Picker (2/3) --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('user-centers.update', $user) }}" id="sync-form">
                @csrf @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Select Centers</h3>
                                <p class="text-xs text-gray-400">
                                    <span x-text="selected.length"></span> selected of {{ $centers->count() }} active centers
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="selectAll()" class="btn-secondary btn-sm">Select All</button>
                            <button type="button" @click="deselectAll()" class="btn-secondary btn-sm">Clear</button>
                        </div>
                    </div>

                    {{-- Search bar --}}
                    <div class="px-6 py-3 border-b border-gray-100">
                        <div class="relative">
                            <input type="text" x-model="search" placeholder="Search centers by name, code, or city..."
                                   class="form-input pl-10">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>

                    {{-- Grid of centers --}}
                    <div class="card-body">
                        @if($centers->isEmpty())
                            <div class="text-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                <p class="text-sm font-medium text-gray-500">No active centers found.</p>
                                <a href="{{ route('centers.create') }}" class="btn-primary btn-sm mt-3">Create First Center</a>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($centers as $center)
                                @php $isAssigned = in_array($center->id, $assigned); @endphp
                                <label
                                    x-show="filterCenter({{ $center->id }})"
                                    class="flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all select-none"
                                    :class="isSelected({{ $center->id }}) ? 'border-indigo-400 bg-indigo-50' : 'border-gray-100 hover:border-indigo-200 hover:bg-indigo-50/30'">
                                    <input type="checkbox" name="centers[]" value="{{ $center->id }}"
                                           class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500"
                                           @change="toggleCenter({{ $center->id }}, $event.target.checked)"
                                           {{ $isAssigned ? 'checked' : '' }}>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-teal-100 border border-teal-200 text-teal-700 text-[10px] font-mono font-bold">{{ $center->code }}</span>
                                            <span x-show="isSelected({{ $center->id }})" class="text-[10px] text-indigo-600 font-semibold">✓ Selected</span>
                                        </div>
                                        <p class="font-semibold text-sm text-gray-800 mt-1 truncate">{{ $center->name }}</p>
                                        @if($center->city || $center->state)
                                        <p class="text-xs text-gray-400 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            {{ collect([$center->city,$center->state])->filter()->implode(', ') }}
                                        </p>
                                        @endif
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            <p x-show="filteredCount === 0" class="text-center text-sm text-gray-400 py-8">No centers match your search.</p>
                        @endif
                    </div>

                    <div class="card-footer flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="font-semibold text-indigo-600" x-text="selected.length"></span> center(s) selected
                            <span x-show="hasChanges" class="badge-amber">Unsaved changes</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('user-centers.index') }}" class="btn-secondary">Cancel</a>
                            <button type="submit" class="btn-primary" :disabled="!hasChanges">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Save Assignments
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Sidebar (1/3) --}}
        <div class="info-sidebar">
            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>User Profile</div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Role</span><span class="font-semibold">{{ ucwords(str_replace('-',' ',$user->roles->first()?->name ?? 'None')) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Status</span>@if($user->is_active)<span class="badge-green">Active</span>@else<span class="badge-red">Inactive</span>@endif</div>
                    <div class="flex justify-between"><span class="text-gray-500">Currently Assigned</span><span class="font-bold text-indigo-600">{{ count($assigned) }} center(s)</span></div>
                </div>
            </div>

            <div class="info-box">
                <div class="info-box-title"><svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>Current Assignments</div>
                @if(count($assigned) > 0)
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($centers->whereIn('id', $assigned) as $center)
                            <span class="badge-teal text-xs">{{ $center->code }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">No centers currently assigned.</p>
                @endif
            </div>

            <div class="info-box border-l-4 border-l-amber-400">
                <div class="info-box-title text-amber-700"><svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Note</div>
                <p class="text-xs text-gray-500 leading-relaxed">Saving will <strong class="text-gray-700">replace</strong> all existing center assignments for this user with the new selection.</p>
            </div>
        </div>

    </div>

<script>
const ALL_CENTER_IDS  = @json($centers->pluck('id'));
const ALL_CENTERS_DATA = @json($centersJson);

function centerMapping() {
    return {
        selected: @json($assigned),
        initial:  @json($assigned),
        search: '',

        isSelected(id) { return this.selected.includes(id); },

        toggleCenter(id, checked) {
            if (checked && !this.selected.includes(id)) this.selected.push(id);
            if (!checked) this.selected = this.selected.filter(s => s !== id);
        },

        selectAll() { this.selected = ALL_CENTER_IDS.slice(); },
        deselectAll() { this.selected = []; },

        filterCenter(id) {
            if (!this.search) return true;
            const s = this.search.toLowerCase();
            const c = ALL_CENTERS_DATA.find(x => x.id === id);
            return c ? c.name.includes(s) || c.code.includes(s) || c.city.includes(s) : false;
        },

        get filteredCount() {
            if (!this.search) return ALL_CENTERS_DATA.length;
            const s = this.search.toLowerCase();
            return ALL_CENTERS_DATA.filter(c => c.name.includes(s) || c.code.includes(s) || c.city.includes(s)).length;
        },

        get hasChanges() {
            const a = [...this.selected].sort().join(',');
            const b = [...this.initial].sort().join(',');
            return a !== b;
        }
    };
}
</script>
@endsection
