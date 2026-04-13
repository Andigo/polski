@extends('layouts.base')
@section('title', 'Падежи')
@section('content')
<section class="cases">    
    <nav class="cases-list left-column">
        <ul>
            @foreach ($sprawy as $spr)
                <li id="{{ $spr->slug }}">
                    <a href="{{ route('spr_single', $spr) }}">{{ $spr->title }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    @if($sprawa->id != null)
        <nav class="cases-list right-column">
            <ul>                
                @foreach ($sprawa->sprawaInfs as $inf)
                    <li data-part="{{$inf->object->data}}">
                        {{ $inf->object->title }}
                    </li>
                @endforeach
            </ul>
        </nav>       
        <search class="cases-search" style="display: none">
            <form action="" method="get">
                <input type="search" name="search">
                <button>Поиск</button>
            </form>
        </search>    
    <section class="cases-content">
        <h2>{{ $sprawa->name }}</h2>
        <span class="cases-content-quests">{{ $sprawa->question }}</span>
        
        @foreach ($sprawa->sprawaInfs as $inform)
            <article id="{{ $inform->object->data }}">            
                <label>{{ $inform->name }}</label>
                <table>
                    <th>
                        <td>
                            @switch($inform->table_type)
                                @case(0)
                                    Мужской род
                                    @break
                                @case(1)
                                    1 лицо
                                    @break
                            @endswitch  
                        </td>
                        <td>
                            @switch($inform->table_type)
                                @case(0)
                                    Женский род
                                    @break
                                @case(1)
                                    2 лицо
                                    @break
                            @endswitch                         
                        </td>
                        <td>
                            @switch($inform->table_type)
                                @case(0)
                                    Средний род
                                    @break
                                @case(1)
                                    3 лицо
                                    @break
                            @endswitch                         
                        </td>
                    </th>
                    <tr>
                        <td>Единственное число</td>
                        <td class="inner-cell">{{ $inform->table1 }}</td>
                        <td class="inner-cell">{{ $inform->table2 }}</td>
                        <td class="inner-cell">{{ $inform->table3 }}</td>
                    </tr>
                    <tr>
                        <td>Множественное число</td>
                        <td class="inner-cell">{{ $inform->table4 }}</td>
                        <td class="inner-cell">{{ $inform->table5 }}</td>
                        <td class="inner-cell">{{ $inform->table6 }}</td>
                    </tr>
                </table>
                @if ($inform->note)
                    <div class="cases-note cases-info">
                        <p>{{ $inform->note }}</p>
                    </div> 
                @endif
                @if ($inform->example)
                    <div class="cases-example cases-info">
                        {{ $inform->example }} 
                    </div>
                @endif
                @if ($inform->important)                    
                    <div class="cases-important cases-info">
                        <span>!</span>
                        {{ $inform->important }} 
                    </div>  
                @endif                
            </article>  
        @endforeach    
    </section> 
  @endif    
</section>

<script>

    document.querySelectorAll('.cases-info').forEach(element => {
        element.innerHTML = element.textContent;
    });   

    // Активация пунктов меню левой колонки
    var arr = window.location.href.split('/');
    document.querySelectorAll('.left-column ul li').forEach((el)=>{
            if(el.getAttribute('id')==arr[arr.length-1]){
                el.classList.add('case-active');
            }
        }
    )

    // Активация пунктов меню правой колонки и появления нужной информации
    document.querySelector('.right-column').onclick = function(e){
        let articles = document.querySelectorAll('.cases-content article');
        polntLight(document.querySelectorAll('.right-column ul li'), 'case-active');
        polntLight(articles, 'visible');
        e.target.classList.add('case-active');
        makeVisible(articles, e.target.dataset.part, 'visible');
    }



    function polntLight(arr, className){
        arr.forEach(el => {
            if(el.classList.contains(className)){
                el.classList.remove(className);
            }
        })
    }

    function makeVisible(arr, id, className){
        arr.forEach(el =>{
            if(el.getAttribute('id') == id){
                el.classList.add(className);
            }
        })
    }
    
</script>
@endsection