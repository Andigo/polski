@extends('layouts.admin')
@section('title', 'Пользователи')
@section('content')
<x-admin.menu/>
<section class="p-3">
  <h2 class="text-center">Удаленные пользователи</h2>
  <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Имя</th>
            <th scope="col">Почта</th>
            <th scope="col">Телефон</th>
            <th scope="col">Роль</th>
            <th scope="col">Удален</th>
          </tr>
        </thead>
        @isset($deleted)
        <tbody>
          @foreach($deleted as $user)
            <tr class="table-success">
              <td>{{ $user->user_id }}</td>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->phone }}</td>
              <td>{{ $user->role->title }}</td>
              <td>{{ $user->created_at }}</td>
            </tr>
          @endforeach
        </tbody>
      @endisset
      </table>
    </section>
@endsection