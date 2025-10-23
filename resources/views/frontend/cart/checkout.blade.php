@extends('frontend.layout')
@section('frontend_content')
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8"></div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Summary</h5>
                    </div>
                    <div class="card-body">

                        @php
                            $amount = 0;
                        @endphp

                        @foreach (session('cart', []) as $data)

                        @php
                            $amount +=  $data['price'] * $data['quantity'] ;
                        @endphp

                            <table class="table table-bordered">
                                <tr>
                                    <td>Title</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Price</td>
                                    <td>{{ $data['price'] }}</td>
                                </tr>
                                <tr>
                                    <td>Qty</td>
                                    <td>{{ $data['quantity'] }}</td>
                                </tr>
                            </table>
                        @endforeach

                        <table class="table">
                            <tr style="border-style: hidden">
                                <td colspan="2" align="right">
                                    <h4>Total: {{ $amount }}</h4>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
