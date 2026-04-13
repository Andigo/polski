@extends('layouts.admin')
@section('title', empty($object) ? 'Новая часть речи' : 'Редактирование части речи')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($object)
      Редактирование части речи {{ $object->title }}
  @else
      Добавление новой части речи
  @endisset  
</h3>
<form class="m-3" 
    @isset($object)
      action="{{ route('objects.update', $object) }}"
    @else
      action="{{ route('objects.store') }}" 
    @endisset
    enctype="multipart/form-data" method="POST">
    @csrf
    @isset($object)
      @method('PUT')
    @endisset
    <div class="form-group w-50">
      <label for="exampleInputEmail1">Ярлык</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail1" name="title"
          value="{{old('title', isset($object) ? $object -> title : '')}}">
        @error('title')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
        <label for="exampleInputEmail2">Заголовок</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail2" name="name"
          value="{{old('name', isset($object) ? $object -> name : '')}}"> 
        @error('name')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror     
    </div> 
    <div class="form-group w-50">
      <label for="exampleInputEmail4">Data-part</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail4" name="data"
        value="{{old('data', isset($object) ? $object -> data : '')}}"> 
        @error('data')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div> 
    <div class="form-group w-50">
      <label for="order_sel">Порядковый номер</label>
      <select class="form-control" id="order_sel" name="order">
          <option
              @if(empty($object))
                  selected
              @endif
                  disabled>
                   Выберите номер
          </option>
          @forelse($numbers as $number)
              @if(old('order') == $number)
                  <option value="{{ $number }}" selected>
                      {{$number}}
                  </option>
              @else
                  <option value="{{$number}}"
                      @if (isset($object) && $object->order == $number)
                          selected
                      @endif
                      >
                      {{$number}}
                  </option>
              @endif
              @empty
                  <option value="" disabled>Нет номеров</option>
              @endforelse
      </select>
          @error('order')
              <div class="badge rounded-pill bg-danger">{{$message}}</div>
          @enderror
  </div>
    <button type="submit" class="btn btn-primary m-3">
      @isset($object)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
@endsection