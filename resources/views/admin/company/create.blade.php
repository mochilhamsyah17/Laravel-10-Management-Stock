@extends('layouts.master')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body ">
                <form action="{{ route('company.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-4">
                        <label for="name" class="form-label">Company Name</label>
                        <input type="text" class="form-input form-control" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="text-red-500 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Create Company</button>
                </form>
            </div>
        </div>
    </div>
    @endsection