@extends('layouts.app')

@section('content')
    <h1 style="text-align:center; margin-bottom:1.5rem;">Multiplication Table</h1>

    <form method="GET" action="{{ url('/multiplication-table') }}" style="text-align:center; margin-bottom:2rem;">
        <input type="number" name="number" value="{{ request('number') }}" min="1" placeholder="Enter a number"
               style="padding:0.5rem 1rem; border-radius:8px; border:1px solid #ccc; width:120px;" required>
        <button type="submit" style="padding:0.5rem 1rem; margin-left:0.5rem; border:none; border-radius:8px; background:#4b6cb7; color:#fff; cursor:pointer; transition:background 0.2s;">
            Generate Table
        </button>
    </form>

    @if(request()->has('number') && $n = intval(request('number')) and $n > 0)
        <table>
            <thead>
                <tr>
                    <th>×</th>
                    <th>{{ $n }}</th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 1; $i <= 10; $i++)
                    <tr>
                        <th>{{ $i }}</th>
                        <td>{{ $n * $i }}</td>
                    </tr>
                @endfor
            </tbody>
        </table>
    @endif
@endsection