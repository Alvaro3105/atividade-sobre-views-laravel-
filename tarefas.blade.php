
@extends('layout')
@section('title', "Perfil")
@section('content')

@foreach ($tarefas as $depois)
    <ul>
        <li>
            @if ($loop->first)
            <p>{{ $depois }} *DESTAQUE</p>
            @else
            <p>{{ $depois }}</p>
            @endif
        </li>
    </ul>
    
@endforeach

@endsection