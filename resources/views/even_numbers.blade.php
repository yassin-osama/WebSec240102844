@extends('layouts.app')

@section('content')
    <h1 style="text-align:center; margin-bottom:1.5rem;">Even Numbers 1–100</h1>
    <div class="legend">
        <span class="number-box even" style="display:inline-block; width:auto;">Even</span>
        <span style="margin-left:1rem;">Odd</span>
    </div>
    <div class="grid">
        @for ($i = 1; $i <= 100; $i++)
            <div class="number-box {{ $i % 2 === 0 ? 'even' : '' }}">
                {{ $i }}
            </div>
        @endfor
    </div>
@endsection