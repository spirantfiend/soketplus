@extends('layouts.app')

@section('title', 'Cable Sizing & Load Calculation Tool — Soket Plus')
@section('meta_description', 'Free electrical engineering tool to calculate amperes, MCB circuit breaker rating, and copper wire gauge size (sq.mm) for air conditioners, water heaters, and home circuits.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8" x-data="{
    appliance: 'ac_15',
    customWatts: 1800,
    voltage: 230,
    powerFactor: 0.9,
    runLengthMeters: 25,
    systemType: 'single_phase',

    appliancesMap: {
        'ac_10': { name: '1.0 Ton Split Inverter AC', watts: 1200 },
        'ac_15': { name: '1.5 Ton Split AC', watts: 1850 },
        'ac_20': { name: '2.0 Ton Heavy AC', watts: 2400 },
        'geyser_instant': { name: 'Instant Water Heater (Geyser)', watts: 3000 },
        'geyser_storage': { name: 'Storage Geyser (15-30 Gallon)', watts: 2000 },
        'induction_cooktop': { name: 'Induction Cooking Hob', watts: 2200 },
        'refrigerator': { name: 'Double Door Refrigerator', watts: 350 },
        'washing_machine': { name: 'Automatic Washing Machine', watts: 1500 },
        'custom': { name: 'Custom Wattage Load', watts: 1000 },
    },

    selectAppliance(key) {
        this.appliance = key;
        if (key !== 'custom') {
            this.customWatts = this.appliancesMap[key].watts;
        }
    },

    get calculatedAmps() {
        if (this.systemType === 'three_phase') {
            // I = P / (sqrt(3) * V * PF)
            return (this.customWatts / (1.732 * 400 * this.powerFactor)).toFixed(1);
        }
        // Single phase: I = P / (V * PF)
        return (this.customWatts / (this.voltage * this.powerFactor)).toFixed(1);
    },

    get recommendedMcb() {
        const amps = parseFloat(this.calculatedAmps);
        if (amps <= 6) return '6A Type C';
        if (amps <= 10) return '10A Type C';
        if (amps <= 16) return '16A Type C';
        if (amps <= 20) return '20A Type C';
        if (amps <= 25) return '25A Type C';
        if (amps <= 32) return '32A Type C';
        if (amps <= 40) return '40A Type C';
        return '63A Type C';
    },

    get recommendedCableSize() {
        const amps = parseFloat(this.calculatedAmps);
        if (amps <= 12) return '1.5 mm² FR Copper (Up to 15A)';
        if (amps <= 18) return '2.5 mm² FR Copper (Up to 24A)';
        if (amps <= 26) return '4.0 mm² FR Copper (Up to 32A)';
        if (amps <= 35) return '6.0 mm² FR Copper (Up to 41A)';
        return '10.0 mm² FR Copper (Up to 57A)';
    },

    get matchingCategoryUrl() {
        return '{{ route('shop.index') }}';
    }
}">

    <!-- Title & Header -->
    <div class="text-center space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-electric-50 text-electric-700 text-xs font-bold border border-electric-200">
            <i data-lucide="calculator" class="w-4 h-4 text-electric-600"></i>
            <span>Engineering Sizing Assistant</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">Cable Sizing & MCB Rating Calculator</h1>
        <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto">
            Accurately determine the required copper cable cross-section (sq.mm) and miniature circuit breaker amperage for residential and commercial electrical circuits.
        </p>
    </div>

    <!-- Calculator Main Container -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm space-y-8">
        
        <!-- Step 1: Preset Appliance Quick Selector -->
        <div class="space-y-3">
            <label class="block text-xs font-black uppercase tracking-wider text-slate-800">
                1. Select Common Appliance or Custom Load:
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <template x-for="(data, key) in appliancesMap" :key="key">
                    <button 
                        type="button" 
                        @click="selectAppliance(key)"
                        class="p-3 text-left rounded-2xl border-2 text-xs font-bold transition flex flex-col justify-between"
                        :class="appliance === key ? 'border-electric-600 bg-electric-50/70 text-electric-900 shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                    >
                        <span x-text="data.name"></span>
                        <span class="text-[10px] text-slate-400 font-normal mt-1" x-text="data.watts + ' Watts'"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Step 2: Electrical Parameters Input -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Total Connected Load (Watts) *</label>
                <input 
                    type="number" 
                    x-model.number="customWatts" 
                    min="50" 
                    step="50" 
                    class="w-full text-sm font-bold p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Supply System</label>
                <select x-model="systemType" class="w-full text-xs font-semibold p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                    <option value="single_phase">Single Phase (220V - 230V AC)</option>
                    <option value="three_phase">Three Phase (380V - 415V AC)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Approx Run Length (Meters)</label>
                <input 
                    type="number" 
                    x-model.number="runLengthMeters" 
                    min="1" 
                    class="w-full text-sm font-bold p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                >
            </div>
        </div>

        <!-- Calculation Output Results Card -->
        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white space-y-6 border border-slate-700">
            <div class="flex items-center justify-between pb-4 border-b border-slate-700">
                <span class="text-xs font-bold text-electric-400 uppercase tracking-wider">Engineering Calculation Output</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-flare-600 text-white">IEC 60364 Standards</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Current (Amps) -->
                <div class="bg-slate-800/80 p-4 rounded-2xl border border-slate-700 space-y-1">
                    <div class="text-[11px] text-slate-400 uppercase font-bold">Full Operating Current</div>
                    <div class="text-3xl font-black text-white">
                        <span x-text="calculatedAmps"></span> <span class="text-base font-bold text-electric-400">Amps</span>
                    </div>
                    <div class="text-[10px] text-slate-400">Continuous steady-state draw</div>
                </div>

                <!-- Recommended MCB -->
                <div class="bg-slate-800/80 p-4 rounded-2xl border border-slate-700 space-y-1">
                    <div class="text-[11px] text-slate-400 uppercase font-bold">Recommended MCB Rating</div>
                    <div class="text-2xl font-black text-flare-400" x-text="recommendedMcb"></div>
                    <div class="text-[10px] text-slate-400">Provides short-circuit & thermal trip</div>
                </div>

                <!-- Recommended Cable Size -->
                <div class="bg-slate-800/80 p-4 rounded-2xl border border-slate-700 space-y-1">
                    <div class="text-[11px] text-slate-400 uppercase font-bold">Min Copper Cable Size</div>
                    <div class="text-lg font-black text-emerald-400 leading-tight" x-text="recommendedCableSize"></div>
                    <div class="text-[10px] text-slate-400">Class 5 flexible FR-LSH grade</div>
                </div>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-300">
                    Need matching factory switches or electrical accessories for this circuit?
                </p>
                <a :href="matchingCategoryUrl" class="px-5 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 flex-shrink-0">
                    <span>Shop Matching Supplies</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
