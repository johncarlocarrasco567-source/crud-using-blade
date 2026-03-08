<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h1>Add New Product</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf  <!-- VERY IMPORTANT for security -->

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Price:</label>
    <input type="number" name="price" required><br><br>

    <label>Stock:</label>
    <input type="number" name="stock" required><br><br>

    <label>Brand:</label>
    <input type="text" name="brand" required><br><br>

    <button type="submit">Add Product</button>
</form>

</body>
</html>
