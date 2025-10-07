@extends('backend.layout')
@section('backend_data')
    @push('backend_css')
        <link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}">

        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush

    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="card p-5">
                <h4>Product Store</h4>

                <form action="" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-6">
                            <label for="title">Product Title :</label>
                            <input class="form-control p-3 mb-2" type="text" name="title" id="title"
                                placeholder="Product Title">
                        </div>
                        {{-- <div class="col-lg-6">
                            <label for="category_id">Select Category :</label>
                            <select name="category_id" id="category_id" class="form-control p-3 mb-2">
                                <option value="" selected disabled>
                                    --Select a Category-- </option>
                            </select>
                        </div> --}}
                        <div class="col-lg-6">
                            <label for="category_id">Select Category :</label>
                            <select name="category_id" id="category_id" class="js-example-basic-multiple p-5 mb-2 w-100" name="states[]" multiple="multiple">
                                <option value="" selected disabled>
                                    --Select a Category-- </option>
                                <option value="">Alabama</option>
                                <option value="">Wyoming</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label for="price">Product Price :</label>
                            <input class="form-control p-3 mb-2" type="number" name="price" id="price"
                                placeholder="Product price">
                        </div>
                        <div class="col-lg-6">
                            <label for="discount_price">Product Discount Price :</label>
                            <input class="form-control p-3 mb-2" type="number" name="discount_price" id="discount_price"
                                placeholder="Product Discount price">
                        </div>

                        <div class="col-lg-12">
                            <div id="div_editor1">
                                This is some sample text.
                            </div>
                        </div>

                        <button class="btn btn-primary mt-3 p-2 w-100">Submit</button>

                    </div>
                </form>
            </div>
        </div>
        <!-- / Content -->
    </div>
@endsection

@push('backend_js')
    <script src="{{ asset('assets/js/rte.js') }}"></script>
    <script src="{{ asset('assets/js/all_plugins.js') }}"></script>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        var editor1 = new RichTextEditor("#div_editor1");
    </script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
@endpush
