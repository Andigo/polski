@extends('layouts.base')
@section('title', 'Спряжение глаголов')
@section('content')
 	<section class="cases">    
    <nav class="cases-list left-column">
        <ul>
            @foreach ($kons as $kon)
                <li id="{{ $kon->slug }}">
                    <a href="{{ route('kon_single', $kon) }}">{{ $kon->title }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    @if($koniugacja->id != null)
        <nav class="cases-list right-column">
            <ul>                
                @foreach ($koniugacja->koniugInfs as $inf)
                    <li data-part="{{$inf->object->data}}">
                        {{ $inf->time->title }}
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
        <h2>{{ $koniugacja->name }}</h2>        
        @foreach ($koniugacja->koniugInfs as $inform)
            <article id="{{ $inform->object->data }}">            
                <label>{{ $inform->name }}</label>
                <table>
                    <th>
                        <td>
                                    1 лицо
                        </td>
                        <td>
                                    2 лицо                        
                        </td>
                        <td>
                                    3 лицо                       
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
@endsection
