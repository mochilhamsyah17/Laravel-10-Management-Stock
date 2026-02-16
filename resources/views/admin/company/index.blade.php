@extends('layouts.master')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <a href="{{ route('company.create') }}" class="btn btn-sm btn-primary mb-3">Add Company</a>
        <div class="card">
            <div class="card-header">
                <span class="font-bold">Company</span>
            </div>
            <div class="card-body ">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Name</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $company->name }}</td>
                            <td>
                                <div class="row gap-1">
                                    <div>
                                        <a class="btn btn-sm btn-warning" href="{{ route('company.edit', $company->id) }}">Edit</a>
                                    </div>
                                    <div>
                                        <form action="{{ route('company.destroy', $company->id) }}" method="POST" style="display: inline;" class="btn btn-sm btn-danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this company?')">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection