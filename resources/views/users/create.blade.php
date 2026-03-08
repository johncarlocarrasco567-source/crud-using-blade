<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>

<h1>Add New User</h1>

<form action="{{ route('users.store') }}" method="POST">
    @csrf  <!-- VERY IMPORTANT for security -->

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Age:</label>
    <input type="number" name="age" required><br><br>

    <button type="submit">Add Product</button>
</form>

</body>
</html>
