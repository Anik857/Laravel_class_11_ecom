<table class="table table-hover table-striped table-bordered">
    <tr>
        <th>SL</th>
        <th>Product Name</th>
        <th>Image</th>
        <th style="width: 150px">Quantity</th>
        <th>Price</th>
        {{-- <th>Subtotal</th> --}}
        <th>Action</th>
    </tr>

    @foreach (session('cart', []) as $key => $item)
        <tr valign="middle" align="center" data-id="{{ $key }}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item['title'] }}</td>
            <td>
                <img style="width:60px" src="{{ asset('storage/uploads/product/' . $item['image']) }}" alt="">
            </td>
            <td>
                <input class="form-control qty" type="number" value="{{ $item['quantity'] }}">
            </td>
            <td>{{ $item['quantity'] * $item['price'] }}</td>
            <td>
                <a href="#" class="btn btn-danger btn-sm">Remove</a>
            </td>
        </tr>
    @endforeach
</table>
