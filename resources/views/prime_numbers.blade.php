@extends('layouts.app')

@section('content')
    <h1 style="text-align:center; margin-bottom:1.5rem;">Prime Numbers 1–100</h1>
    <div class="legend">
        <span class="number-box prime" style="display:inline-block; width:auto;">Prime</span>
        <span style="margin-left:1rem;">Non-prime</span>
    </div>
    <div class="grid">
        @php
            function isPrime($n) {
                if ($n < 2) return false;
                for ($j = 2; $j <= sqrt($n); $j++) {
                    if ($n % $j === 0) return false;
                }
                return true;
            }
        @endphp
        @for ($i = 1; $i <= 100; $i++)
            <div class="number-box {{ isPrime($i) ? 'prime' : '' }}">
                {{ $i }}
            </div>
        @endfor
    </div>
@endsection