@extends('layouts.admin')
@section('title', 'Слова')
@section('content')
<x-admin.menu/>
    <div class="alert alert-danger text-center fs-1" role="alert">
    {{ $polword->name }}
    </div>
    <span class="centered">{{ $polword->speechpart->rus }}</span>    
    <div class="alert alert-warning text-center fs-1" role="alert">
    [ {{ $polword->transscript }} ]
    </div>
    <div class="alert alert-primary text-center fs-1" role="alert">
        @foreach ( $translates as $translate)
            {{ $translate->name }}
        @endforeach
    </div>
    @if (isset($polword->sound))
        <div class="alert alert-success text-center fs-1" role="alert">
            <audio src="{{ asset("storage/" . $polword->sound) }}" controls></audio>
        </div>
    @endif 
    @if (isset($polword->note))
        <div class="alert alert-success text-center fs-1" role="alert">
            {{ $polword->note }}        
        </div>
    @endif 
    <div class="alert alert-light text-center fs-1" role="alert">
         <a class="btn btn-warning centered" href="{{ route('polwords.edit', $polword) }}">Редактировать</a>
         <a class="btn btn-secondary" href="">Добавить еще перевод</a>
         <button class="btn btn-danger">Удалить</button>
    </div>
   

@endsection
