@extends("frontend.main")
@section("Content-main")
<div class="container">
    <h2>Your Cart</h2>
    @if ($cartItems->isEmpty())
        <p>Your cart is empty.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $subtotal = 0; @endphp
                @foreach ($cartItems as $item)
                    @php
                        $itemTotal = $item->price * $item->quantity;
                        $subtotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ asset('Image/' . $item->image) }}" alt="{{ $item->product_name }}" style="width: 50px; height: 50px;">
                        </td>
                        <td>{{ $item->product_name }}</td>
                        <td>${{ $item->price }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 60px;">
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td>${{ number_format($itemTotal, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.delete', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h4>Subtotal: ${{ number_format($subtotal, 2) }}</h4>

        <a href="stripe" class="btn btn-primary">CheckOut</a>
    @endif
</div>
@endsection
