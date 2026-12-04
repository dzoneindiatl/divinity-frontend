@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="javascript:void(0);" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">All Category Products</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="collection_main">
	<div class="container">
		<div class="product-counts">
      		<h1>All</h1>
      		<span class="total_design_number">
        		<span class="items_quantity">{{ $totalResults }}</span>
        		<span class="custom_designs">Designs</span>
      		</span>
    	</div>
    	<div class="main_filter_inner">
    		<div class="btn_filter_animation">
		        <button type="button" class="sort-btn" id="sort_filter">
		            <img src="image/sort.svg" alt="img">
		            Sort
		        </button>
		        <button type="button" class="filter-btn" id="filters_filter">
		            <img src="image/filter-icon.svg" alt="img">
		            Filters
		        </button>
		    </div>
			<div class="smart-filter-sort">
	      		<ul class="smart-filter" id="filterlist">
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Studs</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Hoops</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Jhumka</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">18 KT</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">25K</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Diamond</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Drops</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">10K</a>
			        </li>
			        <li class="filter-list">
			            <a class="filter-link" href="javascript:void(0);">Available in stores</a>
			        </li>
			    </ul>
	    	</div>
	    </div>
    	<div class="inner_collection_sec">

    		<div class="row" id="product_list">
                @if($results->isNotEmpty())
                    @include('home.load_more_data', ['results' => $results])
                @else
                    <div class="noresults-row text-center">
                        <h6>No Products found.</h6>
                    </div>
                @endif
            </div>
    	</div>
	</div>
</div>

<div class="sort_filter_main" id="sort_filter_main">
	<div class="sort_filter_main_bg"></div>
	<div class="sort_filter_main_inner">
		<div class="close_btn_sort" id="close_btn_sort">
			<img src="image/sort-close-icon.jpg" alt="img">
		</div>
		<h5 class="title_txt">Sorting</h5>
		<div class="sort_inner">
			<ul>
				<li class="active">Best-Matches <span class="tick-iocn"></span></li>
				<li>New Arrivals</li>
				<li>Best Sellers</li>
				<li>Popularity</li>
				<li>Price (Low To High)</li>
				<li>Price (High to Low)</li>
				<li>Discount</li>
			</ul>
		</div>
	</div>
</div>

<div class="filters_filter_main" id="filters_filter_main">
	<div class="filters_filter_main_bg"></div>
	<div class="filters_filter_main_inner">
		<div class="close_btn_filter" id="close_btn_filter">
			<img src="image/sort-close-icon.jpg" alt="img">
		</div>
		<h5 class="title_txt">Filter By</h5>
		<div class="filter_left_inner">
			<div class="accordion accordion-flush" id="accordionFlushExample">
			  <div class="accordion-item">
			    <h2 class="accordion-header">
			      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
			        Price
			      </button>
			    </h2>
			    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
			      <div class="accordion-body">
			      	<div class="occasion_list">
			      		<ul>
			      			<li class="active">
			      				<a href="javascript:void(0);">< ₹25,000</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">₹25,000 - ₹50,000</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">₹50,000 - ₹1,00,000</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">₹1,00,000+</a>
			      			</li>
			      		</ul>
			      		<div class="multiple-pricing-filter-text">For multiple filter selection, use the range input below</div>
			      		<div class="price-filter-container">
				            <div class="price-min-container">
				                <label class="sr-only" for="price-min">Min Price</label>
		                       <input type="text" class="price-input price-input-min" placeholder="₹ Min Val">
				            </div>
				            <span class="text-label">To</span>
				            <div class="price-max-container">
				                <label class="sr-only" for="price-max">Max Price</label>
				                <input type="text" class="price-input price-input-max" placeholder="₹ Max Val">
				            </div>
				        </div>
			      	</div>
			      </div>
			    </div>
			  </div>
			  <div class="accordion-item">
			    <h2 class="accordion-header">
			      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
			        Jewellery Type
			      </button>
			    </h2>
			    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
			      <div class="accordion-body">
			      	<div class="occasion_list">
			      		<ul>
			      			<li>
			      				<a href="javascript:void(0);">Gold Jewellery</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">Silver Jewellery</a>
			      			</li>
			      		</ul>
			      	</div>
			      </div>
			    </div>
			  </div>
			  <div class="accordion-item">
			    <h2 class="accordion-header">
			      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
			        Occasion
			      </button>
			    </h2>
			    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
			      <div class="accordion-body">
			      	<div class="occasion_list">
			      		<ul>
			      			<li>
			      				<a href="javascript:void(0);">Bridal Wear</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">Casual Wear</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">Modern Wear</a>
			      			</li>
			      			<li>
			      				<a href="javascript:void(0);">Office Wear</a>
			      			</li>
			      		</ul>
			      	</div>
			      </div>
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

