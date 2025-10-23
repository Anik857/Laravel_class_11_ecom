@extends('backend.layout')
@section('backend_data')
    @push('backend_css')
        <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <style>
            .select2-container {
                height: 75px;
            }

            .select2-container--default .select2-selection--single {
                height: 100%;
                display: flex;
                align-items: center;
                border: 1px solid #D9DEE3;
                border-radius: 6px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                top: 25px;
                right: 20px;
            }
        </style>
    @endpush


    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="card p-3">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Product Images</h4>
                    <a href="{{ route('product.images-show') }}" class="btn btn-primary">Show Product Images </a>
                </div>

                <div class="card-body">

                    <form action="{{ route('product.images.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-lg-6">
                                <select name="product" class="js-example-basic-single form-control w-100" name="state">
                                    <option value="" disabled selected>-- Select Product --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->title }}</option>
                                    @endforeach
                                </select>

                                @error('product')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                            </div>

                            <div class="col-lg-6 mb-0">
                                <input multiple name="images[]" type="file" />
                                @error('images')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-primary mt-3" type="submit">Upload</button>
                    </form>

                </div>
            </div>
        </div>
        <!-- / Content -->
    </div>
@endsection


@push('backend_js')
    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Get a reference to the file input element
        const inputElement = document.querySelector('input[type="file"]');

        // Create a FilePond instance
        const pond = FilePond.create(inputElement, {
            allowMultiple: true,
            storeAsFile: true,
        });

        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>
@endpush
