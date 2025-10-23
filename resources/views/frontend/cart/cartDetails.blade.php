@extends('frontend.layout')
@section('frontend_content')
    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="parent">
                    @include('frontend.cart.table')
                </div>

                <div class="d-flex justify-content-between mt-5">
                    <a href="#" class="btn btn-success">Continue Shopping</a>
                    <a href="#" class="btn btn-success">Confirm Order</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_js')
    <script>
        $(document).on('change', '.qty', function() {
            let element = $(this);
            $.ajax({
                url: '{{ route('cart.update') }}',
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    type: 'update',
                    product_id: element.closest('tr').attr('data-id'),
                    qty: element.val()
                },
                success: function(response) {
                    console.log(response);
                    $('.parent').html(response.view);
                }
            });
        })
    </script>
@endpush
