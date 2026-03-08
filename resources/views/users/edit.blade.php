<h1>Edit Product</h1>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $user->name }}">
    <input type="number" name="age" value="{{ $user->age }}">
    <button type="submit">Update</button>
</form>