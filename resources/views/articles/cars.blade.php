<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cars Nested Array</title>
</head>

<body>
    @php
        $cars = [
            ['make' => 'Ford', 'color' => 'Blue', 'engine_power_hp' => 200],
            ['make' => 'Volvo', 'color' => 'Red', 'engine_power_hp' => 180],
            ['make' => 'BMW', 'color' => 'Black', 'engine_power_hp' => 300],
            ['make' => 'Mercedes', 'color' => 'Silver', 'engine_power_hp' => 250],
            ['make' => 'Toyota', 'color' => 'White', 'engine_power_hp' => 150],
        ];
    @endphp

    <div>
        @foreach ($cars as $car)
        @php
            $keys = array_keys($car);
        @endphp

            <li>{{ $car['make'] }} is {{ $car['color'] }} and {{ $keys[2]}} is {{ $car['engine_power_hp'] }}</li>
        @endforeach
    </div>
</body>

</html>
