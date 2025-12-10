@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">🔍 Network IP Scanner</h1>
            @isset($lastScan)
                <span class="text-sm text-gray-500">Terakhir diupdate: {{ $lastScan->diffForHumans() }}</span>
            @endisset
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-gray-700">
                    <span class="font-semibold">Jaringan:</span> {{ $network }}0/24
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    Total IP: {{ count($available) + count($used) }} ({{ count($available) }} tersedia, {{ count($used) }} terpakai)
                </p>
            </div>

            <div class="flex items-center">
                <form action="{{ route('ip.scan') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-200 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Mulai Scan Jaringan
                    </button>
                </form>
            </div>
        </div>

        @isset($available)
        <div class="space-y-8">
            <!-- Progress Bar -->
            <div class="bg-gray-50 p-4 rounded-xl">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-medium text-gray-700">Status Jaringan</h3>
                    <span class="text-sm bg-gray-100 px-2 py-1 rounded">
                        {{ count($available) + count($used) }} IP ({{ count($available) }} tersedia, {{ count($used) }} terpakai)
                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4 mb-1">
                    @php
                        $total = count($available) + count($used);
                        $availablePercent = $total > 0 ? (count($available) / $total) * 100 : 0;
                        $usedPercent = $total > 0 ? (count($used) / $total) * 100 : 0;
                    @endphp
                    <div class="flex h-4 rounded-full overflow-hidden">
                        <div class="bg-green-500" style="width: {{ $availablePercent }}%"></div>
                        <div class="bg-red-500" style="width: {{ $usedPercent }}%"></div>
                    </div>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        Tersedia: {{ count($available) }} ({{ number_format($availablePercent, 1) }}%)
                    </div>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                        Terpakai: {{ count($used) }} ({{ number_format($usedPercent, 1) }}%)
                    </div>
                </div>
            </div>

            <!-- Available IPs -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-100 bg-green-50">
                    <h2 class="font-bold text-lg text-green-700 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        IP Tersedia ({{ count($available) }})
                    </h2>
                </div>
                <div class="p-4">
                    @if(count($available) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                            @foreach ($available as $ip)
                                <div class="bg-green-50 p-2 rounded border border-green-100 text-center text-sm font-mono hover:bg-green-100 transition-colors">
                                    {{ $ip }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p>Tidak ada IP yang tersedia di jaringan ini</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Used IPs -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-100 bg-red-50">
                    <h2 class="font-bold text-lg text-red-700 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        IP Terpakai ({{ count($used) }})
                    </h2>
                </div>
                <div class="p-4">
                    @if(count($used) > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2">
                            @foreach ($used as $ip)
                                <div class="bg-red-50 p-2 rounded border border-red-100 text-center text-sm font-mono hover:bg-red-100 transition-colors">
                                    {{ $ip }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p>Tidak ada IP yang terdeteksi terpakai</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endisset
    </div>
</div>
@endsection
