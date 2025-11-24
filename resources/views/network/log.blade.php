@extends('layouts.app')

@section('content')

<h2 class="text-xl font-semibold mb-4">Speedtest Log</h2>

<table class="table-auto w-full mt-6 text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-2 border">Waktu</th>
            <th class="p-2 border">ISP</th>
            <th class="p-2 border">Internal IP</th>
            <th class="p-2 border">External IP</th>
            <th class="p-2 border">Server Name</th>
            <th class="p-2 border">Server Location</th>
            <th class="p-2 border">Ping</th>
            <th class="p-2 border">Download</th>
            <th class="p-2 border">Upload</th>
            <th class="p-2 border">Result URL</th>
        </tr>
    </thead>

    <tbody>
        @foreach($logs as $log)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-2 border">{{ $log->created_at }}</td>

                <td class="p-2 border">{{ $log->isp }}</td>
                <td class="p-2 border">{{ $log->internal_ip }}</td>
                <td class="p-2 border">{{ $log->external_ip }}</td>

                <td class="p-2 border">{{ $log->server_name }}</td>
                <td class="p-2 border">{{ $log->server_location }}</td>

                <td class="p-2 border">{{ $log->ping }} ms</td>
                <td class="p-2 border">{{ $log->download }} Mbps</td>
                <td class="p-2 border">{{ $log->upload }} Mbps</td>

                <td class="p-2 border text-blue-600">
                    <a href="{{ $log->result_url }}" target="_blank" class="underline">
                        Open
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- PAGINATION --}}
<div class="mt-4">
    {{ $logs->links() }}
</div>

@endsection
