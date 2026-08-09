<?php

namespace Modules\EPay\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EPay\Models\EpayEndPoints;
use Illuminate\Support\Facades\Http;

class EpayEndPointsController extends Controller
{
    public function index()
    {
        $records = EpayEndPoints::latest()->paginate(20);
        return view('epay::epay_endpoints.index', compact('records'));
    }

    public function create()
    {
        return view('epay::epay_endpoints.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'method' => 'nullable|string|max:20',
            'base_url' => 'nullable|string|max:500',
            'remaining_url' => 'nullable|string|max:500',
            'payloads' => 'nullable|string',
            'response' => 'nullable|string',
        ]);

        EpayEndPoints::create($data);

        return redirect()->route('epay.endpoints.index')->with('success', 'EPay end point created successfully.');
    }

    public function edit(EpayEndPoints $epay_end_point)
    {
        return view('epay::epay_endpoints.edit', ['item' => $epay_end_point]);
    }       
    
    public function update(Request $request, EpayEndPoints $epay_end_point)
    {
        $data = $request->validate([
            'method' => 'nullable|string|max:20',
            'base_url' => 'nullable|string|max:500',
            'remaining_url' => 'nullable|string|max:500',
            'payloads' => 'nullable|string',
            'response' => 'nullable|string',
        ]);

        $epay_end_point->update($data);

        return redirect()->route('epay.endpoints.index')->with('success', 'EPay end point updated successfully.');
    }

    public function destroy(EpayEndPoints $epay_end_point)
    {
        $epay_end_point->delete();

        return redirect()->route('epay.endpoints.index')->with('success', 'EPay end point deleted successfully.');
    }


    public function verify($id)
    {
        $endpoint = EpayEndPoints::findOrFail($id);

        $url = rtrim($endpoint->base_url, '/') . '/' . ltrim($endpoint->remaining_url, '/');

        $payload = [];

        if (!empty($endpoint->payloads)) 
        {
            $payload = json_decode($endpoint->payloads, true);

            if (json_last_error() !== JSON_ERROR_NONE) 
            {
                return response()->json([
                                            'success' => false,
                                            'message' => 'Invalid JSON stored in payloads.',
                                            'error'   => json_last_error_msg(),
                                        ], 422);
            }
        }

        try {

            switch (strtoupper($endpoint->method)) {

                case 'GET':
                    $response = Http::get($url, $payload);
                    break;

                case 'POST':
                    $response = Http::post($url, $payload);
                    break;

                case 'PUT':
                    $response = Http::put($url, $payload);
                    break;

                case 'PATCH':
                    $response = Http::patch($url, $payload);
                    break;

                case 'DELETE':
                    $response = Http::delete($url, $payload);
                    break;

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Unsupported HTTP method.'
                    ], 400);
            }

            $responseBody = json_decode($response->body(), true);

            if (json_last_error() !== JSON_ERROR_NONE) 
            {
                $responseBody = $response->body();
            }

            return response()->json([
                                        'success' => $response->successful(),
                                        'status'  => $response->status(),
                                        'headers' => $response->headers(),
                                        'body'    => $responseBody,
                                        'request' => [
                                                        'url'       => $url,
                                                        'method'    => $endpoint->method,
                                                        'payload'   => $payload,
                                                        'headers'   => [
                                                            'Accept' => 'application/json',
                                                            'Content-Type' => 'application/json',
                                                        ],
                                                    ],

                                        'response'      => [
                                            'status'    => $response->status(),
                                            'headers'   => $response->headers(),
                                            'body'      => $responseBody,
                                        ]
                                    ]);

        } catch (\Exception $e) {

                return response()->json([
                    'request' => [
                        'url' => $url,
                        'method' => $endpoint->method,
                        'payload' => $payload,
                        'headers' => [],
                    ],
                    'response' => [
                        'status' => 500,
                        'headers' => [],
                        'body' => [
                            'message' => $e->getMessage(),
                        ],
                    ],
                ], 500);
            }
    } 
   
   
}
