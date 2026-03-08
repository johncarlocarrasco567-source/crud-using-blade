<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>

    <h1>User List</h1>

    @foreach($users as $user)
        <div style="margin-bottom:10px;">
            <strong>Name:</strong> {{ $user->name }} <br>
            <strong>Age:</strong> {{ $user->age }} <br>
        </div>
          <div>
        

        <a href="{{ route('users.edit', $user->id) }}">Edit</a>

        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
        <hr>
    @endforeach

</body>
</html>
