<!-- New Code -->
 <!-- FOOTER -->
  <section class="get-the-know">
    <div class="container">
      <div class="grid">
        <div class="get-the-know-inner">
          <h2>Get In The Know</h2>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
          <p>Sign up to our newsletter for information on sales, delightful content and new additions to the
            colloection:</p>
          <span class="result-show-box1"></span>
          <form action="{{ route('newsletter.subscribe') }}" method="POST"> 
            @csrf
            <input type="email" name="email" id="newsletter-email" class="email1" placeholder="your email address" required> 
            <input type="text" placeholder="your mobile number" class="mobile1">  
            <button type="button" class="newsletter-submit-btn1">Subscribe</button>
          </form>
        </div>
		<div class="social-media">
          <h4>Follow Us</h4>
          <?php 
          $socialContent = footerSocialContent(); 
          // @dd($socialContent);
          ?>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
          <div class="icons">
            @if(isset($socialContent['Social.facebook']) && !empty($socialContent['Social.facebook'])) 
            <a href="<?php echo $socialContent['Social.facebook']; ?>" target="_blank"> 
              <img width="50" height="50" src="https://img.icons8.com/bubbles/50/facebook-new.png" alt="facebook-new" /> 
              <span>Facebook</span>
            </a> 
            @endif
            @if(isset($socialContent['Social.instagram']) && !empty($socialContent['Social.instagram']))
            <a href="<?php echo $socialContent['Social.instagram']; ?>" target="_blank"> 
              <img width="50" height="50" src="https://img.icons8.com/bubbles/50/instagram.png" alt="instagram" /> 
              <span>Instagram</span> 
            </a>
            @endif
            @if(isset($socialContent['Social.twitter']) && !empty($socialContent['Social.twitter'])) 
            <a href="<?php echo $socialContent['Social.twitter']; ?>" target="_blank">
              <img width="50" height="50" src="https://img.icons8.com/bubbles/50/twitter-circled.png" alt="twitter-circled" />
              <span>Twitter</span> 
            </a>
            @endif 
          </div>
          <div class="icons"> 
              @if(isset($socialContent['Social.linkedin']) && !empty($socialContent['Social.linkedin']))
              <a href="<?php echo $socialContent['Social.linkedin']; ?>" target="_blank"> 
                <img width="50" height="50" src="https://img.icons8.com/bubbles/50/linkedin.png" alt="linkedin" /> 
                <span>LinkedIn</span> 
              </a> 
              @endif
              @if(isset($socialContent['Social.youtube']) && !empty($socialContent['Social.youtube']))
              <a href="<?php echo $socialContent['Social.youtube']; ?>" target="_blank"> 
                <img width="50" height="50" src="https://img.icons8.com/bubbles/50/youtube.png" alt="youtube" /> 
                <span>YouTube</span> 
              </a> 
              @endif
              @if(isset($socialContent['Social.threads']) && !empty($socialContent['Social.threads']))
              <a href="<?php echo $socialContent['Social.threads']; ?>" target="_blank"> 
                <img width="50" height="50" src="{{ asset('assets/front/images/thread.png') }}" alt="thread" /> 
                <span>Thread</span> 
              </a>
              @endif
          </div>
        </div>
      </div>
    </div>
  </section>
  <footer class="luxury-footer">
    <section class="footer-top"> <!-- TOP -->
      <div class="container">
        <div class="row gy-5">
          <div class="col-lg-12">
            <div class="row">
              <div class="col-md-5">
                <div class="row"> <!-- about -->
                  <div class="col-lg-12">
                    <div class="footer-col">
								<!-- <?php
                        // Customer Service
                        $data = footerCategoryContent();
                        $contactCategory = @$data['contactCategory'];
                        // Membership
                        $quickLinkCategory = @$data['quickLinkCategory'];
                        // Quick Link
                        $policiesCategory = @$data['policiesCategory'];
                        // Legal
                        $ourCompanyCategory = @$data['ourCompanyCategory'];
                      ?>
                      <div class="footer_inner_box">
                        <h5>{{   ucwords(@$customerServiceCategory->name) }}</h5>
                        <ul>
                          @if(!empty($customerServiceCategory->subcategories))
                            @foreach($customerServiceCategory->subcategories as $subcategories)
                              @if($subcategories->type=='url')
                              <li><a href="{{  @$subcategories->url }}">{{  @$subcategories->title }}</a></li>
                              @else
                              <li><a href="{{ env('WEBSITE_URL').'page/'.  @$subcategories->slug }}">{{  @$subcategories->title }}</a></li>
                              @endif
                            @endforeach
                          @endif
                        </ul>
                      </div> -->
                      <h3>{{   @$contactCategory->name }}</h3>
                      <?php echo @$contactCategory->description; ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-7">
                <div class="row"> <!-- links -->
                  <div class="col-lg-4 col-md-6">
                    <div class="footer-col">
                      <h3>{{   @$quickLinkCategory->name }}</h3>
                      <ul>
                        @if(!empty($quickLinkCategory->subcategories))
                          @foreach($quickLinkCategory->subcategories as $subcategories)
                            @if($subcategories->type=='url')
                            <li><a href="{{  @$subcategories->url }}">{{  @$subcategories->title }}</a></li>
                            @else
                            <li><a href="{{ env('WEBSITE_URL').'page/'.  @$subcategories->slug }}">{{  @$subcategories->title }}</a></li>
                            @endif
                          @endforeach
                        @endif
                      </ul>
                    </div>
                  </div> <!-- support -->
                  <div class="col-lg-4 col-md-6">
                    <div class="footer-col">
                      <h3>{{   @$policiesCategory->name }}</h3>
                      <ul>
                        @if(!empty($policiesCategory->subcategories))
                          @foreach($policiesCategory->subcategories as $subcategories)
                            @if($subcategories->type=='url')
                            <li><a href="{{  @$subcategories->url }}">{{  @$subcategories->title }}</a></li>
                            @else
                            <li><a href="{{ env('WEBSITE_URL').'page/'.  @$subcategories->slug }}">{{  @$subcategories->title }}</a></li>
                            @endif
                          @endforeach
                        @endif
                      </ul>
                    </div>
                  </div> <!-- guide -->
                  <div class="col-lg-4 col-md-6">
                    <div class="footer-col border-0">
                      <h3>{{   @$ourCompanyCategory->name }}</h3>
                      <ul>
                        @if(!empty($ourCompanyCategory->subcategories))
                          @foreach($ourCompanyCategory->subcategories as $subcategories)
                            @if($subcategories->type=='url')
                            <li><a href="{{  @$subcategories->url }}">{{  @$subcategories->title }}</a></li>
                            @else
                            <li><a href="{{ env('WEBSITE_URL').'page/'.  @$subcategories->slug }}">{{  @$subcategories->title }}</a></li>
                            @endif
                          @endforeach
                        @endif
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div> <!-- FEATURES -->
      <div class="footer-features">
        <div class="container">
          <div class="row g-0">
            <div class="col-lg col-md-6">
              <div class="feature-box"> <span class="material-symbols-outlined"> shield </span>
                <div>
                  <h4>BIS HALLMARKED</h4>
                  <p>100% Certified Jewellery</p>
                </div>
              </div>
            </div>
            <div class="col-lg col-md-6">
              <div class="feature-box"> <span class="material-symbols-outlined"> lock </span>
                <div>
                  <h4>SECURE PAYMENTS</h4>
                  <p>Safe & Encrypted</p>
                </div>
              </div>
            </div>
            <div class="col-lg col-md-6">
              <div class="feature-box"> <span class="material-symbols-outlined"> delivery_truck_speed </span>
                <div>
                  <h4>FREE SHIPPING</h4>
                  <p>On All Orders</p>
                </div>
              </div>
            </div>
            <div class="col-lg col-md-6">
              <div class="feature-box"> <span class="material-symbols-outlined"> undo </span>
                <div>
                  <h4>EASY RETURNS</h4>
                  <p>Hassle Free Returns</p>
                </div>
              </div>
            </div>
            <div class="col-lg col-md-6">
              <div class="feature-box border-0"> <span class="material-symbols-outlined"> editor_choice </span>
                <div>
                  <h4>CERTIFIED QUALITY</h4>
                  <p>Trust You Can Wear</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="footer-bottom"> <!-- BOTTOM -->
      <div class="container">
        <div class="row gy-5"> <!-- social -->
          <div class="col-xxl-4 col-lg-6 col-md-6">
            <div class="bottom-col">
              <h3>FOLLOW US</h3>
              <div class="footer-social-media">
                  <div class="icons"> 
                    @if(isset($socialContent['Social.facebook']) && !empty($socialContent['Social.facebook']))
                    <a href="<?php echo $socialContent['Social.facebook']; ?>" target="_blank"> 
                      <img width="40" height="40" src="https://img.icons8.com/bubbles/50/facebook-new.png" alt="facebook-new" /> 
                    </a> 
                    @endif
                    @if(isset($socialContent['Social.instagram']) && !empty($socialContent['Social.instagram']))
                    <a href="<?php echo $socialContent['Social.instagram']; ?>" target="_blank"> 
                      <img width="40" height="40" src="https://img.icons8.com/bubbles/50/instagram.png" alt="instagram" /> 
                    </a> 
                    @endif
                    @if(isset($socialContent['Social.twitter']) && !empty($socialContent['Social.twitter']))
                    <a href="<?php echo $socialContent['Social.twitter']; ?>" target="_blank">
                      <img width="40" height="40" src="https://img.icons8.com/bubbles/50/twitter-circled.png" alt="twitter-circled" /> 
                    </a> 
                    @endif
                    @if(isset($socialContent['Social.linkedin']) && !empty($socialContent['Social.linkedin']))
                    <a href="<?php echo $socialContent['Social.linkedin']; ?>" target="_blank">
                      <img width="40" height="40" src="https://img.icons8.com/bubbles/50/linkedin.png" alt="linkedin" /> 
                    </a> 
                    @endif
                    @if(isset($socialContent['Social.youtube']) && !empty($socialContent['Social.youtube']))
                    <a href="<?php echo $socialContent['Social.youtube']; ?>" target="_blank"> 
                      <img width="40" height="40" src="https://img.icons8.com/bubbles/50/youtube.png" alt="youtube" /> 
                    </a> 
                    @endif
                    @if(isset($socialContent['Social.threads']) && !empty($socialContent['Social.threads']))
                    <a href="<?php echo $socialContent['Social.threads']; ?>" target="_blank">
                      <img width="40" height="40" src="{{ asset('assets/front/images/thread.png') }}" alt="thread" /> 
                    </a> 
                    @endif
                  </div>
              </div>
            </div>
          </div> <!-- payment -->
          <div class="col-xxl-4 col-lg-6 col-md-6">
            <div class="bottom-col">
              <h3>WE ACCEPT</h3>
              <div class="payments"> 
                <img src="{{ asset('assets/front/images/visa.png') }}"> 
                <img src="{{ asset('assets/front/images/mastercard.png') }}"> 
                <img src="{{ asset('assets/front/images/rupay.png') }}"> 
                <img src="{{ asset('assets/front/images/upi.svg') }}"> 
                <img src="{{ asset('assets/front/images/amex.png') }}"> 
              </div>
            </div>
          </div> <!-- newsletter -->
          <div class="col-xxl-4 col-lg-6 col-md-6">
            <div class="bottom-col border-0">
              <h3>STAY UPDATED</h3>
              <p> Subscribe for exclusive offers, new arrivals and updates. </p>
              <span class="result-show-box2"></span>
              <form class="newsletter" action="{{ route('newsletter.subscribe') }}" method="POST">
                @csrf
                <input id="email" type="email" name="email" class="email2" placeholder="Enter your email address" required> 
                <button type="button" class="newsletter-submit-btn2">SUBSCRIBE </button> 
              </form>
            </div>
          </div>
        </div>
      </div>
    </section> <!-- COPYRIGHT -->
    <div class="copyright">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
          <p class="mb-0"> &copy; 2024 All Rights Reserved. </p>
          <p class="mb-0"> Development and Marketing By: Dzone India Software Pvt. Ltd. </p>
        </div>
      </div>
    </div>
  </footer> <!-- Popular search (SEO) -->
  <section class="popular-search-section">
    <div class="container">
      <div class="search-block">
        <h3>Popular Searches</h3>
        <div class="links"> <a href="#">Gifts</a> <a href="#">Gifts For Men</a> <a href="#">Christmas Gifts</a> <a
            href="#">Gifts Under 10000</a> <a href="#">Gifts Under 30000</a> <a href="#">Gifts Under 50000</a> <a
            href="#">Cartlane Gift Cards</a> <a href="#">Birthday Gifts</a> <a href="#">Anniversary Gifts</a> <a
            href="#">Romantic Gifts</a> <a href="#">Gifts For Kids</a> <a href="#">Gifts For Sister</a> </div>
      </div>
      <div class="search-block">
        <h3>CartLane Exclusives</h3>
        <div class="links"> <a href="#">New Arrivals</a> <a href="#">Self Gifting</a> <a href="#">Postcards</a> <a
            href="#">Digital Gold</a> <a href="#">Gold Savings Scheme</a> <a href="#">Store Locator</a> <a
            href="#">Designation</a> </div>
      </div>
      <div class="search-block">
        <h3>Jewellery</h3>
        <div class="links"> <a href="#">Gold</a> <a href="#">Diamond</a> <a href="#">Solitaire</a> <a
            href="#">Platinum</a> <a href="#">Charms</a> <a href="#">Watch Charms</a> <a href="#">Silver Jewellery</a>
          <a href="#">Rose Gold Jewellery</a> <a href="#">White Gold Jewellery</a> </div>
      </div>
      <div class="search-block">
        <h3>Earrings</h3>
        <div class="links"> <a href="#">Gold Earrings</a> <a href="#">Diamond Earrings</a> <a href="#">Platinum
            Earrings</a> <a href="#">Kids Earrings</a> <a href="#">Jhumka Earrings</a> <a href="#">Hoop Earrings</a> <a
            href="#">Pearl Earrings</a> <a href="#">Stud Earrings</a> </div>
      </div>
      <div class="search-block">
        <h3>Rings</h3>
        <div class="links"> <a href="#">Diamond Rings</a> <a href="#">Gold Rings</a> <a href="#">Platinum Rings</a> <a
            href="#">Solitaire Rings</a> <a href="#">Couple Rings</a> <a href="#">Wedding Rings</a> <a
            href="#">Engagement Rings</a> </div>
      </div>
      <div class="search-block">
        <h3>Necklace</h3>
        <div class="links"> <a href="#">Gold Necklace</a> <a href="#">Diamond Necklace</a> <a href="#">Pearl
            Necklace</a> <a href="#">Fancy Necklace</a> <a href="#">Bridal Necklace</a> <a href="#">Butterfly
            Necklace</a> </div>
      </div>
      <div class="search-block">
        <h3>Bracelets</h3>
        <div class="links"> <a href="#">Gold Bracelets</a> <a href="#">Diamond Bracelets</a> <a href="#">Kids
            Bracelets</a> <a href="#">Pearl Bracelets</a> <a href="#">Tennis Bracelets</a> <a href="#">Chain
            Bracelets</a> </div>
      </div>
      <div class="search-block">
        <h3>Bangles</h3>
        <div class="links"> <a href="#">Gold Bangles</a> <a href="#">Diamond Bangles</a> <a href="#">Kids Bangles</a> <a
            href="#">Daily Wear Bangles</a> <a href="#">Stone Bangles</a> <a href="#">Traditional Bangles</a> </div>
      </div>
      <div class="search-block">
        <h3>Nose Pins</h3>
        <div class="links"> <a href="#">Nose Rings</a> <a href="#">Gold Nose Pins</a> <a href="#">Diamond Nose Pins</a>
          <a href="#">Nose Studs</a> <a href="#">Stone Nose Rings</a> </div>
      </div>
      <div class="search-block">
        <h3>Pendants</h3>
        <div class="links"> <a href="#">Gold Pendants</a> <a href="#">Diamond Pendants</a> <a href="#">Solitaire
            Pendants</a> <a href="#">Heart Pendants</a> <a href="#">Butterfly Pendants</a> </div>
      </div>
      <div class="search-block">
        <h3>Mangalsutra</h3>
        <div class="links"> <a href="#">Gold Mangalsutra</a> <a href="#">Diamond Mangalsutra</a> <a href="#">Modern
            Mangalsutra</a> <a href="#">Fancy Mangalsutra</a> <a href="#">Traditional Mangalsutra</a> </div>
      </div>
      <div class="search-block">
        <h3>For Men</h3>
        <div class="links"> <a href="#">Rings For Men</a> <a href="#">Earrings For Men</a> <a href="#">Bracelet For
            Men</a> <a href="#">Men's Kada</a> </div>
      </div>
      <div class="search-block">
        <h3>For Women</h3>
        <div class="links"> <a href="#">Rings For Women</a> <a href="#">Earrings For Women</a> <a href="#">Bracelet For
            Women</a> <a href="#">Bangles For Women</a> <a href="#">Necklaces For Women</a> </div>
      </div>
      <div class="search-block">
        <h3>Gold Rate in Major Cities</h3>
        <div class="links"> <a href="#">Gold Rate Today in Chennai</a> <a href="#">Gold Rate Today in Mumbai</a> <a
            href="#">Gold Rate Today in Delhi</a> <a href="#">Gold Rate Today in Bangalore</a> <a href="#">Gold Rate
            Today in Pune</a> </div>
      </div>
      <div class="search-block">
        <h3>COPYRIGHT DIVINITYJEWELLS &copy; 2026</h3>
        <div class="links"> <a href="#">sitemap</a> <a href="#">privacy policy</a> <a href="#">terms and conditions</a>
          <a href="#">FAQ</a> </div>
      </div>
    </div>
  </section> <!-- Modal PopUp -->
  <div class="start_pop modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header"> <button type="button" class="btn-close" data-bs-dismiss="modal"
            aria-label="Close"></button> </div>
        <div class="modal-body">
          <div class="modal_main_popup">
            <div class="modal_main_popup_inner">
              <div class="modal_main_popup_left">
                <div class="modal_main_head"> <img src="{{ asset('assets/front/images/logo.jpg') }}" alt="img"> </div>
                <h2>Buy 2, Get 10% OFF</h2>
                <div class="offer_card_inner">
                  <ul>
                    <li>
                      <div class="offer_card_img"> <img src="{{ asset('assets/front/images/carousel_icon.svg') }}" alt="img">
                      </div>
                      <p class="offer_card_txt">Free Lifetime Warranty</p>
                      <p class="offer_card_des">Only Brand to Give Free Lifetime Warranty In India</p>
                    </li>
                    <li>
                      <div class="offer_card_img"> <img src="{{ asset('assets/front/images/carousel_icon.svg') }}" alt="img">
                      </div>
                      <p class="offer_card_txt">15 Day Money Back</p>
                      <p class="offer_card_des">Enjoy peace of mind with our 15-Day Money-Back Guarantee</p>
                    </li>
                    <li>
                      <div class="offer_card_img"> <img src="{{ asset('assets/front/images/carousel_icon.svg') }}" alt="img">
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
                  <form class="pop_form_right"> <label class="enter_mobi">Enter Mobile Number</label> <input
                      type="email" name="email" placeholder="Enter Mobile Number" class="form-control">
                    <div class="pop_checkbox"> <input type="checkbox" id="checkbox_pop" class="checkbox_pop"> <label
                        for="checkbox_pop" class="checkbox_pop_label">Notify me for any updates &amp; offers</label>
                    </div> <button class="pop_btn_submit" type="submit">Submit</button>
                  </form>
                </div>
                <div class="footer_right_pop">I accept that I have read &amp; understood Divinity India <a
                    href="javascript:void(0);">Privacy Policy</a> . <a href="javascript:void(0);">and T&amp;Cs.</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> <button class="back_to_top_btn" style="display: block;"><img src="{{ asset('assets/front/images/pro_left.png') }}"
      alt="img"></button>
  <div class="fixed_whatsapp">
    <div class="fixed_whatsapp_icon"> <img src="{{ asset('assets/front/images/whatsapp_rig.png') }}" alt="img"> </div>
  </div>
  <div class="what_pop_text">
    <div class="what_pop_text_inner">Hello There, chat with us!</div>
  </div>
  <div class="search_top_main">
    <div class="container">
      <div class="search_top_main_inner">
        <form class="searchbar_form"> <button class="searchbar_trigger_icon"> <svg xmlns="http://www.w3.org/2000/svg"
              width="20" height="20" viewBox="0 0 20 20" fill="none">
              <circle cx="9.16533" cy="8.99065" r="6.69878" stroke="#022E71" stroke-width="1.5" stroke-linecap="square">
              </circle>
              <path d="M13.7393 13.9236L17.5338 17.7084" stroke="#022E71" stroke-width="1.5" stroke-linecap="square">
              </path>
            </svg> </button> <input class="searchbar_input" name="searchfor" id="liveSearchInput"
            placeholder="Search For..">
          <!-- <span class="searchbar_input_before"> <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"> <path d="M11.2817 5.69507H13.0754" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path> <path d="M10.3817 8.7041H13.0774" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path> <path d="M9.99841 17.9167V15.6072" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M9.99851 12.582C8.29788 12.582 6.91895 11.1974 6.91895 9.48888V5.17724C6.91895 3.46871 8.29788 2.08337 9.99851 2.08337C11.6999 2.08337 13.0781 3.46871 13.0781 5.17724V9.48888C13.0781 11.1974 11.6999 12.582 9.99851 12.582Z" stroke="#5F6368" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M16.0647 9.51343C16.0647 12.8786 13.3497 15.607 9.99929 15.607C6.64966 15.607 3.93469 12.8786 3.93469 9.51343" stroke="#5F6368" stroke-width="1.25" stroke-linecap="square"></path> </svg> </span> <span class="pipe_separator"> <svg xmlns="http://www.w3.org/2000/svg" width="2" height="30" viewBox="0 0 2 30" fill="none"> <path d="M1 0V30" stroke="#3e4095"></path> </svg> </span> -->
          <span class="searchbar_input_after"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
              viewBox="0 0 16 16" fill="none">
              <path d="M0.999999 1L8 8L1 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
              <path d="M15 1L8 8L15 15" stroke="#022E71" stroke-width="1.25" stroke-linecap="square"></path>
            </svg> </span> </form>
        <div class="search_box_inner result-show-box">
          <!-- <div class="search_box_inner_box"> <div class="search_box_inner_left"> <h3>Populaer Category</h3></hr> <ul class="search_box_inner_list"> <li> <a href="javascript:void(0);">Trending Now <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> <li> <a href="javascript:void(0);">Necklaces <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> <li> <a href="javascript:void(0);">Earrings <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> <li> <a href="javascript:void(0);">Bangles <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> <li> <a href="javascript:void(0);">Rings <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> <li> <a href="javascript:void(0);">Mangalsutra <img class="hover_arro_sear" src="https://divinityjewels.co/assets/front/image/search_arrow_right.png" alt="img"></a> </li> </ul> </div> <div class="search_box_inner_right"> <h3>Search Product</h3></hr> <div class="search_box_right_item"> <div class="search_box_right_item_inner"> <a href="javascript:void(0);"> <div class="search_box_img"> <img src="https://divinityjewels.co/assets/front/image/search1.jpg" alt="img"> </div> <span class="search_box_title">Wedding</span> </a> </div> <div class="search_box_right_item_inner"> <a href="javascript:void(0);"> <div class="search_box_img"> <img src="https://divinityjewels.co/assets/front/image/search2.jpg" alt="img"> </div> <span class="search_box_title">Lush Gold</span> </a> </div> <div class="search_box_right_item_inner"> <a href="javascript:void(0);"> <div class="search_box_img"> <img src="https://divinityjewels.co/assets/front/image/search3.jpg" alt="img"> </div> <span class="search_box_title">Elevated Essential</span> </a> </div> </div> </div> </div> -->
        </div>
      </div>
    </div>
  </div>
  <style>
    .cart_btn_checkout_wrap {
      display: flex;
      gap: 10px;
    }

    .cart_btn_checkout_wrap a {
      flex: 1;
      width: 50%;
      text-align: center;
      display: block;
    }
  </style>
  <div class="add_cart_modal" id="add_cart_modal">
    <div class="add_cart_modal_bg" id="add_cart_modal_bg"></div>
    <div class="add_cart_modal_inner">
      <div class="add_cart_modal_head" id="add_cart_modal_head">
        <div class="add_cart_left_top"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" class="h-4 w-4" data-sentry-element="ShoppingCart"
            data-sentry-source-file="CartHeader.tsx">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <div class="right_txt_add"> <span>Your Mini Cart</span> <span>Â·</span> <span class="txt_right">( <span
                id="carttotalItem" class="cart_list_top">1</span> items )</span> </div>
        </div> <button id="btn_close_top" class="btn_close_cart"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" class="h-6 w-6 text-coal-dark" data-sentry-element="X"
            data-sentry-source-file="CartHeader.tsx">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg> </button>
      </div>
      <div class="promotion-banner-txt">
        <p><strong>Loved &amp; Trusted by 1,00,000+ Customers</strong></p>
      </div>
      <div class="cart_main_inner cart_items_list_pop">
        <div class="cart_main_item">
          <div class="cart_item_left"> <a href="{{ url('') }}"> <img class="cart_left_img"
                src="{{ asset('assets/front/images/variant_51_69d744cc9fbb7.jpg') }}" alt="product-image"> </a> </div>
          <div class="cart_item_right">
            <div class="cart_item_top">
              <div class="cart-item-product-name">Simple Product</div>
            </div>
            <div class="cart_item_select"> <span class="cart_qty">Quantity: 1</span>
              <div class="input-increment"> <span class="input-number-decrement addToDecQtyBtn">â€“</span> <input
                  class="input-number quantityInputs" type="text" value="1" min="1" max="10"
                  data-randomid="prod_1776347870_8461"> <span class="input-number-increment addToNewQtyBtn">+</span>
              </div>
            </div>
            <div class="cart-item-price">â‚¹320.00</div>
          </div> <button class="cart_item_close close-product" data-index="0"> <svg width="17" height="16"
              viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="cart__delete">
              <path
                d="M15.7637 13.4512C16.1855 13.9199 16.1855 14.623 15.7637 15.0449C15.2949 15.5137 14.5918 15.5137 14.1699 15.0449L8.63867 9.4668L3.06055 15.0449C2.5918 15.5137 1.88867 15.5137 1.4668 15.0449C0.998047 14.623 0.998047 13.9199 1.4668 13.4512L7.04492 7.87305L1.4668 2.29492C0.998047 1.82617 0.998047 1.12305 1.4668 0.701172C1.88867 0.232422 2.5918 0.232422 3.01367 0.701172L8.63867 6.32617L14.2168 0.748047C14.6387 0.279297 15.3418 0.279297 15.7637 0.748047C16.2324 1.16992 16.2324 1.87305 15.7637 2.3418L10.1855 7.87305L15.7637 13.4512Z"
                fill="black"></path>
            </svg> </button>
        </div>
      </div>
      <div class="mini_cart_footer">
        <div class="footer_cart_subtotal">
          <div class="footer_cart_subtotal_txt"><b>Subtotal</b> <span class="finalAmount">â‚¹320.00</span></div>
          <div class="shipping_cal_txt"><span>Estimated Shipping</span> <span class="shipping-cal-text">Free</span>
          </div>
        </div>
        <div class="cart_btn_checkout_wrap cart_btn_checkout"> <a href="{{ url('') }}/view-cart">View
            Cart</a> <a href="{{ url('') }}/checkout">Checkout</a> </div>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/front/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/aos.js') }}"></script>
  <script src="{{ asset('assets/front/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/jquery.flipster.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/slick.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/toastr.min.js') }}"></script>
  <script src="{{ asset('assets/front/js/custom.js') }}"></script>
  <script src="{{ asset('assets/front/js/cart.js') }}?v={{ filemtime(public_path('assets/front/js/cart.js')) }}"></script>
  <script src="{{ asset('assets/front/js/wishlist.js') }}"></script>
  <script src="{{ asset('assets/front/js/home_script.js') }}"></script>
    <!-- <script>
    jQuery(document).on('ready', function () {

      AOS.init({

        duration: 1200,

      })

    });

  </script> -->

