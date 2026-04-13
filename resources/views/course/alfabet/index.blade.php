@extends('layouts.base')
@section('title', "Алфавит")
@section('content')
<section class="letters">
    @foreach ($cats as $cat)
        @if( count($cat->letters) > 0 )
            <aside class="letters-vowels">
                <label style="background-color: {{ $cat->color }};">
                    {{ $cat->title }}
                </label>
                <nav>
                    <ul>
                        @foreach ($cat->letters as $let)
                            <li style="background-color: {{ $cat->color }}">
                                <a href="{{ route('letter_info', $let) }}" >
                                    {{ $let->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </aside>
        @endif        
    @endforeach
</section>
@isset($letter)
<section class="info">
        <div class="info-writing cube" title="Написание буквы">{{ $letter->write }}</div>
        <div class="info-prononce cube" title="Произношение буквы">
            {{ $letter->prononce }}
            @isset($letter->sound)
                <button class="info-play" title="Воспроизвести">&#9654;</button>
                <audio allow="autoplay" src="{{ asset("storage/" . $letter->sound) }}"></audio> 
            @endisset
        </div>
        <span class="info-description">{{ $letter->description }}</span>
        <input type="hidden" value="{{ $letter->mark }}" id="mark">
        <div class="info-example" title="Пример">
            <span>{{ $letter->example }}</span>
            @isset($letter->exsound)
                <button class="info-play" title="Воспроизвести">&#9654;</button>
                <audio allow="autoplay" src="{{ asset("storage/" . $letter->exsound) }}"></audio> 
            @endisset                       
        </div>
</section>
<script>
    // Выделение изучаемой буквы в примере
    var elem = document.querySelector('.info-example span');
    let mark = document.querySelector('#mark').getAttribute('value');    
    if(elem.textContent.indexOf(mark) != -1){        
        let checked = checkSymbols(elem.textContent, mark);        
        elem.innerHTML = checked;
    }
    function checkSymbols(string, mark){
        var bold = '<b>'+ mark + '</b>';
        return string.replaceAll(mark, bold);
    }

    // Воспроизведение звукового файла
    if(document.querySelectorAll('.info button')){
        document.querySelectorAll('.info button').forEach(function(btn){
            src = btn.parentNode.querySelector('audio').getAttribute('src');
            btn.onclick = function(){
                new Audio(src).play();
            }        
        })
    }    

</script>
@endisset
@endsection