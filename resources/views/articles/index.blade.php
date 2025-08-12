<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Controller </title>
</head>

<body>
    @foreach ($items as $item)
        <p>Hello {{ $item['name'] }} is {{ $item['age'] }} years old</p>
    @endforeach
</body>

</html>
