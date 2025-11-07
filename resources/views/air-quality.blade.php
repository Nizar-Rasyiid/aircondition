<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Quality Monitor</title>
    <script defer src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8); }
        }
        @keyframes glow-bad {
            0%, 100% { box-shadow: 0 0 20px rgba(239, 68, 68, 0.5); }
            50% { box-shadow: 0 0 40px rgba(239, 68, 68, 0.8); }
        }
        @keyframes glow-medium {
            0%, 100% { box-shadow: 0 0 20px rgba(251, 146, 60, 0.5); }
            50% { box-shadow: 0 0 40px rgba(251, 146, 60, 0.8); }
        }
        @keyframes float-animation {
            animation: float 3s ease-in-out infinite;
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        .glow-bad {
            animation: glow-bad 2s ease-in-out infinite;
        }
        .glow-medium {
            animation: glow-medium 2s ease-in-out infinite;
        }
        .transition-all {
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-4" 
    x-data="airQualityMonitor()" x-init="init()">
    
    <!-- Main Container -->
    <div class="w-full max-w-2xl">
        <!-- Loading State -->
        <div x-show="loading" class="flex items-center justify-center">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-24 h-24 mb-4 rounded-full bg-blue-500/20 animate-pulse">
                    <svg class="w-12 h-12 text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <p class="text-slate-300 text-lg">Loading air quality data...</p>
            </div>
        </div>

        <!-- Main Display -->
        <div x-show="!loading" class="transition-all">
            <!-- Card Container -->
            <div :class="{
                'bg-gradient-to-br from-red-900/20 to-red-800/20 border-red-500/30 pulse-glow': data.label === 'Buruk',
                'bg-gradient-to-br from-orange-900/20 to-orange-800/20 border-orange-500/30 glow-medium': data.label === 'Sedang',
                'bg-gradient-to-br from-green-900/20 to-green-800/20 border-green-500/30 pulse-glow': data.label === 'Baik'
            }" 
            class="backdrop-blur-md rounded-3xl border-2 p-8 md:p-12 shadow-2xl">
                
                <!-- Character/Status Section -->
                <div class="flex flex-col items-center mb-8">
                    <!-- Emoji Character -->
                    <div class="float-animation text-9xl mb-6">
                        <span x-text="getCharacter()"></span>
                    </div>

                    <!-- Status Label -->
                    <h1 :class="{
                        'text-red-400': data.label === 'Buruk',
                        'text-orange-400': data.label === 'Sedang',
                        'text-green-400': data.label === 'Baik'
                    }" 
                    class="text-5xl md:text-6xl font-bold mb-2 text-center transition-colors">
                        <span x-text="getStatusLabel()"></span>
                    </h1>

                    <!-- Subtitle -->
                    <p :class="{
                        'text-red-300': data.label === 'Buruk',
                        'text-orange-300': data.label === 'Sedang',
                        'text-green-300': data.label === 'Baik'
                    }" 
                    class="text-xl md:text-2xl mb-6 text-center transition-colors">
                        <span x-text="getSubtitle()"></span>
                    </p>
                </div>

                <!-- PM2.5 Value Display -->
                <div class="bg-slate-800/50 rounded-2xl p-6 mb-8 border border-slate-700">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-slate-400 text-sm mb-2">PM2.5 Value</p>
                            <p :class="{
                                'text-red-400': data.pm25 > 100,
                                'text-orange-400': data.pm25 > 50 && data.pm25 <= 100,
                                'text-green-400': data.pm25 <= 50
                            }" 
                            class="text-4xl font-bold transition-colors">
                                <span x-text="data.pm25.toFixed(1)"></span> µg/m³
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-sm mb-2">Status</p>
                            <p :class="{
                                'text-red-400': data.label === 'Buruk',
                                'text-orange-400': data.label === 'Sedang',
                                'text-green-400': data.label === 'Baik'
                            }" 
                            class="text-2xl font-semibold transition-colors">
                                <span x-text="data.label"></span>
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-sm mb-2">Last Update</p>
                            <p class="text-xl text-slate-300 font-mono">
                                <span x-text="lastUpdate"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Health Recommendation -->
                <div :class="{
                    'bg-red-900/30 border-red-500/50': data.label === 'Buruk',
                    'bg-orange-900/30 border-orange-500/50': data.label === 'Sedang',
                    'bg-green-900/30 border-green-500/50': data.label === 'Baik'
                }" 
                class="rounded-2xl p-6 border-2 mb-6">
                    <p :class="{
                        'text-red-300': data.label === 'Buruk',
                        'text-orange-300': data.label === 'Sedang',
                        'text-green-300': data.label === 'Baik'
                    }" 
                    class="text-center text-lg font-semibold transition-colors">
                        <span x-text="getRecommendation()"></span>
                    </p>
                </div>

                <!-- Manual Testing Section -->
                <div class="bg-slate-800/50 rounded-2xl p-6 border border-slate-700">
                    <p class="text-slate-400 text-sm mb-4 font-semibold">⚙️ Manual Testing (Demo)</p>
                    
                    <!-- Quick Test Buttons -->
                    <div class="flex gap-2 flex-wrap mb-6">
                        <button @click="setManualValue(25)" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors font-medium">
                            ✅ Good (25)
                        </button>
                        <button @click="setManualValue(75)" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition-colors font-medium">
                            ⚠️ Medium (75)
                        </button>
                        <button @click="setManualValue(150)" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors font-medium">
                            🚨 Bad (150)
                        </button>
                        <button @click="refreshData()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors ml-auto font-medium">
                            🔄 Refresh
                        </button>
                    </div>

                    <!-- Slider Input -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-slate-300 text-sm font-semibold">PM2.5 Slider:</label>
                            <span class="text-slate-300 text-lg font-bold" x-text="`${manualInput} µg/m³`"></span>
                        </div>
                        <input type="range" 
                               x-model.number="manualInput" 
                               min="0" 
                               max="300" 
                               step="1"
                               class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-blue-500"
                               @input="updateSliderColor()">
                        <div class="flex justify-between text-xs text-slate-500 mt-2">
                            <span>0</span>
                            <span>150</span>
                            <span>300</span>
                        </div>
                    </div>

                    <!-- Text Input & Apply -->
                    <div class="flex gap-2">
                        <input type="number" 
                               x-model.number="manualInput" 
                               min="0" 
                               max="1000"
                               placeholder="Enter custom PM2.5 value"
                               class="flex-1 px-4 py-2 bg-slate-700 text-white rounded-lg border border-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
                               @keydown.enter="setManualValue(manualInput)">
                        <button @click="setManualValue(manualInput)" 
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-semibold">
                            Apply
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Error State -->
        <div x-show="error" class="bg-red-900/30 border-2 border-red-500 rounded-2xl p-6 text-center">
            <p class="text-red-400 text-lg mb-4">⚠️ Error Loading Data</p>
            <p class="text-red-300 mb-4" x-text="error"></p>
            <button @click="refreshData()" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                Retry
            </button>
        </div>
    </div>

    <script>
        function airQualityMonitor() {
            return {
                data: {
                    pm25: 0,
                    label: 'Baik',
                    type: 'text'
                },
                loading: true,
                error: null,
                lastUpdate: 'Never',
                manualInput: 50,
                
                async fetchData() {
                    try {
                        this.error = null;
                        const response = await fetch('/api/air/display');
                        if (!response.ok) throw new Error('Failed to fetch');
                        this.data = await response.json();
                        this.manualInput = this.data.pm25;
                        this.updateLastUpdate();
                    } catch (err) {
                        this.error = err.message || 'Unknown error';
                        console.error('Error fetching air quality:', err);
                    } finally {
                        this.loading = false;
                    }
                },

                async setManualValue(value) {
                    try {
                        const numValue = parseFloat(value);
                        if (isNaN(numValue)) {
                            this.error = 'Invalid number format';
                            console.error('Invalid number:', value);
                            return;
                        }
                        console.log('Setting PM2.5 to:', numValue);
                        
                        const response = await fetch('/api/air/set-manual', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ pm25: numValue })
                        });
                        
                        console.log('Response status:', response.status);
                        const data = await response.json();
                        console.log('Response data:', data);
                        
                        if (!response.ok) {
                            throw new Error(data.message || `HTTP ${response.status}: Failed to set value`);
                        }
                        
                        console.log('Value set successfully, fetching new data...');
                        await this.fetchData();
                    } catch (err) {
                        this.error = err.message || 'Failed to set manual value';
                        console.error('Error setting manual value:', err);
                    }
                },

                async refreshData() {
                    this.loading = true;
                    await this.fetchData();
                },

                updateLastUpdate() {
                    const now = new Date();
                    this.lastUpdate = now.toLocaleTimeString('id-ID', { 
                        hour: '2-digit', 
                        minute: '2-digit',
                        second: '2-digit'
                    });
                },

                updateSliderColor() {
                    // This is triggered when slider changes (Alpine handles color via :class binding)
                },

                getCharacter() {
                    const chars = {
                        'Baik': '😊',
                        'Sedang': '😐',
                        'Buruk': '😠'
                    };
                    return chars[this.data.label] || '😊';
                },

                getStatusLabel() {
                    const labels = {
                        'Baik': 'Udara Bersih!',
                        'Sedang': 'Udara Sedang',
                        'Buruk': 'Udara Buruk'
                    };
                    return labels[this.data.label] || 'Status Tidak Diketahui';
                },

                getSubtitle() {
                    const subtitles = {
                        'Baik': 'Kualitas udara sangat baik hari ini',
                        'Sedang': 'Kualitas udara cukup untuk aktivitas normal',
                        'Buruk': 'Hindari aktivitas di luar ruangan'
                    };
                    return subtitles[this.data.label] || '';
                },

                getRecommendation() {
                    const recommendations = {
                        'Baik': '✅ Aman untuk segala aktivitas outdoor dan indoor',
                        'Sedang': '⚠️ Kelompok sensitif sebaiknya membatasi aktivitas outdoor',
                        'Buruk': '🚨 Seluruh populasi dianjurkan tinggal di dalam ruangan'
                    };
                    return recommendations[this.data.label] || '';
                },

                init() {
                    this.fetchData();
                    // Poll every 10 seconds
                    setInterval(() => this.fetchData(), 10000);
                }
            };
        }
    </script>
</body>
</html>
