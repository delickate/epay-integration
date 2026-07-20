@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3>EPay End points</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
<a href="{{ route('epay.endpoints.create') }}" class="btn btn-primary mb-3">Create New End Point</a>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Method</th>
                        <th>Base URL</th>
                        <th>Remaining URL</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td>{{ $r->method }}</td>
                            <td>{{ $r->base_url }}</td>
                            <td>{{ $r->remaining_url }}</td>
                            <td>{{ $r->created_at }}</td>
                            <td>
                                <a href="{{ route('epay.endpoints.edit', $r->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('epay.endpoints.destroy', $r->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>

                                <a href="#" class="btn btn-sm btn-info" onclick="verifyAPI({{ $r->id }})">Verify API</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination links -->
            {{ $records->links() }}

            <div class="row mt-3">
                <div class="col-md-12">
                    <div id="apiresponse" class="api-response">

                        <div class="api-response-header">
                            API Verification
                        </div>

                        <div class="p-3">

                            <h6 class="fw-bold text-primary">Payload</h6>
                            <pre id="api-payload" class="api-response-body">No payload</pre>

                            <h6 class="fw-bold text-success mt-3">Headers Sent</h6>
                            <pre id="api-headers" class="api-response-body">No headers</pre>

                            <h6 class="fw-bold text-dark mt-3">Response</h6>
                            <pre id="api-body" class="api-response-body">No response yet.</pre>

                        </div>

                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
<script>
function verifyAPI(endpointId) 
{

    fetch(`/epay/epay-endpoints/${endpointId}/verify`)
        .then(response => response.json().then(data => ({
            ok: response.ok,
            status: response.status,
            data
        })))
        .then(result => {

            const payload = result.data.request?.payload ?? {};
            const headers = result.data.request?.headers ?? {};
            const responseBody = result.data.response?.body ?? result.data;

            document.getElementById('api-payload').textContent =
                JSON.stringify(payload, null, 2);

            document.getElementById('api-headers').textContent =
                JSON.stringify(headers, null, 2);

            document.getElementById('api-body').textContent =
                JSON.stringify(responseBody, null, 2);

        })
        .catch(error => {

            document.querySelector('#apiresponse .api-response-header').textContent = 'API Error';

            document.getElementById('api-body').textContent = error.message;

        });
}
</script> 
<style>
    .api-response {
    margin-top: 20px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background: #f8f9fa;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.api-response-header {
    background: #0d6efd;
    color: #fff;
    padding: 10px 15px;
    font-weight: 600;
    font-size: 15px;
}

.api-response-body {
    margin: 0;
    padding: 15px;
    max-height: 400px;
    overflow: auto;
    background: #212529;
    color: #7CFC00;
    font-family: Consolas, Monaco, monospace;
    font-size: 14px;
    white-space: pre-wrap;
    word-break: break-word;
}
</style>   
@endsection
