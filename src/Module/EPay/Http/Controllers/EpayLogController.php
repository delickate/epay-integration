<?php

namespace Modules\EPay\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EPay\Models\EpayLogs;

class EpayLogController extends Controller
{
    public function index()
    {
        $records = EpayLogs::latest()->paginate(20);
        return view('epay::epay_logs.index', compact('records'));
    }

    public function create()
    {
        return view('epay::epay_logs.create');
    }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'request_url' => 'nullable|string|max:500',
    //         'request_headers' => 'nullable|string',
    //         'request_body' => 'nullable|string',
    //         'request_method' => 'nullable|string|max:20',
    //         'http_code' => 'nullable|string|max:10',
    //         'response' => 'nullable|string',
    //     ]);

    //     EpayLogs::create($data);

    //     return redirect()->route('epay.logs.index')->with('success', 'EPay log created successfully.');
    // }

    // public function edit(EpayLogs $epay_log)
    // {
    //     return view('epay::epay_logs.edit', ['item' => $epay_log]);
    // }

    // public function update(Request $request, EpayLogs $epay_log)
    // {
    //     $data = $request->validate([
    //         'request_url' => 'nullable|string|max:500',
    //         'request_headers' => 'nullable|string',
    //         'request_body' => 'nullable|string',
    //         'request_method' => 'nullable|string|max:20',
    //         'http_code' => 'nullable|string|max:10',
    //         'response' => 'nullable|string',
    //     ]);

    //     $epay_log->update($data);

    //     return redirect()->route('epay.logs.index')->with('success', 'EPay log updated successfully.');
    // }

    // public function destroy(EpayLogs $epay_log)
    // {
    //     $epay_log->delete();

    //     return redirect()->route('epay.logs.index')->with('success', 'EPay log deleted successfully.');
    // }
}
