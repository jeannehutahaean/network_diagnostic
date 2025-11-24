<?php 

namespace App\Http\Controllers;

use App\Models\SpeedLog;
use Illuminate\Http\Request;

class SpeedLogController extends Controller
{
    public function index()
    {
        $logs = SpeedLog::latest()->paginate(15);
        return view('network.log', compact('logs'));
    }

    public function store(Request $request)
    {
        SpeedLog::create([
            'isp' => $request->isp,
            'internal_ip' => $request->internal_ip,
            'external_ip' => $request->external_ip,
            'server_name' => $request->server_name,
            'server_location' => $request->server_location,
            'ping' => $request->ping,
            'download' => $request->download,
            'upload' => $request->upload,
            'result_url' => $request->result_url,
        ]);

        return response()->json(['success' => true]);
    }
}
