@extends('layouts.admin')
@section('title', 'Части речи')
@section('content')
  <x-admin.menu/>
  <h2>Части речи</h2>
  <a class="btn btn-primary" href="{{ route('speechparts.create') }}">  
    Добавить новую
  </a>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Название рус</th>
          <th scope="col">Название пол</th>
          <th scope="col">Slug</th>
          <th scope="col">Действия</th>
        </tr>
      </thead>
      <tbody>
        @forelse($parts as $part)
        <tr>
          <th style='color: {{ $part->color }}'>{{ $part->rus }}</th>
          <td>{{ $part->pol }}</td>
          <td>{{ $part->slug }}</td>
          <td class="d-flex">
              <a class="btn btn-info" href="{{ route('speechparts.show', $part) }}" title="Обзор всех данных">
                Показать
              </a>
              <a class="btn btn-warning" href="{{ route('speechparts.edit', $part) }}" title="Редактирование части речи">
                Редактировать
              </a>
              <form  method="POST">
                @csrf
                @method('DELETE')
                  <button type="submit" class="btn btn-danger" title="Удалить"> Удалить
                  </button>
              </form>
          </td>
        </tr>
        @empty
          <span>Нет добавленных частей речи</span>
        @endforelse
      </tbody>
</table>
@endsection
