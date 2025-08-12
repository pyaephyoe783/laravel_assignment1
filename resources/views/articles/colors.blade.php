<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=., initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Colors</title>
</head>
<body>
    <h1>{{ count($colors) }} Colors</h1>
    <ul>
        @foreach ($colors as $color )
           <li> {{ $color }} </li>
        @endforeach
    </ul>
</body>
</html>
