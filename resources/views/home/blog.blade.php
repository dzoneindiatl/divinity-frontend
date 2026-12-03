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

<div class="blog_main_sec">
	<div class="container">
		<div class="blog_top">
			<div class="row">
				<div class="col-md-12">
					<div class="blog_top_img">
							<?php $blog_image_url = asset('uploads/banners/'.$details->media);  ?>
							<img src="{{ @$blog_image_url }}" alt="{{ @$details->title }}">
					</div>
				</div>
				<div class="col-md-12">
					<div class="blog_top_txt">
						<div class="blog_top_txt_list">
							<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
				    </div>
				    <div class="blog_item_title">
							<h2>{{ @$details->title }}</h2>
						</div>
						<div class="blog_excerpt_box">
							<p><?php echo  @$details->long_description; ?></p>
						</div>
						<div class="blog_bottom_meta_list">
							<div class="blog_meta_date_box">{{ date('M j, Y', strtotime($details->created_at)) }}</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		@if(count($blogs) > 0)
		<div class="blog_trending_news">
			<div class="blog_trending_news_top">
				<h2>Trending News</h2>
				<a href="javascript:void(0);" class="btn_dis_all">Discover All</a>
			</div>
			<div class="row">
				@foreach($blogs as $blog)
        		<?php $blog_image_url = asset('uploads/banners/'.$blog->media);  ?>
				<div class="col-md-4">
					<div class="blog_trending_box">
						<div class="blog_trending_box_img">
							<img src="<?php echo $blog_image_url; ?>" alt="{{ $blog->title }}">
						</div>
						<div class="blog_trending_box_txt">
							<div class="blog_bottom_meta_list">
								<div class="blog_meta_date_box">{{ date('M j, Y', strtotime($blog->created_at)) }}</div>
							</div>
	   					</div>
	   					<div class="blog_item_title">
								<h2<a href="{{ route('blog.detail', $blog->blog_slug) }}">{{ $blog->title }}</a></h2>
							</div>
							<div class="blog_excerpt_box">
								<p><?php echo substr($blog->short_description, 0, 100); ?>...</p>
							</div>
	   					<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
						</div>
					</div>
				</div>
				@endforeach
			</div>
		</div>
		@endif
		<!-- <div class="blog_trending_news">
			<div class="blog_trending_news_top">
				<h2>Weekly Best</h2>
				<a href="#" class="btn_dis_all">Show All</a>
			</div>
			<div class="row">
				<div class="col-md-4">
					<div class="blog_weekly_box">
						<div class="blog_weekly_box_img">
							<img src="{{ asset('uploads/image/blog4.jpg') }}" alt="img">
						</div>
						<div class="blog_weekly_box_txt">
							<div class="blog_item_title">
								<h2>5 trending jewellery designs by ORRA for this festive season</h2>
							</div>
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="blog_weekly_box">
						<div class="blog_weekly_box_img">
							<img src="{{ asset('uploads/image/blog5.jpg') }}" alt="img">
						</div>
						<div class="blog_weekly_box_txt">
							<div class="blog_item_title">
								<h2>Your Sparkling Diwali Style Guide: ORRA Diamonds Edition</h2>
							</div>
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="blog_weekly_box">
						<div class="blog_weekly_box_img">
							<img src="{{ asset('uploads/image/blog6.jpg') }}" alt="img">
						</div>
						<div class="blog_weekly_box_txt">
							<div class="blog_item_title">
								<h2>Dhanteras 2024: Embrace Prosperity with ORRA’s Diamond Jewels</h2>
							</div>
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="blog_trending_news">
			<div class="blog_trending_news_top">
				<h2>Explore Trending Topics</h2>
			</div>
			<div class="row">
				<div class="col-md-3">
					<div class="blog_explore_box">
						<div class="blog_explore_box_img">
							<img src="{{ asset('uploads/image/blog4.jpg') }}" alt="img">
						</div>
						<div class="blog_explore_box_txt">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   					<div class="blog_item_title">
								<h2>5 trending jewellery designs by ORRA for this festive season </h2>
							</div>
							<div class="post-excerpt-box">
								<p>As we welcome the</p>
							</div>
							<a href="#" class="btn_dis_all">View Topic</a>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="blog_explore_box">
						<div class="blog_explore_box_img">
							<img src="{{ asset('uploads/image/blog7.jpg') }}" alt="img">
						</div>
						<div class="blog_explore_box_txt">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   					<div class="blog_item_title">
								<h2>#4 jewellery trends to follow this wedding season with ORRA ensembles</h2>
							</div>
							<div class="post-excerpt-box">
								<p>We are all set</p>
							</div>
							<a href="#" class="btn_dis_all">View Topic</a>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="blog_explore_box">
						<div class="blog_explore_box_img">
							<img src="{{ asset('uploads/image/blog2.jpg') }}" alt="img">
						</div>
						<div class="blog_explore_box_txt">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   					<div class="blog_item_title">
								<h2>8 ORRA Assurances to help you find your perfect wedding jewellery</h2>
							</div>
							<div class="post-excerpt-box">
								<p>One of the most</p>
							</div>
							<a href="#" class="btn_dis_all">View Topic</a>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="blog_explore_box">
						<div class="blog_explore_box_img">
							<img src="{{ asset('uploads/image/blog3.jpg') }}" alt="img">
						</div>
						<div class="blog_explore_box_txt">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Special Days</a>
	   						</div>
	   					</div>
	   					<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   					<div class="blog_item_title">
								<h2>Find your kind of Diamond-to-Outshine at 25% off* at the ORRA Diamond Festival</h2>
							</div>
							<div class="post-excerpt-box">
								<p>With diamonds, we have</p>
							</div>
							<a href="#" class="btn_dis_all">View Topic</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="blog_hr"></div>
		<div class="blog_latest_news">
			<div class="row">
				<div class="col-md-9">
					<div class="blog_trending_news_top">
						<h2>Latest Posts</h2>
					</div>
					<div class="blog_latest_list">
						<div class="blog_latest_box_img">
							<img src="{{ asset('uploads/image/blog7.jpg') }}" alt="img">
						</div>
						<div class="blog_latest_list_right">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Engagement</a>
	   						</div>
								<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
					    </div>
					    <div class="blog_item_title">
								<h2>Find your one-of-a-kind engagement ring for ‘the one’ at ORRA Fine Jewellery</h2>
							</div>
							<div class="blog_excerpt_box">
								<p>Are you excited to finally pop the question and make it the most memorable day of each other’s lives? Well, the flowers, the cake &amp; the venue will work their</p>
							</div>
							<div class="blog_bottom_meta_list">
								<div class="blog_meta_date_box">Mar 1, 2024</div>
							</div>
						</div>
					</div>
					<div class="blog_latest_list">
						<div class="blog_latest_box_img">
							<img src="{{ asset('uploads/image/blog2.jpg') }}" alt="img">
						</div>
						<div class="blog_latest_list_right">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Engagement</a>
	   						</div>
								<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
					    </div>
					    <div class="blog_item_title">
								<h2>8 ORRA Assurances to help you find your perfect wedding jewellery</h2>
							</div>
							<div class="blog_excerpt_box">
								<p>One of the most significant aspects of a wedding is choosing the perfect jewellery. In this journey of a lifetime,</p>
							</div>
							<div class="blog_bottom_meta_list">
								<div class="blog_meta_date_box">Mar 1, 2024</div>
							</div>
						</div>
					</div>
					<div class="blog_latest_list">
						<div class="blog_latest_box_img">
							<img src="{{ asset('uploads/image/blog1.jpg') }}" alt="img">
						</div>
						<div class="blog_latest_list_right">
							<div class="blog_top_txt_list">
								<div class="blog_top_txt_box">
									<a class="blog_cat_name" href="#">Diamond</a>
	  							<a class="blog_cat_name" href="#">Engagement</a>
	   						</div>
								<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
					    </div>
					    <div class="blog_item_title">
								<h2>Find your one-of-a-kind engagement ring for ‘the one’ at ORRA Fine Jewellery</h2>
							</div>
							<div class="blog_excerpt_box">
								<p>Are you excited to finally pop the question and make it the most memorable day of each other’s lives? Well,</p>
							</div>
							<div class="blog_bottom_meta_list">
								<div class="blog_meta_date_box">Mar 1, 2024</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="blog_latest_right">
						<div class="blog_trending_news_top">
							<h2>Categories</h2>
						</div>
						<div class="blog_top_txt_box">
							<a class="blog_cat_name" href="#">Diamond</a>
	  					<a class="blog_cat_name" href="#">Engagement</a>
	  					<a class="blog_cat_name" href="#">Special Days</a>
	  					<a class="blog_cat_name" href="#">Wedding</a>
	   				</div>
	   				<h3 class="top_post_txt">Top Posts</h3>
	   				<div class="top_post_list">
	   					<div class="blog_latest_box_img">
								<img src="{{ asset('uploads/image/blog4.jpg') }}" alt="img">
							</div>
	   					<div class="blog_item_title">
								<h2>5 trending jewellery designs by ORRA for this festive season </h2>
							</div>
							<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   				</div>
	   				<div class="top_post_list">
	   					<div class="blog_latest_box_img">
								<img src="{{ asset('uploads/image/blog8.jpg') }}" alt="img">
							</div>
	   					<div class="blog_item_title">
								<h2>Your Sparkling Diwali Style Guide: ORRA Diamonds Edition</h2>
							</div>
							<div class="blog_weekly_date">
	   						<div class="blog_bottom_meta_list">
									<div class="blog_meta_date_box">Dec 8, 2023</div>
								</div>
	   						<div class="read_time_box"><i class="fa fa-clock-o"></i> 4 Min Read</div>
	   					</div>
	   				</div>
					</div>
				</div>
			</div>
		</div> -->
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
        <span class="searchbar_input_before">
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
        </span> 
        <span class="searchbar_input_after">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M0.999999 1L8 8L1 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
            <path d="M15 1L8 8L15 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
          </svg>
        </span>
      </form>
      <div class="search_box_inner">
      	<div class="search_box_inner_box">
      		<div class="search_box_inner_left">
      			<ul class="search_box_inner_list">
        			<li>
            		<a href="javascript:void(0);">Trending Now <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
              </li>
              <li>
            		<a href="javascript:void(0);">Necklaces <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
              </li>
              <li>
            		<a href="javascript:void(0);">Earrings <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
              </li>
              <li>
            		<a href="javascript:void(0);">Bangles <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
              </li>
              <li>
            		<a href="javascript:void(0);">Rings <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
              </li>
              <li>
            		<a href="javascript:void(0);">Mangalsutra <img class="hover_arro_sear" src="{{ asset('uploads/image/search_arrow_right.png') }}" alt="img"></a>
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
