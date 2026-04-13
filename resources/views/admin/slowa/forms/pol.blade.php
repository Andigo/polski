@extends('layouts.admin')
@section('title', empty($polword) ? 'Новое слово' : 'Редактирование слова')
@section('content')
<x-admin.menu/>
<h3 class="m-3">
  @isset($polword)
      Редактирование слова {{ $polword->title }}
  @else
      Добавление нового слова
  @endisset  
</h3>
<form class="m-3" 
    @isset($part)
      action="{{ route('polwords.update', $polword) }}"
    @else
      action="{{ route('polwords.store') }}" 
    @endisset
    enctype="multipart/form-data" method="POST">
    @csrf
    @isset($polword)
      @method('PUT')
    @endisset
    <div class="form-group w-50">
      <label for="Input1">Написание слова</label>
      <input type="text" class="form-control w-60" id="Input1" name="name"
          value="{{old('name', isset($polword) ? $polword -> name : '')}}">
        @error('name')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="lSelect1">Часть речи</label>
      <select class="form-control" id="lSelect1" name="speechpart_id">
        <option disabled 
        @if(empty($polword))
          selected
        @endif
        >
          Выберите часть речи
        </option>
        @forelse($parts as $part)
          @if (old('speechpart_id') == $part->id)
            <option value="{{ $part->id }}" selected>
                {{ $part->rus }}
            </option>
          @else
            <option value="{{ $part->id }}"
                @if (isset($polword) && $polword->speechpart_id == $part->id)
                  selected
                @endif
                >{{ $part->rus }}
            </option>
          @endif
        @empty
          <option disabled>Нет добавленных частей речи</option>
        @endforelse
      </select>
      @error('speechpart_id')
            <div class="badge rounded-pill bg-danger">{{$message}}</div>
      @enderror 
    </div>
    <div class="form-group  w-50">
      <label for="File1">Звуковой файл</label>
      <input type="file" class="form-control-file" id="File1" name="sound">
      @error('sound')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
      @enderror
      @isset($polword->sound)
        <div class="d-flex align-items-center">
            <audio src="{{ asset("storage/" . $polword->sound) }}" controls></audio>
                <div class="form-check" id="chk_sound">
                    <input class="form-check-input" type="checkbox" 
                        value="1" id="chb_sound" name="chb_sound">
                          <label class="form-check-label" for="chb_sound" 
                                 id="sound-label">
                              <span class="btn btn-danger" title="Удалить файл">&#128465
                              </span>
                              <span class="btn btn-warning" title="Восстановить">&#x267B;
                              </span>   
                          </label>
                  </div>
        </div> 
        <script>
            document.querySelector('#chk_sound').onclick = function(e){
                let audio = this.previousElementSibling;
                    if(document.querySelector("#chb_sound").checked){
                        audio.classList.add('hidden');
                    }else{
                        audio.classList.remove('hidden');
                    }
                            
                }
        </script>                   
      @endisset
    </div>
    <div class="form-group w-50">
      <label for="Textarea1">Дополнительная информация</label>
       <textarea class="form-control" id="Textarea1" rows="3" name="note" 
       placeholder="{{old('note', isset($part) ? $part -> note : '')}}">      
       </textarea>
        @error('note')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input3">Транскрипция</label>
      <input type="text" class="form-control w-60" id="Input3" name="transscript"
          value="{{old('transscript', isset($polword) ? $polword -> transscript : '')}}">
        @error('transscript')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <div class="form-group w-50">
      <label for="Input4">Перевод</label>
      @if(isset($polword))
        @foreach ( $translates as $translate)
          <input type="text" class="form-control w-60" id="Input4" 
          name="translate" value="{{old('translate', isset($polword) ? $translate->name : '')}}">
        @endforeach        
      @else
        <input type="text" class="form-control w-60" id="Input4" name="translate"
          value="{{old('translate', '')}}">
      @endif
        @error('translate')
          <div class="badge rounded-pill bg-danger">{{$message}}</div>
        @enderror      
    </div>
    <button type="submit" class="btn btn-primary m-3">
      @isset($polword)
        Сохранить изменения
      @else
        Добавить
      @endisset
    </button>
  </form>
@endsection