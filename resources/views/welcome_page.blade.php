@extends('layouts.app')

@section('content')
    <h1 style="text-align:center; font-weight:700; margin-bottom:2rem;">Numbers Explorer</h1>
    <div class="grid" style="grid-template-columns: repeat(auto-fit,minmax(200px,1fr));">
        <a href="{{ url('/even-numbers') }}" class="card" style="text-decoration:none; color:#333;">
            <div style="font-size:3rem;">🔢</div>
            <h2>Even Numbers</h2>
            <p>See numbers from 1 to 100 and highlight evens.</p>
        </a>
        <a href="{{ url('/prime-numbers') }}" class="card" style="text-decoration:none; color:#333;">
            <div style="font-size:3rem;">🔍</div>
            <h2>Prime Numbers</h2>
            <p>Explore primes under 100 with color clues.</p>
        </a>
        <a href="{{ url('/multiplication-table') }}" class="card" style="text-decoration:none; color:#333;">
            <div style="font-size:3rem;">×</div>
            <h2>Multiplication Table</h2>
            <p>Multiplication table from 1 through 10.</p>
        </a>
    </div>
@endsection