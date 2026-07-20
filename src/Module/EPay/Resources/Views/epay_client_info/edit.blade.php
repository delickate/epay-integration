@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>Edit EPay Client Info (#{{ $item->epay_id }})</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('epay.client-info.update', $item->epay_id) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Client ID</label>
                    <input type="text" name="epay_client_id" class="form-control" value="{{ old('epay_client_id', $item->epay_client_id) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Client Secret Key</label>
                    <input type="text" name="epay_client_secret_key" class="form-control" value="{{ old('epay_client_secret_key', $item->epay_client_secret_key) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Token Type</label>
                    <input type="text" name="epay_token_type" class="form-control" value="{{ old('epay_token_type', $item->epay_token_type) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Access Token</label>
                    <textarea name="epay_access_token" class="form-control" rows="4">{{ old('epay_access_token', $item->epay_access_token) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Updated</label>
                    <input type="datetime-local" name="epay_last_updated" class="form-control" value="{{ old('epay_last_updated', $item->epay_last_updated ? date('Y-m-d\TH:i', strtotime($item->epay_last_updated)) : '') }}">
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('epay.client-info.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
