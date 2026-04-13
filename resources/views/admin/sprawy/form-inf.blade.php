@extends('layouts.admin')
@section('title', empty($info) ? 'Новая информация' : 'Редактирование информации')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($info)
      Редактирование информации
  @else
      Добавление новой информации
  @endisset  
</h3>
<form class="m-3" method="POST"     
    @isset($info)
      action="{{ route('info.update', $info) }}"         
    @else
      action="{{ route('info.store') }}" 
    @endisset> 
    @csrf 
    @isset($info) 
      @method('PUT')
    @endisset  
    <div class="form-group w-50">
      @if(isset($info))
        <div class="alert alert-secondary" role="alert">
          {{ $info->sprawa->name }}
        </div>
        <input type="text" class="form-control w-60 d-none" name="sprawa_id"
          value="{{ $info->sprawa_id }}">        
      @else
        <select autofocus class="form-select form-select-lg mb-3" 
          aria-label=".form-select-lg example" name="sprawa_id" required>
          <option selected disabled>Выберите падеж</option>
          @foreach ($sprawy as $spr)
            <option value="{{ $spr->id }}"
              @if(old('sprawa_id') == $spr->id)
                selected
              @endif
              >
              {{ $spr->title }}
            </option>
          @endforeach
        </select>
        @error('sprawa_id')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror 
      @endif
      @if(isset($info))
        <div class="alert alert-secondary" role="alert">
          {{ $info->object->title }}
        </div>
        <input type="text" class="form-control w-60 d-none" name="object_id"
          value="{{ $info->object_id }}">        
      @else
        <div id="select-content">

        </div>
        @error('object_id')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror
      @endif
    </div>
    <div class="mt-3">
      <h4>Вид таблицы</h4>
      <div id="radio">
        @foreach ([0 => 'По родам', 1 => 'По лицам'] as $key=>$data)
          <div>
            <input type="radio" id="radio{{ $key }}"
              name="table_type" value="{{ $key }}"
              @if (isset($info) && $info->table_type == $key)
                  checked
              @elseif(!isset($info) && $key==0) 
                  checked             
              @endif/>
            <label for="radio{{ $key }}">{{ $data }}</label>
          </div>
        @endforeach
      </div>
    </div>    
    <table class="table table-hover">
      <thead>
        <tr>
          <th scope="col"></th>
          <th scope="col" class="column">Мужской род</th>
          <th scope="col" class="column">Женский род</th>
          <th scope="col" class="column">Средний род</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <th scope="row">Ед. число</th>
          <td>
            <input type="text" class="form-control @error('table1') 'is-invalid' @enderror"  name = 'table1'
            value="{{old('table1', isset($info) ? $info -> table1 : '')}}" required>
          </td>
          <td>            
            <input type="text" class="form-control"  name = 'table2'
            value="{{old('table2', isset($info) ? $info -> table2 : '')}}" required>
          </td>
          <td>
            <input type="text" class="form-control"  name = 'table3'
            value="{{old('table3', isset($info) ? $info -> table3 : '')}}" required>
          </td>
        </tr>
        <tr>
          <th scope="row">Мн. число</th>
          <td>
            <input type="text" class="form-control"  name = 'table4'
            value="{{old('table4', isset($info) ? $info -> table4 : '')}}" required>
          </td>
          <td>
            <input type="text" class="form-control"  name = 'table5'
            value="{{old('table5', isset($info) ? $info -> table5 : '')}}" required>
          </td>
          <td>
            <input type="text" class="form-control"  name = 'table6'
            value="{{old('table6', isset($info) ? $info -> table6 : '')}}" required>
          </td>
        </tr>
      </tbody>
    </table>
    <h4>Примечание</h4>
      <button class="btn btn-success" data-id='0' data-text='<b></b>'>Жирный</button>
      <button class="btn btn-success" data-id='0' data-text='<i></i>'>Курсив</button>
      <button class="btn btn-success" data-id='0' data-text='</br>'>Перенос строки</button>
    <textarea class="form-control mt-2"rows="3" name="note" id='0'>
      {{old('note', isset($info) ? $info -> note : '')}}
    </textarea>
    <h4>Примеры</h4>
      <button class="btn btn-success" data-id='1' data-text='<b></b>'>Жирный</button>
      <button class="btn btn-success" data-id='1' data-text='<i></i>'>Курсив</button>
      <button class="btn btn-success" data-id='1' data-text='</br>'>Перенос строки</button>
    <textarea class="form-control mt-2"rows="3" name="example" id='1'>
      {{old('example', isset($info) ? $info -> example : '')}}
    </textarea>
    <h4>Важная информация</h4>
      <button class="btn btn-success" data-id='2' data-text='<b></b>'>Жирный</button>
      <button class="btn btn-success" data-id='2' data-text='<i></i>'>Курсив</button>
      <button class="btn btn-success" data-id='2' data-text='</br>'>Перенос строки</button>
    <textarea class="form-control mt-2" rows="3" name="important" id='2'>
      {{old('important', isset($info) ? $info -> important : '')}}
    </textarea>
    <button type="submit" class="btn btn-primary m-3">
      @isset($info)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
  <script>
    const arr = [
        ['Мужской род','Женский род','Средний род'],
        ['1 лицо','2 лицо', '3 лицо']
    ];
    var elements = document.querySelectorAll('.column'); 
    fillText(document.querySelector('input[type="radio"][name="table_type"]:checked').getAttribute('value'));
    // Меняем текст заголовков таблицы при изменении состояния управляющих радиокнопок
    document.querySelector('#radio').onchange = function(e){      
      fillText(e.target.getAttribute('value'));
    }
    function fillText(selector){
      elements.forEach((el, key) =>{
        el.textContent = arr[selector][key];
      })
    }
    if(document.querySelector('select[name="sprawa_id"]')){
      var select = document.querySelector('select[name="sprawa_id"]');
        select.onchange = function(e){          
          var value = e.target.value;
          console.log(value);
                $.ajax({
                    url: '/polski/public/api/objects',
                    method: 'get', 
                    data: {
                        'spr': value
                    },
                    success: function(data){
                        document.querySelector('#select-content').innerHTML = data;
                    }
                })
            }
        }

        // мини-редактор текста textarea
        document.querySelectorAll('.btn-success').forEach(el=>{
          el.onclick = function(e){
            e.preventDefault();
            insertText(el.dataset.id, el.dataset.text);
          }
        })

        function insertText( id, text ) {
            //ищем элемент по id
            var txtarea = document.getElementById(id);
            //ищем первое положение выделенного символа
            var start = txtarea.selectionStart;
            //ищем последнее положение выделенного символа
            var end = txtarea.selectionEnd;
            // текст до + вставка + текст после (если этот код не работает, значит у вас несколько id)
            var finText = txtarea.value.substring(0, start) + text + txtarea.value.substring(end);
            // подмена значения
            txtarea.value = finText;
            // возвращаем фокус на элемент
            txtarea.focus();
            // возвращаем курсор на место - учитываем выделили ли текст или просто курсор поставили
            txtarea.selectionEnd = ( start == end )? (end + text.length) : end ;
        }
   
  </script>
@endsection