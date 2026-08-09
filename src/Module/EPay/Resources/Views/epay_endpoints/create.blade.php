@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3>Create EPay Log</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('epay.endpoints.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Method</label>
                    <select name="method" class="form-select">
                        <option value="GET" {{ old('method') == 'GET' ? 'selected' : '' }}>GET</option>
                        <option value="POST" {{ old('method') == 'POST' ? 'selected' : '' }}>POST</option>
                        <option value="PUT" {{ old('method') == 'PUT' ? 'selected' : '' }}>PUT</option>
                        <option value="DELETE" {{ old('method') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>    
                </div>

                <div class="mb-3">
                    <label class="form-label">Base URL</label>
                    <input type="text" name="base_url" class="form-control" value="{{ old('base_url') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Remaining URL</label>
                    <input type="text" name="remaining_url" class="form-control" value="{{ old('remaining_url') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Payloads</label>
                    <textarea name="payloads" class="form-control" rows="3">{{ old('payloads') }}</textarea         >
                </div>

              
                <button class="btn btn-primary">Create</button>
                <a href="{{ route('epay.endpoints.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
