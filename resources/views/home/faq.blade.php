@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">Faq</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="faq_main_sec">
	<div class="container">
        <div class="faq_head">
            <h1>FAQ</h1>
        </div>
		<div class="faq_main_sec_inner">
			<div class="accordion accordion-flush" id="accordionFlushExample">
			    
                @foreach($faqs as $index => $faq)
                    @php
                        $itemId = 'flush-'.$index;
                    @endphp
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $itemId }}">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#flush-{{ $itemId }}"
                                    aria-expanded="false"
                                    aria-controls="flush-{{ $itemId }}">
                                {{ $faq->question }}
                                <i class="fa fa-angle-down"></i>
                            </button>
                        </h2>

                        <div id="flush-{{ $itemId }}"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading-{{ $itemId }}"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="faq_txt">{!! $faq->answer !!}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
			</div>
		</div>
	</div>
</div>

@endsection