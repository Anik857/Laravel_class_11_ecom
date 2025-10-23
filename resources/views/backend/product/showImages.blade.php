@extends('backend.layout')
@section('backend_data')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card p-5">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Show Product Images</h4>
                <a href="{{ route('product.product.images') }}" class="btn btn-primary">Add Product Images </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <tr>
                        <th>SL</th>
                        <th>PRODUCT NAME</th>
                        <th>PRODUCT IMAGES</th>
                        <th>ACTION</th>
                    </tr>

                    @forelse ($products as $key=>$product)
                    <tr>
                        <td>{{ ++$key }}</td>
                        <td>{{ $product->title }}</td>
                        <td>
                            @if (count($product->images) > 0)
                            @foreach ($product->images as $image)
                            <img style="width: 50px; height: 50px; object-fit: cover;" src="{{ asset('storage/uploads/product/'.$image->image) }}" alt="">
                            @endforeach
                            @else
                            <p class="text-danger text-center">No Images</p>
                            @endif
                            {{-- <img width="80px" src="{{ $product->images->image }}" alt=""> --}}
                        </td>
                        <td>
                            <a href="{{ route('product.images-edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="{{ route('product.images-delete', $product->id) }}" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-danger">No Product Images Added Yet</td>
                    </tr>
                    @endforelse
                </table>
            </div>
        </div>

    </div>
</div>
<!-- / Content -->
</div>
@endsection