<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="{{route('admin_home')}}">Главная</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-item nav-link" href="{{route('letters.index')}}">
          Алфавит
        </a>
        <a class="nav-item nav-link" href="{{route('sprawy.index')}}">
          Падежи
        </a>
        <a class="nav-item nav-link" href="{{route('koniug.index')}}">
          Спряжение
        </a>
         <a class="nav-item nav-link" href="{{route('ruswords.index')}}">
          Слова
        </a>
        <a class="nav-item nav-link" href="#">Задания</a>
        <a class="nav-item nav-link disabled" href="#">Disabled</a>
      </div>
    </div>
</nav>