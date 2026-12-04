@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">{!! $page->title ?? $page->title !!}</a></li>
			</ul>
		</div>
	</div>
</div>

{!! $page->description ?? $page->body !!}

@endsection