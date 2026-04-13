@extends('layouts.admin')
@section('title', 'Редактирование времени')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
      Редактирование временм {{ $time->title }}  
</h3>
<form class="m-3" 
    action="{{ route('time.update', $time) }}"
    enctype="multipart/form-data" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group w-50">
      <label for="exampleInputEmail1">Ярлык</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail1" name="title"
          value="{{old('title', isset($time) ? $time -> title : '')}}">
        @error('title')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
        <label for="exampleInputEmail2">Заголовок</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail2" name="name"
          value="{{old('name', isset($time) ? $time -> name : '')}}"> 
        @error('name')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror     
    </div> 
    <div class="form-group w-50">
      <label for="exampleInputEmail4">Data-part</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail4" name="data"
        value="{{old('data', isset($time) ? $time -> data : '')}}"> 
        @error('data')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div> 
    <div class="form-group w-50">
      <label for="order_sel">Порядковый номер</label>
      <select class="form-control" id="order_sel" name="order">
          <option
              @if(empty($time))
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
                      @if (isset($time) && $time->order == $number)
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
        Сохранить изменения
    </button>
  </form>
@endsection