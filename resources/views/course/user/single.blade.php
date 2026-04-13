@extends('layouts.base')
@section('title', 'Личный кабинет')
@section('content')
<section class="userinfo">
    <div class="userinfo-container"></div>
        <h2>Личный кабинет пользователя</h2>
        <nav>
            <ul>
                <li><span>Имя   </span> {{$curr->name}}</li>
                <li><span>Email   </span> {{ $curr->email }}</li>
                <li><span>Номер телефона   </span> {{ $curr->phone }}</li>
                <li><span>Статус   </span>  {{ $curr->role->title }}</li>
                <li><span>Создан   </span> {{ $curr->created_at }}</li>
            </ul>
        </nav>
        <div class="userinfo-btns">
            <a href="{{route('selfedit')}}" class="btn userinfo-change">Изменить данные</a>
            <button class="btn userinfo-del">Удалить свой аккаунт</button>
        </div>    
    <section class="userinfo-modal">
        <span>Удаление аккаунта</span>
        <p>Все данные вашего аккаунта будут удалены</p>
        <div class="userinfo-modal-btns">
            <button class="userinfo-modal-cancel">Отменить удаление</button>
            <form action="">
                <button type="submit" class="userinfo-modal-del">Удалить</button>
            </form>
        </div>
    </section>   
</section>
<script src="js/main.min.js"></script>
<script>
    var container = document.querySelector('.userinfo-container');
    var modal = document.querySelector('.userinfo-modal');
    document.querySelector('.userinfo').onclick = function(e){
       if(e.target === document.querySelector('.userinfo-del')){
          addClass(container, 'hidden');
          addClass(modal, 'opened');
       }else{
          removeClass(container, 'hidden');
          removeClass(modal, 'opened');
       }
    }
   
   function addClass(target, name){
        target.classList.add(name);        
   }
   function removeClass(target, name){
        if(target.classList.contains(name)){
            target.classList.remove(name);
        }        
   }
 </script> 
@endsection