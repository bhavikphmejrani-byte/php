<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Update Student</h1>
    <form action="/update-student/{{ $studentcrud->id }}" method="POST">
        @csrf
        @method('PUT')
        <input name="StudentName" type="text" value="{{ $studentcrud->StudentName }}"><br><br>
        <input name="StudentRollNo" type="number" value="{{ $studentcrud->StudentRollNo }}"><br><br>
        <input name="StudentContact" type="number" value="{{ $studentcrud->StudentContact }}"><br><br>
        <textarea name="StudentAddress" type="text">{{ $studentcrud->StudentAddress }}</textarea><br><br>
        <button>Update</button>
    </form>
</body>
</html>