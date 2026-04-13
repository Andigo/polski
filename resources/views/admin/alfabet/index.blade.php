@extends('layouts.admin')
@section('title', 'Алфавит')
@section('content')
<x-admin.menu/>
  <h2 class="text-center">Польский алфавит</h2>
  <section class="d-flex">
    <section class="w-75 p-3">
      <h3>Буквы</h3>
      <a href="{{route('letters.create')}}" class="btn btn-success m-2">Добавить букву</a>
      @if($letters->isEmpty())
          <div class="alert alert-warning">
            Еще нет ни одной буквы
          </div>
      @else
      <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col">Написание</th>
            <th scope="col">Произношение</th>
            <th scope="col">Описание</th>
            <th scope="col">Примеры</th>
            <th scope="col">Slug</th>
            <th scope="col">Действия</th>
          </tr>
        </thead>
        <tbody class="overflow-auto">
          @foreach($letters as $letter)
            <tr class="table-{{ $letter->category->boot_class }}">
              <td>{{ $letter->write }}</td>
              <td>{{ $letter->prononce }}</td>
              <td>{{ $letter->description }}</td>
              <td>{{ $letter->example }}</td>
              <td>{{ $letter->slug }}</td>
              <td class="d-flex">
                <a href="{{ route('letters.edit', $letter) }}" class="btn btn-warning" title="Изменить">&#9998;</a>
                <button type="button" class="btn btn-danger del-btn" 
                    data-bs-toggle="modal" data-bs-target="#exampleModal"
                    data-msg="буква" data-permit="0"
                    data-group="letters/del/" id="{{ $letter->id }}" data-title = "{{$letter->title}}">
                    &#128465
                </button>
              </td>
            </tr>           
          @endforeach
          @endif
        </tbody>
      </table>
</section>
<section class="w-25 p-3">
      <h3>Категории</h3>
      @if(count($cats) < 5)
      <a href="{{route('categories.create')}}" class="btn btn-success m-2">
        Добавить категорию букв
      </a>
      @else
        <div class="alert alert-warning">
            Использовано максимальное количество категорий
        </div>
      @endif
      @forelse ($cats as $cat)
        <div class="alert alert-{{$cat->boot_class}} d-flex justify-content-around" role="alert">
          <span>
            {{$cat->title}}
          </span>        
          <div class="d-flex justify-content-between">
            <a href="{{route('categories.edit', $cat)}}" class="btn btn-warning mr-2" title="Исправить">&#9998;</a>
            <button type="button" class="btn btn-danger del-btn" 
              data-bs-toggle="modal" data-bs-target="#exampleModal"
              data-msg="категория" data-permit="{{$cat->letters->count()}}"
              data-group="letters/categories/" id="{{ $cat->id }}" data-title = "{{$cat->title}}">
              &#128465
            </button>           
          </div>        
        </div>
      @empty
         <div class="alert alert-warning">
            Нет ни одной категории
          </div> 
      @endforelse          
    </section>
  </section>
   <!-- Modal -->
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
          var string ="Будет удалена "+ this.dataset.msg + " " + this.dataset.title;
        }else{          
          var string = "Удаление невозможно. К данной категории привязаны буквы. Удалите их или переведите в другие категории ";
          if(!footer.classList.contains('d-none')){
            footer.classList.add('d-none')
          }
        }        
        document.querySelector(".modal-body").textContent = string;       
      }
    })     
  </script>
@endsection