@extends('layouts.admin')
@section('title', empty($koniug) ? 'Новое спряжение' : 'Редактирование спряжения')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($koniug)
      Редактирование  {{ $koniug->name }} спряжения
  @else
      Добавление нового спряжения
  @endisset  
</h3>
<form class="m-3" 
    @isset($koniug)
      action="{{ route('koniug.update', $koniug) }}"
    @else
      action="{{ route('koniug.store') }}" 
    @endisset
    enctype="multipart/form-data" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group w-50">
      <label for="exampleInputEmail1">Title</label>
      <input type="text" class="form-control w-60" id="exampleInputEmail1" name="title"
          value="{{old('title', isset($koniug) ? $koniug -> title : '')}}">
        @error('title')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
        <label for="exampleInputEmail2">Name</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail2" name="name"
          value="{{old('name', isset($koniug) ? $koniug -> name : '')}}"> 
        @error('name')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror     
    </div>  
    <div class="form-group w-50">
        <label for="exampleInputEmail3">Slug</label>
        <input type="text" class="form-control w-60" id="exampleInputEmail3" name="slug"
          value="{{old('slug', isset($koniug) ? $koniug -> slug : '')}}">  
          @error('slug')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
          @enderror     
    </div> 
    <button type="submit" class="btn btn-primary m-3">
      @isset($koniug)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
@endsection