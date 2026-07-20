@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3>EPay Client Info</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client ID</th>
                        <th>Client Secret Key</th>
                        <th>Token Type</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                        <tr>
                            <td>{{ $r->epay_id }}</td>
                            <td>{{ $r->epay_client_id }}</td>
                            <td>{{ $r->epay_client_secret_key }}</td>
                            <td>{{ $r->epay_token_type }}</td>
                            <td>{{ $r->epay_last_updated }}</td>
                            <td>
                                <a href="{{ route('epay.client-info.edit', $r->epay_id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
