@extends('layouts.app')

@section('content')
<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="javascript:void(0);" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">Blog</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="blog_main_sec dj-process-section">
	<div class="container">
		<div class="blog_trending_news_top">
			<h2>Blog</h2>
			<a href="javascript:void(0);" class="btn_dis_all">Discover All</a>
		</div>
		@if(count($blogs) > 0)
		<div class="blog_trending_news dj-process-grid">
			@foreach($blogs as $blog)
        		<?php $blog_image_url = asset('uploads/banners/'.$blog->media);  ?>
				<div class="dj-process-card">
					<div class="dj-card-image">
						<img src="<?php echo $blog_image_url; ?>" alt="{{ $blog->title }}">
					</div>
					<span class="step">{{ date('M j, Y', strtotime($blog->created_at)) }}</span>
					<h3><a href="{{ route('blog.detail', $blog->blog_slug) }}">{{ $blog->title }}</a></h3>
					<p><?php echo substr($blog->short_description, 0, 100); ?>...</p>
					<div class="highlight">
						<?php echo substr($blog->short_description, 0, 100); ?>...
					</div>
				</div>
				</div>
			@endforeach
		</div>
		@endif
	</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"></script>
<script src="http://brokensquare.com/Code/jquery-flipster/dist/jquery.flipster.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>

<script>
  jQuery(document).on('ready', function () {
    AOS.init({
		  duration: 1200,
		})
  });
</script>

<script>
	$(window).scroll(function(){
  var sticky = $('.main_header_top'),
    scroll = $(window).scrollTop();

  if (scroll >= 50) sticky.addClass('header_fixed');
  else sticky.removeClass('header_fixed');
});
</script>

<script>
const button = document.querySelector('.back_to_top_btn');

const displayButton = () => {
  window.addEventListener('scroll', () => {
    // console.log(window.scrollY);
  
    if (window.scrollY > 600) {
      button.style.display = "block";
    } else {
      button.style.display = "none";
    }
  });
};

const scrollToTop = () => {
  button.addEventListener("click", () => {
    window.scroll({
      top: 0,
      left: 0,
      behavior: 'smooth'
    }); 
    console.log(event);
  });
};

displayButton();
scrollToTop();
</script>

<script>
$(document).ready(function () {
  $('.show-nested-sub-menu .megamenu-title').on('click', function () {
    $(this).toggleClass('active');
    $(this).next('.menu_sub_left').slideToggle(300);
  });
});
</script>

<script>
$('.menu_mobile_icon').on('click', function () {
    $('.main_menu').addClass('active');
});

$('.menu_mobile_icon_close').on('click', function () {
    $('.main_menu').removeClass('active');
});

$('.find-store-icon').on('click', function () {
    $('.search_top_main').addClass('active');
});

$('.searchbar_input_after').on('click', function () {
    $('.search_top_main').removeClass('active');
});
</script>

@endsection
