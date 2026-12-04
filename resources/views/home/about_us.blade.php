@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="javascript:void(0);" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">About Us</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="about_main_sec">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<div class="about_left_img">
					<img src="{{ asset('uploads/image/about-left.jpg') }}" alt="img">
				</div>
			</div>
			<div class="col-md-6">
				<div class="about_right_txt">
					<h2>We're reshaping business for a experience</h2>
					<p>With over 25 years of experience, we have crafted thousands have Strategic discovery process that enables understand.</p>
					<ul class="about_list">
            <li>
               <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
                  <path d="M12.1473 23.354C12.144 23.354 12.1402 23.354 12.1369 23.354C12.0013 23.3512 11.8733 23.2932 11.7814 23.1937L2.40471 12.9978C2.24392 12.8228 2.22916 12.5592 2.36971 12.3672C2.51025 12.1758 2.76619 12.1102 2.98166 12.2108L11.5638 16.2293C11.636 16.2632 11.7213 16.2468 11.7765 16.1893L24.8676 2.50708C25.0448 2.32169 25.3346 2.30145 25.5359 2.46114C25.7371 2.62083 25.7836 2.90739 25.6431 3.12231L12.6209 23.0712C12.6023 23.1002 12.5804 23.1265 12.5563 23.1511L12.4989 23.2085C12.4054 23.3015 12.2785 23.354 12.1473 23.354Z" fill="#011832"></path>
               </svg>
               35+ Professional Team Members
            </li>
            <li>
               <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
                  <path d="M12.1473 23.354C12.144 23.354 12.1402 23.354 12.1369 23.354C12.0013 23.3512 11.8733 23.2932 11.7814 23.1937L2.40471 12.9978C2.24392 12.8228 2.22916 12.5592 2.36971 12.3672C2.51025 12.1758 2.76619 12.1102 2.98166 12.2108L11.5638 16.2293C11.636 16.2632 11.7213 16.2468 11.7765 16.1893L24.8676 2.50708C25.0448 2.32169 25.3346 2.30145 25.5359 2.46114C25.7371 2.62083 25.7836 2.90739 25.6431 3.12231L12.6209 23.0712C12.6023 23.1002 12.5804 23.1265 12.5563 23.1511L12.4989 23.2085C12.4054 23.3015 12.2785 23.354 12.1473 23.354Z" fill="#011832"></path>
               </svg>
               Any Business Problem Solving
            </li>
            <li>
               <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
                  <path d="M12.1473 23.354C12.144 23.354 12.1402 23.354 12.1369 23.354C12.0013 23.3512 11.8733 23.2932 11.7814 23.1937L2.40471 12.9978C2.24392 12.8228 2.22916 12.5592 2.36971 12.3672C2.51025 12.1758 2.76619 12.1102 2.98166 12.2108L11.5638 16.2293C11.636 16.2632 11.7213 16.2468 11.7765 16.1893L24.8676 2.50708C25.0448 2.32169 25.3346 2.30145 25.5359 2.46114C25.7371 2.62083 25.7836 2.90739 25.6431 3.12231L12.6209 23.0712C12.6023 23.1002 12.5804 23.1265 12.5563 23.1511L12.4989 23.2085C12.4054 23.3015 12.2785 23.354 12.1473 23.354Z" fill="#011832"></path>
               </svg>
               Implement Business Pro
            </li>
         	</ul>
         	<div class="about_right_bottom">
         		<a href="javascript:void(0);" class="btn_about_us">
               <span>More about us <i class="fa fa-long-arrow-right"></i></span>
               <span>More about us <i class="fa fa-long-arrow-right"></i></span>
            </a>
         	</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="about_count_sec">
	<div class="container">
		<div class="about_count_card">
      
      <div class="about_count_card_box">
         <h2><span class="counter">47</span>+</h2>
         <h4>Years of Experience</h4>
         <p>Founded on the principles of integrity, professionalism, &amp; excellence we build lasting relationships with.</p>
      </div>

      
      <div class="ab_line"></div>

      
      <div class="about_count_card_box">
         <h2><span class="counter">858</span>+</h2>
         <h4>Successful Projects</h4>
         <p>Founded on the principles of integrity, professionalism, &amp; excellence we build lasting relationships with.</p>
      </div>

      
      <div class="ab_line"></div>

      <div class="about_count_card_box">
         <h2><span class="counter">240</span>+</h2>
         <h4>Satisfied Customers</h4>
         <p>Founded on the principles of integrity, professionalism, &amp; excellence we build lasting relationships with.</p>
      </div>
   	</div>
	</div>
</div>

<div class="team_main_sec">
	<div class="container">
		<div class="row">
      <div class="col-md-6">
         <div class="team_head">
            <h2>Our team behind the studio</h2>
         </div>
      </div>

      <div class="col-md-6">
         <div class="team_right">
            <a href="javascript:void(0);" class="btn_about_us">
               <span>More Team <i class="fa fa-long-arrow-right"></i></span>
               <span>More Team <i class="fa fa-long-arrow-right"></i></span>
            </a>
         </div>
      </div>
   	</div>
   	<div class="row">
   		<div class="col-md-4">
   			<div class="team_sec_card">
   				<div class="team_img">
           	<img src="{{ asset('uploads/image/team1.png') }}" alt="img">
            <div class="team_social">
              <a href="javascript:void(0);"><i class="fa fa-facebook"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-twitter"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-linkedin"></i></a>
           	</div>
        	</div>
        	<div class="team_content">
            <h4>Reece bronson</h4>
            <p>Marketing</p>
          </div>
   			</div>
   		</div>
   		<div class="col-md-4">
   			<div class="team_sec_card">
   				<div class="team_img">
           	<img src="{{ asset('uploads/image/team2.png') }}" alt="img">
            <div class="team_social">
              <a href="javascript:void(0);"><i class="fa fa-facebook"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-twitter"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-linkedin"></i></a>
           	</div>
        	</div>
        	<div class="team_content">
            <h4>Daniyel karlos</h4>
            <p>Business eng.</p>
          </div>
   			</div>
   		</div>
   		<div class="col-md-4">
   			<div class="team_sec_card">
   				<div class="team_img">
           	<img src="{{ asset('uploads/image/team3.png') }}" alt="img">
            <div class="team_social">
              <a href="javascript:void(0);"><i class="fa fa-facebook"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-twitter"></i></a>
              <a href="javascript:void(0);"><i class="fa fa-linkedin"></i></a>
           	</div>
        	</div>
        	<div class="team_content">
            <h4>Brooklyn simmons</h4>
            <p>Finance advisor</p>
          </div>
   			</div>
   		</div>
   	</div>
	</div>
</div>

<!-- <div class="subscribe_main">
	<div class="container">
		<div class="subscribe_main_inner">
			<h5>Subscribe to our emails</h5>
			<form class="subscribe_main_form">
				<input type="text" name="email" placeholder="Email" class="form-control">
				<button type="submit" class="btn_subscribe">Subscribe</button>
			</form>
		</div>
	</div>
</div> -->

<!-- Modal PopUp -->
<div class="start_pop modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="modal_main_popup">
        	<div class="modal_main_popup_inner">
        		<div class="modal_main_popup_left">
        			<div class="modal_main_head">
        				<img src="{{ asset('uploads/image/logo.jpg') }}" alt="img">
        			</div>
        			<h2>Buy 2, Get 10% OFF</h2>
        			<div class="offer_card_inner">
        				<ul>
        					<li>
        						<div class="offer_card_img">
        							<img src="{{ asset('uploads/image/carousel_icon.svg') }}" alt="img">
        						</div>
        						<p class="offer_card_txt">Free Lifetime Warranty</p>
        						<p class="offer_card_des">Only Brand to Give Free Lifetime Warranty In India</p>
        					</li>
        					<li>
        						<div class="offer_card_img">
        							<img src="{{ asset('uploads/image/carousel_icon.svg') }}" alt="img">
        						</div>
        						<p class="offer_card_txt">15 Day Money Back</p>
        						<p class="offer_card_des">Enjoy peace of mind with our 15-Day Money-Back Guarantee</p>
        					</li>
        					<li>
        						<div class="offer_card_img">
        							<img src="{{ asset('uploads/image/carousel_icon.svg') }}" alt="img">
        						</div>
        						<p class="offer_card_txt">Free Shipping</p>
        						<p class="offer_card_des">Enjoy Free Shipping Pan India!</p>
        					</li>
        				</ul>
        			</div>
        		</div>
        		<div class="modal_main_popup_right">
        			<div class="pop_right_sec">
        				<h3>Unlock <br>Superior Discounts</h3>
        				<form class="pop_form_right">
        					<label class="enter_mobi">Enter Mobile Number</label>
        					<input type="email" name="email" placeholder="Enter Mobile Number" class="form-control">
        					<div class="pop_checkbox">
        						<input type="checkbox" id="checkbox_pop" class="checkbox_pop">
        						<label for="checkbox_pop" class="checkbox_pop_label">Notify me for any updates &amp; offers</label>
        					</div>
        					<button class="pop_btn_submit" type="submit">Submit</button>
        				</form>
        			</div>
        			<div class="footer_right_pop">I accept that I have read &amp; understood Divinity India <a href="javascript:void(0);">Privacy Policy</a> . <a href="javascript:void(0);">and T&amp;Cs.</a></div>
        		</div>
        	</div>
        </div>
      </div>
    </div>
  </div>
</div>

<button class="back_to_top_btn"><img src="{{ asset('uploads/image/pro_left.png') }}" alt="img"></button>

<div class="fixed_whatsapp">
	<div class="fixed_whatsapp_icon">
		<img src="{{ asset('uploads/image/whatsapp_rig.png') }}" alt="img">
	</div>
</div>

<div class="what_pop_text"><div class="what_pop_text_inner">Hello There 👋, chat with us!</div></div>

<!-- <div class="search_top_main">
	<div class="container">
		<div class="search_top_main_inner">
			<form class="searchbar_form">
				<button class="searchbar_trigger_icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
						<circle cx="9.16533" cy="8.99065" r="6.69878" stroke="#022E71" stroke-width="1.5" stroke-linecap="square"></circle>
						<path d="M13.7393 13.9236L17.5338 17.7084" stroke="#022E71" stroke-width="1.5" stroke-linecap="square"></path>
					</svg>
						</button>
				<input class="searchbar_input" name="searchfor" placeholder="Search For..">
				<!-- <span class="searchbar_input_before">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
					<path d="M11.2817 5.69507H13.0754" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path>
					<path d="M10.3817 8.7041H13.0774" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path>
					<path d="M9.99841 17.9167V15.6072" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path>
					<path fill-rule="evenodd" clip-rule="evenodd" d="M9.99851 12.582C8.29788 12.582 6.91895 11.1974 6.91895 9.48888V5.17724C6.91895 3.46871 8.29788 2.08337 9.99851 2.08337C11.6999 2.08337 13.0781 3.46871 13.0781 5.17724V9.48888C13.0781 11.1974 11.6999 12.582 9.99851 12.582Z" stroke="#5F6368" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"></path>
					<path d="M16.0647 9.51343C16.0647 12.8786 13.3497 15.607 9.99929 15.607C6.64966 15.607 3.93469 12.8786 3.93469 9.51343" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path>
				</svg>
				</span>
				<span class="pipe_separator">
				<svg xmlns="http://www.w3.org/2000/svg" width="2" height="30" viewBox="0 0 2 30" fill="none">
					<path d="M1 0V30" stroke="#3e4095"></path>
				</svg>
				</span> -->
				<span class="searchbar_input_after">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
					<path d="M0.999999 1L8 8L1 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
					<path d="M15 1L8 8L15 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
				</svg>
				</span>
			</form>

      <!--<div class="search_box_inner">
      	<div class="search_box_inner_box">
      		<div class="search_box_inner_left">
      			<ul class="search_box_inner_list">
        			<li>
            		<a href="javascript:void(0);">Trending Now <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
					<li>
							<a href="javascript:void(0);">Necklaces <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
					<li>
							<a href="javascript:void(0);">Earrings <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
					<li>
							<a href="javascript:void(0);">Bangles <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
					<li>
							<a href="javascript:void(0);">Rings <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
					<li>
							<a href="javascript:void(0);">Mangalsutra <img class="hover_arro_sear" src="image/search_arrow_right.png" alt="img"></a>
					</li>
				</ul>
      			</div>
				<div class="search_box_inner_right">
					<div class="search_box_right_item">
						<div class="search_box_right_item_inner">
							<a href="javascript:void(0);">
								<div class="search_box_img">
									<img src="{{ asset('uploads/image/search1.jpg') }}" alt="img">
								</div>
								<span class="search_box_title">Wedding</span>
							</a>
						</div>
						<div class="search_box_right_item_inner">
							<a href="javascript:void(0);">
								<div class="search_box_img">
									<img src="{{ asset('uploads/image/search2.jpg') }}" alt="img">
								</div>
								<span class="search_box_title">Lush Gold</span>
							</a>
						</div>
						<div class="search_box_right_item_inner">
							<a href="javascript:void(0);">
								<div class="search_box_img">
									<img src="{{ asset('uploads/image/search3.jpg') }}" alt="img">
								</div>
								<span class="search_box_title">Elevated Essential</span>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		</div>
	</div>
</div> -->

</body>
</html>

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
    console.log(window.scrollY);
  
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