<script>
AOS.init({
    duration: 1000,
    once: false,
    mirror: true
  });

  window.addEventListener('load', function () {
    AOS.refreshHard();
  });
</script>
  <script>
      (function () {

        function toggleCategorySlider() {

          var wrapper = document.querySelector('.category-wrapper .category-grid');

          if (!wrapper) return;

          var mobile = window.innerWidth <= 768;

          if (mobile && !wrapper.dataset.sliderInit) {
            wrapper.dataset.sliderInit = '1';
            wrapper.dataset.original = wrapper.innerHTML;
            wrapper.classList.add('swiper');
            var inner = document.createElement('div');
            inner.className = 'swiper-wrapper';

            var children = Array.from(wrapper.querySelectorAll(':scope > .category-card, :scope > .home-category-card'));
            if (!children.length) children = Array.from(wrapper.children);

            children.forEach(function (node) {
              var slide = document.createElement('div');
              slide.className = 'swiper-slide';
              slide.appendChild(node);
              inner.appendChild(slide);
            });

            wrapper.innerHTML = '';
            wrapper.appendChild(inner);

            // create navigation buttons

            var prevBtn = document.createElement('div');
            prevBtn.className = 'swiper-button-prev';
            var nextBtn = document.createElement('div');
            nextBtn.className = 'swiper-button-next';
            wrapper.appendChild(prevBtn);
            wrapper.appendChild(nextBtn);

            // initialize Swiper (swiper-bundle is already included)

            window.categoryGridSwiper = new Swiper(wrapper, {
              slidesPerView: 1.15,
              spaceBetween: 12,
              freeMode: true,
              navigation: { nextEl: nextBtn, prevEl: prevBtn }
            });

          } else if (!mobile && wrapper.dataset.sliderInit) {
            if (window.categoryGridSwiper) {
              window.categoryGridSwiper.destroy(true, true);
              delete window.categoryGridSwiper;
            }

            wrapper.innerHTML = wrapper.dataset.original;
            delete wrapper.dataset.sliderInit;
            delete wrapper.dataset.original;
            wrapper.classList.remove('swiper');
          }
        }

        window.addEventListener('load', toggleCategorySlider);
        window.addEventListener('resize', function () {
          clearTimeout(window.__catSliderTO);
          window.__catSliderTO = setTimeout(toggleCategorySlider, 150);
        });
      })();

  </script>



  <script>
    function updateHeaderFixed() {
      var viewportWidth = $(window).width();
      var sticky = $('.main-nav');
      var header = $('.main_header_top');
      var topiconBar = $('.top-navbar-right');
      if (!sticky.length) { return; }
	  //console.log('Viewport width:', viewportWidth);
      if (viewportWidth <= 1100) {
        sticky.removeClass('header_fixed');
        header.addClass('header_fixed');
        return;

      }

      var scroll = $(window).scrollTop();
      var headerHeight = sticky.outerHeight() || 0;
      if (scroll >= headerHeight) {
        sticky.addClass('header_fixed');
        topiconBar.addClass('topiconBar-fixed');
      } else {
        sticky.removeClass('header_fixed');
        topiconBar.removeClass('topiconBar-fixed');
      }
    }

    $(window).on('scroll resize', updateHeaderFixed);
    $(document).ready(updateHeaderFixed);

  </script>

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
       // console.log(event);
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
    $(document).ready(function () {
      let isHovering = false;
      let hideTimeout;
      function showPopup(imgSrc, title) {
        $('#popup-image').attr('src', imgSrc);
        $('#popup-title').text(title);
        $('#image-preview-popup').fadeIn(200);
      }

      function hidePopup() {
        $('#image-preview-popup').fadeOut(200);
      }

      $('.featured-banner, #image-preview-popup').on('mouseenter', function () {
        isHovering = true;

        clearTimeout(hideTimeout);
        if ($(this).hasClass('featured-banner')) {
          const imgSrc = $(this).find('.featured_banner_img').attr('src');
          const title = $(this).find('.title_banner').text().trim();
          showPopup(imgSrc, title);

        }

      });

      $('.featured-banner, #image-preview-popup').on('mouseleave', function () {
        isHovering = false;
        hideTimeout = setTimeout(function () {
          if (!isHovering) {
            hidePopup();
          }

        }, 100); // delay to prevent flicker on fast mouse movement

      });
    });

  </script>
  <script>
    // console.clear();

    /* Convert to scroll? http://jsperf.com/scroll-vs-css-transform/19 */

    (function ($, window, undefined) {
      'use strict';
      function throttle(func, delay) {
        var timer = null;
        return function () {
          var context = this, args = arguments;
          if (timer === null) {
            timer = setTimeout(function () {
              func.apply(context, args);
              timer = null;
            }, delay);
          }

        };

      }

      // Check for browser CSS support and cache the result for subsequent calls.

      var checkStyleSupport = (function () {
        var support = {};
        return function (prop) {
          if (support[prop] !== undefined) { return support[prop]; }
          var div = document.createElement('div'),
            style = div.style,
            ucProp = prop.charAt(0).toUpperCase() + prop.slice(1),
            prefixes = ["webkit", "moz", "ms", "o"],
            props = (prop + ' ' + (prefixes).join(ucProp + ' ') + ucProp).split(' ');
          for (var i in props) {
            if (props[i] in style) {
              return support[prop] = props[i];
            }

          }

          return support[prop] = false;
        };

      }());

      var svgNS = 'http://www.w3.org/2000/svg',

        svgSupport = (function () {
          var support;
          return function () {
            if (support !== undefined) { return support; }
            var div = document.createElement('div');
            div.innerHTML = '<svg/>';
            support = (div.firstChild && div.firstChild.namespaceURI === svgNS);
            return support;

          };

        }());

      var $window = $(window),

        transformSupport = checkStyleSupport('transform'),
        defaults = {

          itemContainer: 'ul',
          // [string|object]         
          // Selector for the container of the flippin' items.

          itemSelector: 'li',
          // [string|object]         
          // Selector for children of `itemContainer` to flip

          start: 'center',
          // ['center'|number]         
          // Zero based index of the starting item, or use 'center' to start in the middle

          fadeIn: 400,
          // [milliseconds]         
          // Speed of the fade in animation after items have been setup

          loop: false,
          // [true|false]         
          // Loop around when the start or end is reached

          autoplay: false,
          // [false|milliseconds]         
          // If a positive number, Flipster will automatically advance to next item after that number of milliseconds

          pauseOnHover: true,
          // [true|false]         
          // If true, autoplay advancement will pause when Flipster is hovered

          style: 'coverflow',
          // [coverflow|carousel|flat|...]

          // Adds a class (e.g. flipster--coverflow) to the flipster element to switch between display styles

          // Create your own theme in CSS and use this setting to have Flipster add the custom class

          spacing: -0.6,
          // [number]         
          // Space between items relative to each item's width. 0 for no spacing, negative values to overlap

          click: true,
          // [true|false]         
          // Clicking an item switches to that item

          keyboard: true,
          // [true|false]         
          // Enable left/right arrow navigation

          scrollwheel: true,
          // [true|false]         
          // Enable mousewheel/trackpad navigation; up/left = previous, down/right = next

          touch: true,
          // [true|false]         
          // Enable swipe navigation for touch devices

          nav: false,
          // [true|false|'before'|'after']         
          // If not false, Flipster will build an unordered list of the items         
          // Values true or 'before' will insert the navigation before the items, 'after' will append the navigation after the items

          buttons: false,
          // [true|false|'custom']         
          // If true, Flipster will insert Previous / Next buttons with SVG arrows         
          // If 'custom', Flipster will not insert the arrows and will instead use the values of `buttonPrev` and `buttonNext`

          buttonPrev: 'Previous',
          // [text|html]         
          // Changes the text for the Previous button

          buttonNext: 'Next',
          // [text|html]

          // Changes the text for the Next button         
          onItemSwitch: false

          // [function]         
          // Callback function when items are switched         
          // Arguments received: [currentItem, previousItem]         
        },

        classes = {

          main: 'flipster',
          active: 'flipster--active',
          container: 'flipster__container',
          nav: 'flipster__nav',
          navChild: 'flipster__nav__child',
          navItem: 'flipster__nav__item',
          navLink: 'flipster__nav__link',
          navCurrent: 'flipster__nav__item--current',
          navCategory: 'flipster__nav__item--category',
          navCategoryLink: 'flipster__nav__link--category',
          button: 'flipster__button',
          buttonPrev: 'flipster__button--prev',
          buttonNext: 'flipster__button--next',
          item: 'flipster__item',
          itemCurrent: 'flipster__item--current',
          itemPast: 'flipster__item--past',
          itemFuture: 'flipster__item--future',
          itemContent: 'flipster__item__content'
        },

        classRemover = new RegExp('\\b(' + classes.itemCurrent + '|' + classes.itemPast + '|' + classes.itemFuture + ')(.*?)(\\s|$)', 'g'),

        whiteSpaceRemover = new RegExp('\\s\\s+', 'g');
      $.fn.flipster = function (options) {
        var isMethodCall = (typeof options === 'string' ? true : false);
        if (isMethodCall) {
          var args = Array.prototype.slice.call(arguments, 1);
          return this.each(function () {
            var methods = $(this).data('methods');
            if (methods[options]) { return methods[options].apply(this, args); }
            else { return this; }
          });

        }

        var settings = $.extend({}, defaults, options);

        return this.each(function () {
          var self = $(this),
            methods,
            _container,
            _containerWidth,
            _containerDuration,
            _items,
            _itemOffsets = [],
            _currentIndex = 0,
            _currentItem,
            _useScroll = false,
            _nav,
            _navItems,
            _navLinks,
            _playing = false,
            _startDrag = false;
          function buildButtonContent(dir) {
            var text = (dir === 'next' ? settings.buttonNext : settings.buttonPrev);
            if (settings.buttons === 'custom' || !svgSupport) { return text; }
            return '<svg viewBox="0 0 13 20" xmlns="' + svgNS + '" aria-labelledby="title"><title>' + text + '</title><polyline points="10,3 3,10 10,17"' + (dir === 'next' ? ' transform="rotate(180 6.5,10)"' : '') + '/></svg>';
          }

          function buildButton(dir) {

            dir = dir || 'next';

            return $('<button class="' + classes.button + ' ' + (dir === 'next' ? classes.buttonNext : classes.buttonPrev) + '" role="button" />')

              .html(buildButtonContent(dir))

              .on('click', function (e) {

                jump(dir);

                e.preventDefault();

              });

          }

          function buildButtons() {

            if (settings.buttons && _items.length > 1) {

              self.find('.' + classes.button).remove();

              self.append(buildButton('prev'), buildButton('next'));

            }

          }

          function buildNav() {

            var navCategories = {};

            if (!settings.nav || _items.length <= 1) { return; }

            if (_nav) { _nav.remove(); }

            _nav = $('<ul class="' + classes.nav + '" role="navigation" />');

            _navLinks = $('');

            _items.each(function (i) {

              var item = $(this),

                category = item.data('flip-category'),

                itemTitle = item.data('flip-title') || item.attr('title') || i,

                navLink = $('<a href="#" class="' + classes.navLink + '">' + itemTitle + '</a>')

                  .data('index', i);

              _navLinks = _navLinks.add(navLink);

              if (category) {

                if (!navCategories[category]) {

                  var categoryItem = $('<li class="' + classes.navItem + ' ' + classes.navCategory + '">');

                  var categoryLink = $('<a href="#" class="' + classes.navLink + ' ' + classes.navCategoryLink + '" data-flip-category="' + category + '">' + category + '</a>')

                    .data('category', category)

                    .data('index', i);

                  navCategories[category] = $('<ul class="' + classes.navChild + '" />');

                  _navLinks = _navLinks.add(categoryLink);

                  categoryItem

                    .append(categoryLink, navCategories[category])

                    .appendTo(_nav);

                }

                navCategories[category].append(navLink);

              } else {

                _nav.append(navLink);

              }

              navLink.wrap('<li class="' + classes.navItem + '">');

            });

            _nav.on('click', 'a', function (e) {

              var index = $(this).data('index');

              if (index >= 0) {

                jump(index);

                e.preventDefault();

              }

            });

            if (settings.nav === 'after') { self.append(_nav); }

            else { self.prepend(_nav); }

            _navItems = _nav.find('.' + classes.navItem);

          }

          function updateNav() {

            if (settings.nav) {

              var category = _currentItem.data('flip-category');

              _navItems.removeClass(classes.navCurrent);

              _navLinks

                .filter(function () {

                  return ($(this).data('index') === _currentIndex || (category && $(this).data('category') === category));

                })

                .parent()

                .addClass(classes.navCurrent);

            }

          }

          function noTransition() {

            self.css('transition', 'none');

            _container.css('transition', 'none');

            _items.css('transition', 'none');

          }

          function resetTransition() {

            self.css('transition', '');

            _container.css('transition', '');

            _items.css('transition', '');

          }

          function calculateBiggestItemHeight() {

            var biggestHeight = 0,

              itemHeight;

            _items.each(function () {

              itemHeight = $(this).height();

              if (itemHeight > biggestHeight) { biggestHeight = itemHeight; }

            });

            return biggestHeight;

          }

          function resize(skipTransition) {

            if (skipTransition) { noTransition(); }

            _containerWidth = _container.width();

            _container.height(calculateBiggestItemHeight());

            var lastWidth = 0;

            _items.each(function (i) {

              var item = $(this),

                width,

                margin = 0,

                left;

              item.attr('class', function (i, c) {

                return c && c.replace(classRemover, '').replace(whiteSpaceRemover, ' ');

              });

              width = item.outerWidth();

              if (settings.spacing !== 0) {

                margin = (width * settings.spacing);

                item.css('margin-right', margin + 'px');

              }

              left = item.position().left;

              _itemOffsets[i] = -1 * ((left + (width / 2)) - (_containerWidth / 2));

              if (_useScroll) {

                _itemOffsets[i] = lastWidth + ((width / 2)) - (_containerWidth / 2);

                lastWidth += width + margin;

              }

              if (i === _items.length - 1) {

                center();

                if (skipTransition) { setTimeout(resetTransition, 1); }

              }

            });

          }

          function center() {

            var total = _items.length,

              item, newClass, zIndex;

            _items.each(function (i) {

              item = $(this);

              newClass = ' ';

              if (i === _currentIndex) {

                newClass += classes.itemCurrent;

                zIndex = (total + 1);

              } else {

                if (i < _currentIndex || (settings.loop > 0 && _currentIndex < settings.loop && i > total - 1 - settings.loop)) {

                  newClass += classes.itemPast + ' ' +

                    classes.itemPast + '-' + (i > _currentIndex ? (total + _currentIndex) - i : _currentIndex - i);

                  //zIndex = i;

                } else {

                  newClass += classes.itemFuture + ' ' +

                    classes.itemFuture + '-' + (i - _currentIndex);

                  //zIndex = (total - i);

                }

                zIndex = (i > _currentIndex ? total - 1 - i : i + 1);

                //newClass += ( i > _currentIndex ? i - _currentIndex :  _currentIndex - i);

              }

              item

                .css('z-index', zIndex)

                .attr('class', function (i, c) {

                  return c && c.replace(classRemover, '').replace(whiteSpaceRemover, ' ') + newClass;

                });

            });

            if (_currentIndex >= 0) {

              if (!_containerWidth || _itemOffsets[_currentIndex] === undefined) { resize(true); }

              if (_useScroll) {

                if (!_containerDuration) {

                  _containerDuration = _container.css('transition-duration');

                }

                _container.animate({ 'scrollLeft': _itemOffsets[_currentIndex] }, _containerDuration, 'linear');

              } else if (transformSupport) {

                _container.css('transform', 'translateX(' + _itemOffsets[_currentIndex] + 'px)');

              } else {

                _container.css({ 'left': _itemOffsets[_currentIndex] + 'px' });

              }

            }

            updateNav();

          }

          function jump(to) {

            var _previous = _currentIndex;

            if (_items.length <= 1) { return; }

            if (to === 'prev') {

              if (_currentIndex > 0) { _currentIndex--; }

              else if (settings.loop) { _currentIndex = _items.length - 1; }

            } else if (to === 'next') {

              if (_currentIndex < _items.length - 1) { _currentIndex++; }

              else if (settings.loop) { _currentIndex = 0; }

            } else if (typeof to === 'number') {

              _currentIndex = to;

            } else if (to !== undefined) {

              _currentIndex = _items.index(to); // if object is sent, get its index

            }

            _currentItem = _items.eq(_currentIndex);

            if (_currentIndex !== _previous && settings.onItemSwitch) { settings.onItemSwitch.call(self, _items[_currentIndex], _items[_previous]); }

            center();

            return self;

          }

          function play(interval) {

            settings.autoplay = interval || settings.autoplay;

            clearInterval(_playing);

            _playing = setInterval(function () {

              var prev = _currentIndex;

              jump('next');

              if (prev === _currentIndex && !settings.loop) { clearInterval(_playing); }

            }, settings.autoplay);

            return self;

          }

          function pause() {

            clearInterval(_playing);

            if (settings.autoplay) { _playing = -1; }

            return self;

          }

          function show() {

            resize(true);

            self.hide()

              .css('visibility', '')

              .addClass(classes.active)

              .fadeIn(settings.fadeIn);

          }

          function index() {

            _container = self.find(settings.itemContainer).addClass(classes.container);

            _items = _container.find(settings.itemSelector);

            if (_items.length <= 1) { return; }

            _items

              .addClass(classes.item)

              // Wrap inner content

              .each(function () {

                var item = $(this);

                if (!item.children('.' + classes.itemContent).length) { item.wrapInner('<div class="' + classes.itemContent + '" />'); }

              });

            // Navigate directly to an item by clicking

            if (settings.click) {

              _items.on('click.flipster touchend.flipster', function (e) {

                if (!_startDrag) {

                  if (!$(this).hasClass(classes.itemCurrent)) { e.preventDefault(); }

                  jump(this);

                }

              });

            }

            // Insert navigation if enabled.

            buildButtons();

            buildNav();

            if (_currentIndex >= 0) { jump(_currentIndex); }

            return self;

          }

          function keyboardEvents(elem) {

            if (settings.keyboard) {

              elem[0].tabIndex = 0;

              elem.on('keydown.flipster', throttle(function (e) {

                var code = e.which;

                if (code === 37) {

                  jump('prev');

                  e.preventDefault();

                } else if (code === 39) {

                  jump('next');

                  e.preventDefault();

                }

              }, 250, true));

            }

          }

          function wheelEvents(elem) {

            if (settings.scrollwheel) {

              var _wheelInside = false,

                _actionThrottle = 0,

                _throttleTimeout = 0,

                _delta = 0,

                _dir, _lastDir;

              elem

                .on('mousewheel.flipster wheel.flipster', function () { _wheelInside = true; })

                .on('mousewheel.flipster wheel.flipster', throttle(function (e) {

                  // Reset after a period without scrolling.

                  clearTimeout(_throttleTimeout);

                  _throttleTimeout = setTimeout(function () {

                    _actionThrottle = 0;

                    _delta = 0;

                  }, 300);

                  e = e.originalEvent;

                  // Add to delta (+=) so that continuous small events can still get past the speed limit, and quick direction reversals get cancelled out

                  _delta += (e.wheelDelta || (e.deltaY + e.deltaX) * -1); // Invert numbers for Firefox

                  // Don't trigger unless the scroll is decent speed.

                  if (Math.abs(_delta) < 25) { return; }

                  _actionThrottle++;

                  _dir = (_delta > 0 ? 'prev' : 'next');

                  // Reset throttle if direction changed.

                  if (_lastDir !== _dir) { _actionThrottle = 0; }

                  _lastDir = _dir;

                  // Regular scroll wheels trigger less events, so they don't need to be throttled. Trackpads trigger many events (inertia), so only trigger jump every three times to slow things down.

                  if (_actionThrottle < 6 || _actionThrottle % 3 === 0) { jump(_dir); }

                  _delta = 0;

                }, 50));

              // Disable mousewheel on window if event began in elem.

              $window.on('mousewheel.flipster wheel.flipster', function (e) {

                if (_wheelInside) {

                  e.preventDefault();

                  _wheelInside = false;

                }

              });

            }

          }

          function touchEvents(elem) {

            if (settings.touch) {

              var _startDragY = false,

                _touchJump = throttle(jump, 300),

                x, y, offsetY, offsetX;

              elem.on({

                'touchstart.flipster': function (e) {

                  e = e.originalEvent;

                  _startDrag = (e.touches ? e.touches[0].clientX : e.clientX);

                  _startDragY = (e.touches ? e.touches[0].clientY : e.clientY);

                  //e.preventDefault();

                },

                'touchmove.flipster': throttle(function (e) {

                  if (_startDrag !== false) {

                    e = e.originalEvent;

                    x = (e.touches ? e.touches[0].clientX : e.clientX);

                    y = (e.touches ? e.touches[0].clientY : e.clientY);

                    offsetY = y - _startDragY;

                    offsetX = x - _startDrag;

                    if (Math.abs(offsetY) < 100 && Math.abs(offsetX) >= 30) {

                      _touchJump((offsetX < 0 ? 'next' : 'prev'));

                      _startDrag = x;

                      e.preventDefault();

                    }

                  }

                }, 100),

                'touchend.flipster touchcancel.flipster ': function () { _startDrag = false; }

              });

            }

          }

          function init() {

            self.css('visibility', 'hidden');

            index();

            if (_items.length <= 1) {

              self.css('visibility', '');

              return;

            }

            self.addClass([

              classes.main,

              (transformSupport ? 'flipster--transform' : ' flipster--no-transform'),

              (settings.style ? 'flipster--' + settings.style : ''),

              (settings.click ? 'flipster--click' : '')

            ].join(' '));

            // Set the starting item

            if (settings.start) {

              // Find the middle item if start = center

              if (settings.start === 'center') {

                _currentIndex = Math.floor(_items.length / 2);

              } else {

                _currentIndex = settings.start;

              }

            }

            jump(_currentIndex);

            var images = self.find('img');

            if (images.length) {

              var imagesLoaded = 0;

              // Resize after all images have loaded.

              images.on('load', function () {

                imagesLoaded++;

                if (imagesLoaded >= images.length) { show(); }
              });          // Fallback to show Flipster while images load in case it takes a while.          setTimeout(show, 750);
            } else {
              show();

            }

            // Attach event bindings.

            $window.on('resize.flipster', throttle(resize, 400));
            if (settings.autoplay) { play(); }

            if (settings.pauseOnHover) {

              _container

                .on('mouseenter.flipster', pause)

                .on('mouseleave.flipster', function () {

                  if (_playing === -1) { play(); }

                });

            }

            keyboardEvents(self);

            wheelEvents(_container);

            touchEvents(_container);

          }

          // public methods

          methods = {

            jump: jump,

            next: function () { return jump('next'); },

            prev: function () { return jump('prev'); },

            play: play,

            pause: pause,

            index: index

          };

          self.data('methods', methods);

          // Initialize if flipster is not already active.

          if (!self.hasClass(classes.active)) { init(); }

        });

      };

    })(jQuery, window);

    var flipContainer = $('.flipster'),

      flipItemContainer = flipContainer.find('.flip-items'),

      flipItem = flipContainer.find('li');

    flipContainer.flipster({

      itemContainer: flipItemContainer,

      itemSelector: flipItem,

      loop: 2,

      start: 0,

      style: 'carousel-loop',
      spacing: -0.5,
      scrollwheel: false,
      //nav: 'after',
      buttons: false

    });

  </script>
  <script>
    let sliders = document.querySelectorAll(".slide");

    sliders.forEach((slide) => {

      slide.addEventListener("click", function () {

        removeClassActive();

        slide.classList.add("active");

      });

    });

    function removeClassActive() {

      sliders.forEach((slide) => {

        slide.classList.remove("active");

      });

    }



    $('.find-store-icon').on('click', function () {

      $('.search_top_main').addClass('active');

      $('#liveSearchInput').trigger('keyup');

    });

    $('.searchbar_input_after').on('click', function () {

      $('.search_top_main').removeClass('active');

    });

    function showStatusModal(type, title, message) {
        // 1. Grab the elements we need to change
        var $header = $('#modalHeaderBg');
        var $title = $('#statusModalLabel');
        var $body = $('#modalBodyText');
        var $button = $('#modalBtn');

        // 2. Clear out old Bootstrap color classes
        $header.removeClass('bg-success bg-danger');
        $button.removeClass('bg-success bg-danger');

        // 3. Apply colors and icons based on success or error
        if (type === 'success') {
            $header.addClass('bg-success');
            $button.addClass('bg-success');
            $title.html('<span class="material-symbols-outlined">check</span> ' + title);
        } else if (type === 'error') {
            $header.addClass('bg-danger');
            $button.addClass('bg-danger');
            $title.html('<span class="material-symbols-outlined">dangerous</span> ' + title);
        }

        // 4. Update the text content
        $body.text(message);

        // 5. Trigger the Bootstrap modal using jQuery
        var myModal = new bootstrap.Modal(document.getElementById('statusModal'));
        myModal.show();
    }

    // New letter submission 1 
    $('.newsletter-submit-btn1').on('click', function () {
      let email = $('.email1').val();
      let mobile = $('.mobile1').val();
      var defaultProuduct = $('.result-show-box1').html('');
      $.ajax({
        url: '{{ url('') }}/newsletter/subscribe',
        type: 'POST',
        data: { 
          email: email,
          mobile:mobile, 
          _token: $('input[name="_token"]').val()
        },
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        },
        success: function (res) {
          if(res.status=='success'){
            // $('.result-show-box1').html("<span style='color:green;font-size:16px'>" + res.message + "</span>");
            showStatusModal('success', 'Success', res.message)
          } else {
            showStatusModal('error', 'Error', res.message)
            ///$('.result-show-box1').html("<span style='color:red;font-size:16px'>" + res.message + "</span>");
          }
        },
        error: function (xhr, status, error) {
          // Handle failure here
          console.log("Status: " + status + ", Error: " + error);
          showStatusModal('error', 'Error', res.message)
          // $('.result-show-box1').html('Error: ' + error);
        }
      });
    });
    // New letter submission 1
    
    // New letter submission 2
    $('.newsletter-submit-btn2').on('click', function () {
      let email = $('.email2').val();
      $('.result-show-box2').html('');
      $.ajax({
        url: '{{ url('') }}/newsletter/subscribe',
        type: 'POST',
        data: { 
          email: email ,
          _token: $('input[name="_token"]').val()
        },
        headers: {
          'X-CSRF-TOKEN': $('input[name="_token"]').val()
        },
        success: function (res) {
          if(res.status=='success'){
            // $('.result-show-box1').html("<span style='color:green;font-size:16px'>" + res.message + "</span>");
            showStatusModal('success', 'Success', res.message)
          } else {
            showStatusModal('error', 'Error', res.message)
            ///$('.result-show-box1').html("<span style='color:red;font-size:16px'>" + res.message + "</span>");
          }
        },
        error: function (xhr, status, error) {
          // Handle failure here
          console.log("Status: " + status + ", Error: " + error);
          showStatusModal('error', 'Error', res.message)
          // $('.result-show-box1').html('Error: ' + error);
        }
      });
    });
    // New letter submission 2

    // search script
    $('#liveSearchInput').on('keyup', function () {

      let query = $(this).val();

      var defaultProuduct = $('.result-show-box').html();

      $.ajax({

        url: '{{ url('') }}/product-search',

        type: 'GET',

        data: { query: query },

        success: function (res) {

          $('.result-show-box').html(res.html);

        }

      });

      var viewAllHref = $('.search-view-all').attr('href') + '?q=' + query;

      $('.search-view-all').attr("href", viewAllHref);

    });

  </script>
  <script>
    const pairOrder = [

      [0, 8],   // card 1 & 9

      [1, 9],   // card 2 & 10

      [2, 10],  // card 3 & 11

      [3, 11],  // card 4 & 12

      [4, 12],  // card 5 & 13

      [5, 13],  // card 6 & 14

      [6, 14],  // card 7 & 15

      [7, 15],  // card 8 & 16

    ];

    const cards = document.querySelectorAll(".category-card");

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          pairOrder.forEach((pair, pairIndex) => {
            setTimeout(() => {
              pair.forEach(cardIndex => {
                cards[cardIndex].classList.add("show");
                cards[cardIndex].classList.remove(
                  "tw-translate-plus",
                  "tw-translate-minus"
                );

              });

            }, pairIndex * 250);

          });

          observer.disconnect();

        }

      });

    }, {

      threshold: 0.2

    });

    observer.observe(document.querySelector(".category-grid"));

    // swiper js-------------------------------------------------------

    const swiper = new Swiper(".showcase-slider", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      loop: true,
      slidesPerView: "auto",
      speed: 900,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },

      coverflowEffect: {
        rotate: 0,
        stretch: 20,
        depth: 155,
        modifier: 1,
        scale: 0.82,
        slideShadows: false,

      },

      pagination: {
        el: ".swiper-pagination",
        clickable: true,

      },

    });

  </script>
  <script>
    const slides = document.querySelectorAll(".collection .slider .slide");

    let current = 2;

    function updateSlider() {

      /* Remove old classes */
      slides.forEach(slide => {
        slide.classList.remove(
          "center",
          "left1",
          "left2",
          "right1",
          "right2"
        );

      });

      const total = slides.length;
      /* Add new classes */

      slides[current].classList.add("center");
      slides[(current - 1 + total) % total]
        .classList.add("left1");
      slides[(current - 2 + total) % total]
        .classList.add("left2");
      slides[(current + 1) % total]
        .classList.add("right1");
      slides[(current + 2) % total]
        .classList.add("right2");

    }

    /* Initial Load */

    updateSlider();
    /* Next Button */
    document.querySelector(".next")
      .addEventListener("click", () => {
        current++;
        if (current >= slides.length) {
          current = 0;
        }
        updateSlider();

      });

    /* Prev Button */

    document.querySelector(".prev")
      .addEventListener("click", () => {
        current--;
        if (current < 0) {
          current = slides.length - 1;
        }

        updateSlider();
      });

  </script>

  <!-- Success/Error Newsletter Message Modal -->
  <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header text-white" id="modalHeaderBg">
          <h5 class="modal-title" id="statusModalLabel" style="font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 92%;
    justify-content: center;"></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center py-4" id="modalBodyText">
          <!-- Dynamic message goes here -->
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn text-white" id="modalBtn" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Success/Error Newsletter Message Modal -->

</body>

</html>