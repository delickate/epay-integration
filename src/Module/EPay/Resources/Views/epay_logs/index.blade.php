@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h3>EPay Logs</h3>
                   </div>
    </div>

    <div class="row">
        <div class="col-md-12">
           

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Request URL</th>
                        <th>Request Method</th>
                        <th>HTTP Code</th>
                        <th>Created At</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td>{{ Str::limit($r->request_url, 80) }}</td>
                            <td>{{ $r->request_method }}</td>
                            <td>{{ $r->http_code }}</td>
                            <td>{{ $r->created_at }}</td>
                            
                        </tr>
                    @empty
                        <tr><td colspan="6">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection
