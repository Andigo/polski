@extends('layouts.admin')
@section('title', 'Пользователи')
@section('content')
<x-admin.menu/>
<div class="d-flex">
  <section class="w-75 p-3">
  <h2 class="text-center">Пользователи</h2>
  <a href="{{route('users.create')}}" class="btn btn-success">Добавить пользователя</a>
  <a href="{{ 'destroyed' }}" class="btn btn-danger">Список удаленных пользователей</a>
  <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col">Имя</th>
            <th scope="col">Почта</th>
            <th scope="col">Телефон</th>
            <th scope="col">Роль</th>
            @admin
              <th scope="col">Действия</th>
            @endadmin
          </tr>
        </thead>
        @isset($users)
        <tbody>
          @foreach($users as $user)
            <tr class="table-success">
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->phone }}</td>
              <td>{{ $user->role->title }}</td>
              @admin
                <td class="d-flex">
                  <a href="{{ route('users.edit', $user) }}" class="btn btn-warning" title="Изменить">&#9998;</a>
                  <button type="button" class="btn btn-danger del-btn" 
                    title="Удалить"
                    data-bs-toggle="modal" data-bs-target="#exampleModal"
                    data-msg=" пользователь" data-permit="0"
                    data-group="users/" id="{{ $user->id }}" data-title = "{{$user->name}}">
                      &#128465
                  </button>
                </td>
              @endadmin
            </tr>
          @endforeach
        </tbody>
      @endisset
      </table>
    </section>
    <section>
      <h4>Роли пользователей</h4>
      <a href="{{ route('roles.create') }}" class="btn btn-success">Добавить роль</a>
    @forelse ($roles as $role)
      <div class="alert alert-success  d-flex justify-content-around mt-3" role="alert">
        <span>
          {{$role->title}}
        </span>
        @if($role->title != 'admin')
         @if($role->title != 'student')
          @admin
          <div class="d-flex justify-content-between">
            <a href="{{route('roles.edit', $role)}}" class="btn btn-warning mr-2" title="Исправить">&#9998;</a>
            <button type="button" class="btn btn-danger del-btn" 
              title="Удалить роль"
              data-bs-toggle="modal" data-bs-target="#exampleModal"
              data-msg="а роль" data-permit="{{$role->users->count()}}"
              data-group="roles/" id="{{ $role->id }}" data-title = "{{$role->title}}">
              &#128465
            </button>
          </div>
           @endadmin
          @endif
        @endif
      </div>
    @empty
      <div class="alert alert-warning">
          Нет ни одной роли
        </div>
    @endforelse
  </section>
  </div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger" id="exampleModalLabel">UWAGA</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form  method="POST" id="del-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" title="Удалить">Удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.del-btn').forEach((el) => {
        el.onclick = function(){
            var footer = document.querySelector('.modal-footer');
            var action = (this.dataset.group + this.getAttribute('id')).toString();
            document.querySelector('#del-form').setAttribute('action', action);
            if(this.dataset.permit == 0){
                if(footer.classList.contains('d-none')){
                    footer.classList.remove('d-none')
                }
                var string ="Будет удален"+ this.dataset.msg + " " + this.dataset.title;
            }else{
                var string = "Удаление невозможно. К данной роли привязаны пользователи. Удалите их или переведите в другие роли ";
                if(!footer.classList.contains('d-none')){
                    footer.classList.add('d-none')
                }
            }
            document.querySelector(".modal-body").textContent = string;
        }
    })
</script>
@endsection