<div class="subscribe_new_sec">
	<div class="subscribe_background_overlay"></div>
	<div class="container">
		<div class="subscribe_new_sec_inner">
			<div class="subscribe_new_txt">
				<h2>Stay Informed, Always</h2>
				<div class="subscribe_new_des">Dolor sagittis rutrum ipsum, enim arcu consequat.<br> Aliquam odio ornare porta,</div>
			</div>
			<div class="subscribe_new_form">
				<form method="post">
					<input type="email" name="email" required="required" placeholder="Email Address" value="">
					<button type="submit" class="btn_submit_send">Send Message</button>
				</form>
			</div>
			<div class="social_icon_right">
				<h4>Connect Globally</h4>
				<ul>
					<li>
						<a href="javascript:void(0);">
							<svg aria-hidden="true" class="e-font-icon-svg e-fab-facebook-f" viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg"><path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"></path></svg>						
						</a>
					</li>
					<li>
						<a href="javascript:void(0);">
							<svg aria-hidden="true" class="e-font-icon-svg e-fab-x-twitter" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path></svg>						
						</a>
					</li>
					<li>
						<a href="javascript:void(0);">
							<svg aria-hidden="true" class="e-font-icon-svg e-fab-instagram" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg>						
						</a>
					</li>
					<li>
						<a href="javascript:void(0);">
							<svg aria-hidden="true" class="e-font-icon-svg e-fab-youtube" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path></svg>						
						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>

<div class="footer_main">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<div class="footer_inner_box">
					<h5>Customer Service</h5>
					<ul>
						<li>
							<a href="javascript:void(0);">Order Status</a>
						</li>
						<li>
							<a href="javascript:void(0);">Shipping</a>
						</li>
						<li>
							<a href="javascript:void(0);">Returns & Exchange</a>
						</li>
						<li>
							<a href="contact-us.html">Contact Us</a>
						</li>
						<li>
							<a href="about-us.html">About Us</a>
						</li>
						<li>
							<a href="blog.html">Blog</a>
						</li>
						<li>
							<a href="faq.html">FAQ</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-3">
				<div class="footer_inner_box">
					<h5>Membership</h5>
					<ul>
						<li>
							<a href="javascript:void(0);">Register</a>
						</li>
						<li>
							<a href="javascript:void(0);">Login</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-3">
				<div class="footer_inner_box">
					<h5>Quick Link</h5>
					<ul>
						<li>
							<a href="javascript:void(0);">Gold</a>
						</li>
						<li>
							<a href="javascript:void(0);">Diamond</a>
						</li>
						<li>
							<a href="javascript:void(0);">Earrings</a>
						</li>
						<li>
							<a href="javascript:void(0);">Rings</a>
						</li>
						<li>
							<a href="javascript:void(0);">Wedding</a>
						</li>
						<li>
							<a href="javascript:void(0);">Gifting</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-3">
				<div class="footer_inner_box">
					<h5>Legal</h5>
					<ul>
						<li>
							<a href="javascript:void(0);">Terms & Conditions</a>
						</li>
						<li>
							<a href="javascript:void(0);">Privacy Policy</a>
						</li>
						<li>
							<a href="javascript:void(0);">Shipping Charge</a>
						</li>
						<li>
							<a href="javascript:void(0);">Terms of Service</a>
						</li>
						<li>
							<a href="javascript:void(0);">Refund Policy</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<hr class="brd-divi">
		<div class="footer_country">
        <div class="footer_country_inner">
          <a class="footer_link" href="javascript:void(0);">
            <span class="footer_link_icon"></span>
            <span class="footer_link_item">India</span>
          </a>
        </div>
        <ul class="country_list">
          <li>
            <a href="javascript:void(0);" class="footer_link">
              <span class="footer_link_item">English</span>
            </a>
          </li>
        </ul>
    </div>
    <div class="row">
    	<div class="col-md-5">
    		<div class="copyright_txt">
    			<p>© 2024&nbsp; divinityjewelsindia Design and Developed by <a href="https://dzoneindia.co.in/">Dzone India</a></p>
    		</div>
    	</div>
    	<div class="col-md-3">
    		<div class="footer_logo">
    			<a href="index.html" title="Divinity Jewels India">
						<img class="main_logo" src="image/logo-new4.png" alt="logo">
					</a>
    		</div>
    	</div>
    	<div class="col-md-4">
    		<div class="footer_social">
    			<ul class="footer_social_links">
      			<li>
      				<a target="_blank" href="#">
      					<svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"></path></svg>
      				</a>
      			</li>
      			<li class="icon_twitter">
      				<a target="_blank" href="#">
      					<svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 16 16"><g id="Twitter_New" data-name="Twitter New" transform="translate(-9.652 -9.456)"><path id="Path_9098" data-name="Path 9098" d="M270.282,259.467l5.957-6.775h-1.412l-5.176,5.882-4.131-5.882h-4.763l6.245,8.9-6.245,7.1h1.412l5.463-6.212L272,268.692h4.763l-6.479-9.225Zm-7.6-5.735h2.172l9.981,13.971h-2.174Z" transform="translate(-251.106 -243.236)" fill="#000"></path></g></svg>
      				</a>
      			</li>
      			<li>
      				<a target="_blank" href="#">
      					<svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="youtube" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path fill="currentColor" d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path></svg>
      				</a>
      			</li>
      			<li>
      				<a target="_blank" href="#">
      					<svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="instagram" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg>
      				</a>
      			</li>
      			<li>
      				<a target="_blank" href="#">
      					<svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="whatsapp" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>
      				</a>
      			</li>
      		</ul>
    		</div>
    	</div>
    </div>
	</div>
