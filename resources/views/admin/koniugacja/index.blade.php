@extends('layouts.admin')
@section('title', 'Спряжения глаголов')
@section('content')
<x-admin.menu/>
    <div class="d-flex align-items-start p-3">
        <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
          <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Информация</button>
          <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Список спряжений</button>
          <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">Список времен</button>          
        </div>
        <div class="tab-content p-3 w-100" id="v-pills-tabContent">
          <div class="tab-pane fade show active w-100" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
            <div class="form-group d-flex outline-0 w-100" id="selects" >
              <select id="koniug" class="form-select form-select-lg mb-3 w-50" aria-label=".form-select-lg example">
                <option value="null" selected disabled>Выберите Спряжение</option>
                @foreach ($kons as $kon)
                  <option value="{{ $kon->id }}">{{ $kon->title }}</option>
                @endforeach
              </select>
              <select id="time" class="form-select form-select-lg mb-3 w-50" aria-label=".form-select-lg example">
                <option value="null" selected disabled>Выберите время</option>
                @foreach ($time as $obj)
                  <option value="{{ $obj->id }}">{{ $obj->title }}</option>
                @endforeach
              </select>
            </div>
            <div id="content" class="w-100">
            </div>          
          </div>
          <!--Спряжения-->
          <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
            <a href="{{ route('koniug.create') }}" class="btn btn-primary m-3 d-none">Добавить</a>
            <table class="table table-bordered">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Ярлык</th>
                    <th scope="col">Заголовок</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Действия</th>
                  </tr>
                </thead>
                <tbody>                  
                  @foreach ( $kons as $kon)
                    <tr>
                      <th scope="row">{{ $kon->id }}</th>
                      <td>{{ $kon->title }}</td>
                      <td>{{ $kon->name }}</td>
                      <td>{{ $kon->slug }}</td>
                      <td>
                          
                      </td>                                       
                    </tr>
                  @endforeach     
                </tbody>
            </table>            
          </div>
          <!--Времена-->
          <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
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
                  @foreach ($time as $obj)
                    <tr>
                      <th scope="row">{{ $obj->order }}</th>
                      <td>{{ $obj->title }}</td>
                      <td>{{ $obj->name }}</td>
                      <td>{{ $obj->data }}</td>
                      <td class="d-flex justify-content-between">
                          <a href="{{ route('time.edit', $obj) }}" class="btn btn-warning mr-3">Изменить</a>                          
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
                var koniug = document.querySelector('#koniug').value;
                var time = document.querySelector('#time').value;
                $.ajax({
                    url: '/polski/public/api/czasownik',
                    method: 'get', 
                    data: {
                        koniug: koniug,
                        time: time
                    },
                    success: function(data){
                        document.querySelector('#content').innerHTML = data;
                    }
                })
            }
        }
      </script>
@endsection
