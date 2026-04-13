@extends('layouts.admin')
@section('title', empty($sprawy) ? 'Новый падеж' : 'Редактирование падежа')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($sprawy)
      Редактирование падежа {{ $sprawy->title }}
  @else
      Добавление нового падежа
  @endisset  
</h3>
<form class="m-3" 
    @isset($sprawy)
      action="{{ route('sprawy.update', $sprawy) }}"
    @else
      action="{{ route('sprawy.store') }}" 
    @endisset
    enctype="multipart/form-data" method="POST">
    @csrf
    @isset($sprawy)
      @method('PUT')
    @endisset
    <div class="form-group w-50">
      <label for="exampleInputEmail1">Title</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail1" name="title"
          value="{{old('title', isset($sprawy) ? $sprawy -> title : '')}}">
        @error('title')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
        <label for="exampleInputEmail2">Name</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail2" name="name"
          value="{{old('name', isset($sprawy) ? $sprawy -> name : '')}}"> 
        @error('name')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror     
    </div> 
    <div class="form-group w-50">
      <label for="exampleInputEmail4">Вопрос</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail4" name="question"
        value="{{old('question', isset($sprawy) ? $sprawy -> question : '')}}"> 
        @error('question')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div> 
    <div class="form-group w-50">
        <label for="exampleInputEmail3">Slug</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail3" name="slug"
          value="{{old('slug', isset($sprawy) ? $sprawy -> slug : '')}}">  
          @error('slug')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
          @enderror     
    </div> 
    <button type="submit" class="btn btn-primary m-3">
      @isset($sprawy)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
@endsection