</div>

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
        				<img src="image/logo.jpg" alt="img">
        			</div>
        			<h2>Buy 2, Get 10% OFF</h2>
        			<div class="offer_card_inner">
        				<ul>
        					<li>
        						<div class="offer_card_img">
        							<img src="image/carousel_icon.svg" alt="img">
        						</div>
        						<p class="offer_card_txt">Free Lifetime Warranty</p>
        						<p class="offer_card_des">Only Brand to Give Free Lifetime Warranty In India</p>
        					</li>
        					<li>
        						<div class="offer_card_img">
        							<img src="image/carousel_icon.svg" alt="img">
        						</div>
        						<p class="offer_card_txt">15 Day Money Back</p>
        						<p class="offer_card_des">Enjoy peace of mind with our 15-Day Money-Back Guarantee</p>
        					</li>
        					<li>
        						<div class="offer_card_img">
        							<img src="image/carousel_icon.svg" alt="img">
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

<button class="back_to_top_btn"><img src="image/pro_left.png" alt="img"></button>

<div class="fixed_whatsapp">
	<div class="fixed_whatsapp_icon">
		<img src="image/whatsapp_rig.png" alt="img">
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
      							<img src="image/search1.jpg" alt="img">
      						</div>
      						<span class="search_box_title">Wedding</span>
      					</a>
      				</div>
      				<div class="search_box_right_item_inner">
      					<a href="javascript:void(0);">
      						<div class="search_box_img">
      							<img src="image/search2.jpg" alt="img">
      						</div>
      						<span class="search_box_title">Lush Gold</span>
      					</a>
      				</div>
      				<div class="search_box_right_item_inner">
      					<a href="javascript:void(0);">
      						<div class="search_box_img">
      							<img src="image/search3.jpg" alt="img">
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
@endsection

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"></script>
<script src="http://brokensquare.com/Code/jquery-flipster/dist/jquery.flipster.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>

<script>
  $(".slick-slider").slick({
   slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    arrows:false,
    dots: true,
  });
</script>

<script>
  $(".slick-slider1").slick({
   slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    arrows:false,
    dots: true,
  });
</script>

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
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
  $('.home_category_middle_txt .items').on('click', function (e) {
    e.preventDefault();
    var target = $(this).data('tab');

    // Remove active tab styles
    $('.home_category_middle_txt .items').removeClass('active');
    $(this).addClass('active');

    // Find and animate current visible content
    var $currentContent = $('[data-content]:visible');
    var $nextContent = $('[data-content="' + target + '"]');

    $currentContent
      .removeClass('zoom-in')
      .addClass('zoom-out');

    // After zoom-out animation ends (300ms), switch content
    setTimeout(function () {
      $currentContent.removeClass('zoom-out').hide();
      $nextContent
        .show()
        .addClass('zoom-in');
    }, 300);
  });
});

</script>

<script>
document.getElementById("sort_filter").onclick = function () {
  document.getElementById("sort_filter_main").classList.add("active");
};
document.getElementById("close_btn_sort").onclick = function () {
  document.getElementById("sort_filter_main").classList.remove("active");
};
</script>

<script>
document.getElementById("filters_filter").onclick = function () {
  document.getElementById("filters_filter_main").classList.add("active");
};
document.getElementById("close_btn_filter").onclick = function () {
  document.getElementById("filters_filter_main").classList.remove("active");
};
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