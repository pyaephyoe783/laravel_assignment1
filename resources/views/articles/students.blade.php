<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nested Array Students</title>
</head>
<body>

    <h1>{{ count($students) }} students</h1>
    @foreach ($students as $student )

    <li>{{ $student['name']}} is {{ $student['age'] }} years old </li>

    @endforeach

</body>
</html>
