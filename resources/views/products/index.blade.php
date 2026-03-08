<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

    <h1>Product List</h1>
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

    @foreach($products as $product)
        <div style="margin-bottom:10px;">
            <strong>Name:</strong> {{ $product->name }} <br>
            <strong>Price:</strong> {{ $product->price }} <br>
            <strong>Stock:</strong> {{ $product->stock }} <br>
            <strong>Brand:</strong> {{ $product->brand }} <br>
        </div>
        

          <div>
        {{ $product->name }} - {{ $product->price }}

        <a href="{{ route('products.edit', $product->id) }}">Edit</a>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
    <hr>
    @endforeach

</body>
</html>
