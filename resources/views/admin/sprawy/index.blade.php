@extends('layouts.admin')
@section('title', 'Падежи')
@section('content')
<x-admin.menu/>
    <div class="d-flex align-items-start p-3">
        <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
          <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Информация</button>
          <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Список падежей</button>
          <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">Список частей речи</button>          
        </div>
        <div class="tab-content p-3 w-100" id="v-pills-tabContent">
          <div class="tab-pane fade show active w-100" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
            <div class="form-group d-flex outline-0 w-100" id="selects" >
              <select id="sprawa" class="form-select form-select-lg mb-3 w-50" aria-label=".form-select-lg example">
                <option value="null" selected disabled>Выберите падеж</option>
                @foreach ($sprawas as $spr)
                  <option value="{{ $spr->id }}">{{ $spr->title }}</option>
                @endforeach
              </select>
              <select id="object" class="form-select form-select-lg mb-3 w-50" aria-label=".form-select-lg example">
                <option value="null" selected disabled>Выберите часть речи</option>
                @foreach ($objs as $obj)
                  <option value="{{ $obj->id }}">{{ $obj->title }}</option>
                @endforeach
              </select>
            </div>
            <div id="content" class="w-100">
            </div>          
          </div>
          <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
            <a href="{{ route('sprawy.create') }}" class="btn btn-primary m-3 d-none">Добавить</a>
            <table class="table table-bordered">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Ярлык</th>
                    <th scope="col">Заголовок</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Вопросы</th>
                    <th scope="col">Действия</th>
                  </tr>
                </thead>
                <tbody>                  
                  @foreach ( $sprawas as $sprawa)
                    <tr>
                      <th scope="row">{{ $sprawa->id }}</th>
                      <td>{{ $sprawa->title }}</td>
                      <td>{{ $sprawa->name }}</td>
                      <td>{{ $sprawa->slug }}</td>
                      <td>{{ $sprawa->question }}</td>
                      <td>
                          <a href="{{ route('sprawy.edit', $sprawa) }}" class="btn btn-warning">
                              Изменить
                          </a>
                      </td>                                       
                    </tr>
                  @endforeach     
                </tbody>
            </table>            
          </div>
          <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
            <a href="{{ route('objects.create') }}" class="btn btn-primary m-3">Добавить</a>
            <table class="table table-bordered">
                <thead>
                  <tr>
                    <th scope="col">№</th>
                    <th scope="col">Ярлык</th>
                    <th scope="col">Заголовок</th>
                    <th scope="col">Data-part</th>
                    <th scope="col">Действия</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($objs as $obj)
                    <tr>
                      <th scope="row">{{ $obj->order }}</th>
                      <td>{{ $obj->title }}</td>
                      <td>{{ $obj->name }}</td>
                      <td>{{ $obj->data }}</td>
                      <td class="d-flex justify-content-between">
                          <a href="{{ route('objects.edit', $obj) }}" class="btn btn-warning mr-3">Изменить</a>
                          <form  method="POST" action="{{ route('objects.destroy', $obj) }}">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-danger" title="Удалить">Удалить</button>
                          </form>
                      </td>
                    </tr>                      
                  @endforeach                      
                </tbody>
            </table>            
          </div>
        </div>
      </div>
      <script>
        if(document.querySelector('#selects')){
            var selects = document.querySelector('#selects');
            selects.onchange = function(e){
                var sprawa = document.querySelector('#sprawa').value;
                var object = document.querySelector('#object').value;
                $.ajax({
                    url: '/polski/public/api/info',
                    method: 'get', 
                    data: {
                        spr: sprawa,
                        obj: object
                    },
                    success: function(data){
                        document.querySelector('#content').innerHTML = data;
                    }
                })
            }
        }
      </script>
@endsection
