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

        <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary mb-3">Tambah</a>

        <div class="card">
            <div class="card-header">
                <span class="font-bold">Produk</span>
            </div>
            <div class="card-body ">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Perusahaan</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $product->name ?? '-' }}</td>
                            <td>
                                @if($product->categories)
                                @foreach($product->categories as $category)
                                <span class="badge bg-primary text-white">{{ $category->name }}</span>
                                @endforeach
                                @endif
                            </td>
                            <td>{{ $product->company->name ?? '-' }}</td>
                            <td>{{ $product->stock ?? '-' }}</td>
                            <td>
                                <div class="row gap-1">
                                    <div>
                                        <a class="btn btn-sm btn-warning" href="{{ route('products.edit', $product->id) }}">Edit</a>
                                    </div>
                                    <div>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;" class="btn btn-sm btn-danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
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