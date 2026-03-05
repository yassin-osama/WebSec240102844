<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Numbers 1 to 100</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .number { display: inline-block; width: 30px; text-align: center; margin: 2px; padding: 4px; }
        .prime { color: green; }
        .special { color: red; } /* for 11 specifically */
    </style>
</head>
<body>
    <h1>Numbers from 1 to 100</h1>

    @php
        function isPrime($n) {
            if ($n <= 1) return false;
            if ($n <= 3) return true;
            if ($n % 2 == 0) return false;
            for ($j = 3; $j * $j <= $n; $j += 2) {
                if ($n % $j == 0) return false;
            }
            return true;
        }
    @endphp

    <div>
    @for ($i = 1; $i <= 100; $i++)
        @php
            $classes = 'number';
            if ($i === 11) {
                $classes .= ' special';
            } elseif (isPrime($i)) {
                $classes .= ' prime';
            }
        @endphp
        <span class="{{ $classes }}">{{ $i }}</span>
    @endfor
    </div>
</body>
</html>
