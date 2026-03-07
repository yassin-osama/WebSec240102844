<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Numbers Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: linear-gradient(90deg,#4b6cb7,#182848);
            padding: 0.75rem 1rem;
        }
        .navbar a {
            color: #fff;
            margin-right: 1.5rem;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }
        .navbar a.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #fff;
        }
        .container {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            text-align: center;
            padding: 1.5rem;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 10px;
        }
        .number-box {
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: background 0.2s;
            cursor: default;
        }
        .number-box.even { background: #d1e7dd; }
        .number-box.prime { background: #cfe2ff; }
        .number-box:hover { background: #eef2f7; }
        table {
            width: 100%;
            max-width: 600px;
            border-collapse: collapse;
            margin: auto;
        }
        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #4b6cb7;
            color: #fff;
        }
        tr:nth-child(even) { background: #f2f2f2; }
        td:hover { background: #e0e0e0; }
        .legend {
            margin: 1rem 0;
            font-size: 0.9rem;
        }
        @media (max-width: 600px) {
            .navbar a { display: block; margin: 0.5rem 0; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Welcome</a>
        <a href="{{ url('/even-numbers') }}" class="{{ request()->is('even-numbers') ? 'active' : '' }}">Even Numbers</a>
        <a href="{{ url('/prime-numbers') }}" class="{{ request()->is('prime-numbers') ? 'active' : '' }}">Prime Numbers</a>
        <a href="{{ url('/multiplication-table') }}" class="{{ request()->is('multiplication-table') ? 'active' : '' }}">Multiplication Table</a>
    </div>
</nav>
<div class="container">
    @yield('content')
</div>
</body>
</html>