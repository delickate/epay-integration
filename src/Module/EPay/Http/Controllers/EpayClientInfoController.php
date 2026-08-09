<?php

namespace Modules\EPay\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EPay\Models\EpayClientInfo;

class EpayClientInfoController extends Controller
{
    public function index()
    {
        $records = EpayClientInfo::all();
        return view('epay::epay_client_info.index', compact('records'));
    }

    public function edit($id)
    {
        $item = EpayClientInfo::findOrFail($id);
        return view('epay::epay_client_info.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'epay_client_id' => 'nullable|string|max:191',
            'epay_client_secret_key' => 'nullable|string|max:191',
            'epay_token_type' => 'nullable|string|max:100',
            'epay_access_token' => 'nullable|string',
            'epay_last_updated' => 'nullable|date',
        ]);

        $item = EpayClientInfo::findOrFail($id);
        $item->fill($data);
        $item->save();

        return redirect()->route('epay.client-info.index')->with('success', 'EPay client info updated.');
    }
}
