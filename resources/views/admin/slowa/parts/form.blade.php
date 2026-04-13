@extends('layouts.admin')
@section('title', empty($speechpart) ? 'Новая часть речи' : 'Редактирование части речи')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($speechpart)
      Редактирование части речи {{ $speechpart->rus }}
  @else
      Добавление новой части речи
  @endisset  
</h3>
<form class="m-3" 
    @isset($speechpart)
      action="{{ route('speechparts.update', $speechpart) }}"
    @else
      action="{{ route('speechparts.store') }}" 
    @endisset
    enctype="multipart/form-data" method="POST">
    @csrf
    @isset($speechpart)
      @method('PUT')
    @endisset
    <div class="form-group w-50">
      <label for="Input1">Название русское</label>
      <input type="text" class="form-control w-60" id="Input1" name="rus"
          value="{{old('rus', isset($speechpart) ? $speechpart -> rus : '')}}">
        @error('rus')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input2">Название польское</label>
      <input type="text" class="form-control w-60" id="Input2" name="pol"
          value="{{old('pol', isset($speechpart) ? $speechpart -> pol : '')}}">
        @error('pol')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input3">Вопрос части речи по русски</label>
      <input type="text" class="form-control w-60" id="Input3" 
        name="rus_question" 
        value="{{old('rus_question', isset($speechpart) ? $speechpart -> rus_question  : '')}}">
        @error('rus_question')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input4">Вопрос части речи по польски</label>
      <input type="text" class="form-control w-60" id="Input4" 
        name="pol_question" 
        value="{{old('pol_question', isset($speechpart) ? $speechpart -> pol_question : '')}}">
        @error('pol_question')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input5">Slug</label>
      <input type="text" class="form-control w-60" id="Input5" 
        name="slug" 
        value="{{old('slug', isset($speechpart) ? $speechpart -> slug : '')}}">
        @error('slug')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Textarea1">Дополнительная информация</label>
       <textarea class="form-control" id="Textarea1" rows="3" name="note" 
       placeholder="{{old('note', isset($speechpart) ? $speechpart -> note : '')}}">      
       </textarea>
        @error('note')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="ColorInput" class="form-label">Цвет фона</label>
      <input type="color" class="form-control form-control-color" 
        id="ColorInput" 
        value="{{old('color', isset($speechpart) ? $speechpart -> color : '#563d7c')}}" title="Выберите цвет" name='color'>
      @error('color')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
      @enderror 
    </div>  
    <button type="submit" class="btn btn-primary m-3">
      @isset($speechpart)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
@endsection
#563d7c