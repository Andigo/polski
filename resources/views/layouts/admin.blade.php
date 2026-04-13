<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Изучаем польский язык">
        <title>
            @yield('title') - Панель администратора
        </title>
        <style> 
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */@import url(https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap);@import url(https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap);@import url(https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap);@import url(https://fonts.googleapis.com/css2?family=Palanquin:wght@100;200;300;400;500;600;700&display=swap);@import url(https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap);@import url(https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap);@import url(https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap);@import url(https://fonts.googleapis.com/css2?family=Palanquin:wght@100;200;300;400;500;600;700&display=swap);/*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}details,main{display:block}h1{font-size:2em}hr{-webkit-box-sizing:content-box;box-sizing:content-box;height:0;overflow:visible}code,kbd,pre,samp{font-family:monospace,monospace;font-size:1em}a{background-color:rgba(0,0,0,0)}abbr[title]{border-bottom:none;text-decoration:underline;-webkit-text-decoration:underline dotted;text-decoration:underline dotted}b,strong{font-weight:bolder}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}img{border-style:none}button,input,optgroup,select,textarea{font-family:inherit;font-size:100%;line-height:1.15;margin:0}button,input{overflow:visible}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button}[type=button]::-moz-focus-inner,[type=reset]::-moz-focus-inner,[type=submit]::-moz-focus-inner,button::-moz-focus-inner{border-style:none;padding:0}[type=button]:-moz-focusring,[type=reset]:-moz-focusring,[type=submit]:-moz-focusring,button:-moz-focusring{outline:ButtonText dotted 1px}fieldset{padding:.35em .75em .625em}legend{-webkit-box-sizing:border-box;box-sizing:border-box;color:inherit;display:table;max-width:100%;padding:0;white-space:normal}progress{vertical-align:baseline}textarea{overflow:auto}[type=checkbox],[type=radio]{-webkit-box-sizing:border-box;box-sizing:border-box;padding:0}[type=number]::-webkit-inner-spin-button,[type=number]::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}[type=search]::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}[hidden],template{display:none}*,::after,::before{-webkit-box-sizing:border-box;box-sizing:border-box}.flex{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:start;-ms-flex-align:start;align-items:flex-start;-webkit-box-pack:start;-ms-flex-pack:start;justify-content:flex-start}.--just-space{-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between}.--just-center{-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center}.--just-end{-webkit-box-pack:end;-ms-flex-pack:end;justify-content:flex-end}.--align-str{-webkit-box-align:stretch;-ms-flex-align:stretch;align-items:stretch}.--align-center{-webkit-box-align:center;-ms-flex-align:center;align-items:center}.--align-end{-webkit-box-align:end;-ms-flex-align:end;align-items:flex-end}.--dir-col{-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column}html{font-size:16px}body,html{min-height:100%;position:relative}body{margin:0;font-size:1rem}h1,h2,h3,h4,h5,h6,li,ol,p,ul{margin:0}.centered{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center}.class{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-align:center;-ms-flex-align:center;align-items:center}.class aside{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-align:center;-ms-flex-align:center;align-items:center;padding-top:10px;width:100%}.class aside label{width:auto;background-color:#00f;font-size:22px;padding:5px 25px;color:azure;border-radius:4px;font-family:Urbanist,sans-serif;font-optical-sizing:auto;font-style:normal}.class aside nav{width:100%;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center}.class aside nav ul{display:-webkit-box;display:-ms-flexbox;display:flex;padding:0;width:auto}.class aside nav ul li{list-style:none;width:35px;height:30px;background-color:#006400;color:#fff;margin:5px;text-align:center;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;border-radius:5px;font-family:"Libre Baskerville",serif;font-weight:400;font-style:normal;cursor:pointer;-webkit-transition:background-color .4s ease-in;transition:background-color .4s ease-in}.class aside nav ul li:hover{background-color:#fff!important;border:2px solid #006400}.class aside nav ul li a{width:100%;height:100%;text-decoration:none;font-size:22px;color:#fff;font-weight:700;color:color .4s ease-in;padding-top:4px}.class aside nav ul li a:hover{color:#006400}.info{display:-webkit-box;display:-ms-flexbox;display:flex;height:300px;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;font-family:Palanquin,sans-serif;font-weight:400;font-style:normal}.info-writing{background-color:#00bfff}.info-prononce{background-color:#ffc125;position:relative;overflow:hidden}.info-prononce audio{position:absolute;width:120%;height:20px;bottom:0}.info-description{width:30%;height:130px;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center;font-size:25px;font-weight:600;padding:0 10px;text-align:center;background-color:#fff8dc}.info-example{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center;height:130px;width:auto;background-color:#ff8c00;font-size:30px;color:#fff;padding:0 15px}.info-example b{color:#483d8b}.info .cube{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center;width:130px;height:130px;color:#fff;font-size:60px;border-radius:4px}@media screen and (max-width:599px){.info-description{width:auto}.info .cube{width:80%;height:450px}.info{-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column}}.header{width:100%;height:45px;background-color:#2f4f4f;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;-webkit-box-align:center;-ms-flex-align:center;align-items:center;padding-right:15px}.header .flags{width:30%;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;height:100%}.header .flags .flag{width:50px;height:80%;margin-left:15px}.header .flags-pol-bialy{width:100%;height:50%;background-color:#fff}.header .flags-pol-cerwony{height:50%;background-color:#ff3030}.header .flags-kz img{width:100%;height:100%}.header .login{padding:3px 5px;border:2px solid #fff;border-radius:3px;-webkit-transition:background-color .3s;transition:background-color .3s}.header .login:hover{background-color:#fff}.header .login:hover a{color:#2f4f4f;font-family:"DM Sans",sans-serif}.header .login a{color:#fff;text-decoration:none;-webkit-transition:color .3s;transition:color .3s}.menu{width:100%;height:45px;background:-webkit-gradient(linear,left top,left bottom,from(#ff3030),to(#ee2c2c));background:linear-gradient(#ff3030,#ee2c2c)}.menu nav ul li{list-style:none;margin:0 15px}.menu nav ul li a{text-decoration:none;color:#fff;font-size:22px;font-weight:400;font-family:"DM Sans",sans-serif;-webkit-transition:text-decoration-line .4s ease-in;transition:text-decoration-line .4s ease-in}.menu nav ul li a:hover{text-decoration-line:underline}.menu nav ul .active-menu{padding:0 10px;background-color:#fff}.menu nav ul .active-menu a{color:#ff3030}.mobile-menu{display:none;position:absolute;top:10%;right:5%;width:12vw;height:12vw;background-color:#fff;border:5px solid #2f4f4f;border-radius:50%}@media screen and (max-width:599px){.menu{display:none}.mobile-menu{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center}}.mobile-menu-item{width:6vw;height:5px;background-color:#2f4f4f;margin:2px 0}.menu-list{position:absolute;display:none;z-index:102;width:100%;height:auto;background-color:#faebd7;color:#8b0000}.main{background-color:ivory}

/*# sourceMappingURL=../sourcemaps/style.min.css.map */
            .form-check-input{
                position: absolute;
                z-index: -1;
                opacity: 0;
            }
            .form-check-input+label>span.btn-warning{
                display: none;
            }
            .form-check-input:checked+label>span.btn-warning{
                display: block;
            }
            .form-check-input:checked+label>span.btn-danger{
                display: none;
            }
            .hidden{
                display: none;
            }
            
        </style>       
        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        
    </head>         
    <header class="header">
        <section class="flags">
            <div class="flag flags-pol">
                <div class="flags-pol-bialy"></div>
                <div class="flags-pol-cerwony"></div>
            </div>
            <div class="flag flags-kz">
                <img src="{{ asset('storage/img/kz_flaga.jpg') }}">
            </div>
        </section>
        <section>
            <a href="{{URL::to("/")}}" type="button" class="btn btn-success">Главная сайта</a>
            <a href="" type="button" class="btn btn-success">Настройки</a>
            <a href="{{ route('users.index')  }}" type="button" class="btn btn-success">Пользователи</a>
        </section>
        @if(!auth()->user())
                <section class="login">
                    <a href="{{route('login')}}">{{ __('Войти') }}</a>
                </section>
            @else
            <div style="display:flex; align-items:center; color: #fff;">              
                <span style='margin-right:5px;'>{{ auth()->user()->name }}</span>
                <section class="login">
                    <a href="{{route('logout')}}"  onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                        {{ __('Выйти') }}    </a> 
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </section>            
            </div>
            @endif
    </header>
    </section>
        @yield('content')
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
</body>
</html>