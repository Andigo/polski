@extends('layouts.admin')
@section('title', empty($letter) ? 'Новая буква' : 'Редактирование буквы')
@section('content')
    <form  method="POST" class="p-3"
        @isset($letter)
            action="{{route('letters.update', $letter)}}"
        @else
            action="{{route('letters.store')}}"
        @endisset
        enctype="multipart/form-data">
        @csrf
        @isset($letter)
            @method('PUT')
        @endisset
        <div class="d-flex">
            <div class="form-group w-50">
                <label for="title_input">Написание</label>
                <input type="text" class="form-control" id="title_input" name="write"
                    value="{{old('write', isset($letter) ? $letter -> write : '')}}">
                @error('write')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
            <div class="form-group w-50">
                <label for="title_input">Произношение</label>
                <input type="text" class="form-control" id="title_input" name="prononce"
                    value="{{old('prononce', isset($letter) ? $letter -> prononce : '')}}">
                @error('prononce')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
        </div>
        <div class="form-group mt-2">
            <label for="sound_input">Звуковой файл произношения буквы</label>
            <input type="file" class="form-control-file"
                id="sound_input" name="sound"
                value="{{ old('sound') }}">
                @error('sound')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
                @isset($letter->sound)
                    <div class="d-flex align-items-center">
                        <audio src="{{ asset("storage/" . $letter->sound) }}" controls></audio>
                        <div class="form-check" id="chk_sound">
                            <input class="form-check-input" type="checkbox" 
                                value="1" id="chb_sound" name="chb_sound">
                            <label class="form-check-label" for="chb_sound" 
                                 id="sound-label">
                                <span class="btn btn-danger" title="Удалить файл произношения буквы">&#128465</span>
                                <span class="btn btn-warning" title="Восстановить файл произношения буквы">&#x267B;</span>   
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
        <div class="d-flex">
            <div class="form-group w-50">
                <label for="slug_input">Slug</label>
                <input type="text" class="form-control" id="slug_input"
                    placeholder="Введите slug. Он должен быть уникальным и содержать латинские буквы, цифры и тире" name="slug"
                    value="{{old('slug', isset($letter) ? $letter -> slug : '')}}">
                <small id="slug_help" class="form-text text-muted">Только латинские буквы, цифры и символ -</small>
                @error('slug')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
            <div class="form-group w-50">
                <label for="title_input">Title</label>
                <input type="text" class="form-control" id="title_input"
                    placeholder="" name="title"
                    value="{{old('title', isset($letter) ? $letter -> title : '')}}">
                <small id="slug_help" class="form-text text-muted">Значение поля будет отображаться на гланой странице</small>
                @error('title')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
        </div>
        <div class="d-flex">
        <div class="form-group w-50">
            <label for="order_sel">Порядковый номер</label>
            <select class="form-control" id="order_sel" name="order">
                <option
                    @if(empty($letter))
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
                            @if (isset($letter) && $letter->order == $number)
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
        <div class="form-group w-50">
            <label for="class_sel">Класс букв</label>
                <select class="form-control" id="class_sel" name="category_id">
                  <option
                        @if(empty($letter))
                             selected
                        @endif
                        disabled>
                        Выберите категорию
                  </option>
                  @forelse($classes as $class)
                    @if (old('category_id') == $class->id)
                       <option value="{{ $class->id }}" selected>
                            {{ $class-> title }}
                        </option>
                    @else
                        <option value="{{$class->id}}"
                            @if (isset($letter) && $letter->category_id == $class->id)
                                selected
                            @endif
                        >{{$class->title}}
                        </option>
                    @endif
                     @empty
                        <option value="" disabled>Нет классов</option>
                     @endforelse
                </select>
                @error('class_id')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
        </div> 
    </div>      
        <div class="form-group">
            <label for="desc_text">Описание</label>
            <textarea class="form-control" id="desc_text" rows="3" name="description">
            {{old('description', isset($letter) ? $letter -> description : '')}}
            </textarea>
            @error('description')
                <div class="badge rounded-pill bg-danger">{{$message}}</div>
            @enderror
        </div>
        <div class="d-flex">
            <div class="form-group w-50">
                <label for="exp_text">Примеры</label>
                <textarea class="form-control" id="exp_text" rows="1" name="example">
                {{old('example', isset($letter) ? $letter -> example : '')}}
                </textarea>
                @error('example')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
            <div class="form-group w-50">
                <label for="mark_input">Отметка</label>
                <input type="text" class="form-control" id="mark_input" name="mark"
                    value="{{old('mark', isset($letter) ? $letter -> mark : '')}}">
                @error('mark')
                    <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
            </div>
        </div>
        <div class="form-group mt-2">
            <label for="sound_input">Звуковой файл произношения примеров</label>
            <input type="file" class="form-control-file"
                id="sound_input" multiple name="exsound" accept=".mp3"
                value="{{ old('exsound') }}">
                @error('exsound')
                <div class="badge rounded-pill bg-danger">{{$message}}</div>
                @enderror
                @isset($letter->exsound)
                <div class="d-flex align-items-center">
                    <audio src="{{ asset("storage/" . $letter->exsound) }}" controls></audio>
                    <div class="form-check" id = chk_exsound>
                        <input class="form-check-input" type="checkbox" 
                            value="1" id="chb_exsound" name="chb_exsound">
                        <label class="form-check-label" for="chb_exsound" 
                             id="exsound-label">
                            <span class="btn btn-danger" title="Удалить файл произношения примера">
                                &#128465
                            </span> 
                            <span class="btn btn-warning" title="Восстановить файл произношения примера">
                                &#x267B;
                            </span>  
                        </label>
                    </div>
                    <script>
                        document.querySelector('#chk_exsound').onclick = function(e){
                            let audio = this.previousElementSibling;
                            if(document.querySelector("#chb_exsound").checked){
                                audio.classList.add('hidden');
                            }else{
                                audio.classList.remove('hidden');
                            }
                            
                        }
                    </script> 
                </div>                    
                @endisset
        </div> 
        <button class="btn btn-primary m-2" type="submit">
            @isset($letter)
                Изменить
            @else
                Добавить
            @endisset
        </button>
    </form>       
  <script>
        
  </script>
@endsection
