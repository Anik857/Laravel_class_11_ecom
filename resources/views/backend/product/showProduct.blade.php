@extends('backend.layout')
@section('backend_data')
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="card p-5">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Show Product</h4>
                    <a href="{{ route('product.index') }}" class="btn btn-primary">Add Product</a>
                </div>

                <div class="card-body">
                    <table class="table table-hover table-striped table-responsive">
                        <tr>
                            <th>SL</th>
                            <th>Title</th>
                            {{-- <th>Category</th> --}}
                            <th>Status</th>
                            <th>Price</th>
                            <th>Discount Price</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                        @forelse ($products as $key => $product)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $product->title }}</td>
                                <td>
                                    @if ($product->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $product->price }}</td>
                                <td>{{ $product->discount_price ?? 'N/A' }}</td>
                                <td>{!! Str::words($product->description, 5, '....') !!}</td>
                                <td>
                                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="{{ route('product.delete', $product->id) }}" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-danger">No Product Data Found</td>
                            </tr>
                        @endforelse
                    </table>

                    <div class="d-flex justify-content-center mt-3">
                        {!! $products->links() !!}
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- / Content -->
    </div>
@endsection
