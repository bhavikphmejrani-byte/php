<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Document</title>
</head>
<body>

    @auth

    <p>Welcome</p>
    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>

    <div style = "border: 3px solid black;">
        <h2>Create Student ID (Student 'C'rud)</h2>
        <table border ="1" width="100%">
            <tr>
                <form action="/create-student" method="POST">
                    @csrf
                    <td><input name="StudentName" type="text" placeholder="Student Name"></td>
                    <td><input name="StudentRollNo" type="number" placeholder="Student Roll No"></td>
                    <td><input name="StudentContact" type="number" placeholder="Student Contact"></td>
                    <td><textarea name="StudentAddress" type="text" placeholder="Student Address"></textarea></td>
                    <td><button>Add Student</button></td>
                </form>
            </tr>
        </table>
    </div>

    <div style = "border: 3px solid black;">
        <h2>Students List (Student c'R'ud)</h2>
            @foreach ($studentcruds as $studentcrud )
                <div style = "background-color: gray; padding: 10px; margin:10px;">
                    <table border ="1" width="100%">
                        <tr>
                            <th>Student Name</th>
                            <th>Added By</th>
                            <th>Student Roll No</th>
                            <th>Student Contact</th>
                            <th>Student Address</th>
                            <th>Update (Student cr'U'd)</th>
                            <th>Delete (Student cru'D')</th>
                        </tr>
                        <tr>
                            <td>{{ $studentcrud->StudentName }}</td>
                            <td>{{ $studentcrud->user->name }}</td>
                            <td>{{ $studentcrud->StudentRollNo }}</td>
                            <td>{{ $studentcrud->StudentContact }}</td>
                            <td>{{ $studentcrud->StudentAddress }}</td>
                            <td><a href="/update-student/{{$studentcrud->id}}">Update</a></td>
                            <td><form action="/delete-student/{{$studentcrud->id}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <center><button>Delete</button></center>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            @endforeach
    </div>

    @else

    <div style = "border: 3px solid black;">
        <h2>Register</h2>
    <form action="/register" method="POST">
        @csrf
        <input name="name" type="text" placeholder="Name"><br><br>
        <input name="email" type="text" placeholder="Email"><br><br>
        <input name="password" type="password" placeholder="Password"><br><br>
        <button>Register</button>
    </form>
    </div>

    <div style = "border: 3px solid black;">
        <h2>Login</h2>
    <form action="/login" method="POST">
        @csrf
        <input name="loginname" type="text" placeholder="Name"><br><br>
        <input name="loginpassword" type="password" placeholder="Password"><br><br>
        <button>Login</button>
    </form>
    </div>

    
    @endauth
    
</body>
</html>