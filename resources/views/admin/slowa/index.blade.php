@extends('layouts.admin')
@section('title', 'Слова')
@section('content')
<x-admin.menu/>
<div class="alert alert-secondary" role="alert">
    <a class="btn btn-success" href="{{ route('speechparts.index') }}">  
        Части речи
    </a>
    <a class="btn btn-primary" href="{{ route('ruswords.create') }}">  
        Добавить русское слово
    </a>
    <a class="btn btn-danger" href="{{ route('polwords.create') }}">  
        Добавить польское слово
    </a>
    <a class="btn btn-dark" href="">Добавить слова из файла</a>
</div>
<section>
    <div class="d-flex align-items-start p-3">
        <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            @forelse($parts as $part)
                <button class="nav-link" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">      
                    {{ $part->rus }} / {{ $part->pol }}
                </button>
            @empty
            <span>Нет добавленных частей речи</span>
            <a class="btn btn-primary" href="{{ route('speechparts.create') }}">  
                Добавить
             </a>
            @endforelse
        </div>    
        <div class="tab-content" id="v-pills-tabContent">
            <div class="input-group">
                <input type="search" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                <button type="button" class="btn btn-outline-primary" data-mdb-ripple-init>search</button>
            </div>
            <div id="resContent" class="alert alert-light" role="alert">
                <div class="mb-3">
                    @forelse ($polwords as $polword)
                        <a class='btn btn-danger' href="{{ route('polwords.show', $polword) }}">
                            {{ $polword->name }}
                            @if(($polword->sound != null))
                                <span class='play'>▷</span>
                            @endif
                        </a>
                    @empty
                        Нет добавленных польских слов
                    @endforelse
                </div>
                <div>
                    @forelse ($ruswords as $rusword)
                        <a class='btn btn-primary' href="{{ route('ruswords.show', $rusword) }}">
                            {{ $rusword->name }}
                            @if(($rusword->sound != null))
                                <span class='play'>▷</span>
                            @endif
                        </a>
                    @empty
                        Нет добавленных русских слов
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
