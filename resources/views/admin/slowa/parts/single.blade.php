@extends('layouts.admin')
@section('title', '{{ $speechpart->rus }}')
@section('content')
	<x-admin.menu/>
	<div class='w-50 mx-auto'>
	<label>Название русское</label>
	<div class="alert alert-secondary" role="alert">
	 	{{ $speechpart->rus }}
	</div>	
	<label>Название польское</label>
	<div class="alert alert-secondary" role="alert">
		{{ $speechpart->pol }}
	</div>
	
	<label>Вопрос по русски</label>
		<div class="alert alert-secondary" role="alert">
	 		{{ $speechpart->rus_question }}
		</div>
	
	<label>Вопрос по польски</label>
		<div class="alert alert-secondary" role="alert">
	 		{{ $speechpart->pol_question }}
		</div>
	
	<label>Slug</label>
		<div class="alert alert-secondary" role="alert">
	 		{{ $speechpart->slug }}
		</div>
	@if($speechpart->note != null)
		<label>Дополнительная информация</label>
			<div class="alert alert-secondary" role="alert">
	 			{{ $speechpart-note }}
			</div>
	@endif
	<div class="alert" role="alert" 
		style="background: {{ $speechpart->color}}; color: #fff;">
 		Цвет
	</div>
	<a class="btn btn-warning" href="{{ route('speechparts.edit', $speechpart) }}">
         Редактировать
    </a>
	</div>
@endsection
