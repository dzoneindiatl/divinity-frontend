<!-- NAVIGATION------------------------------------------ -->
<!-- new code -->
 <!-- NAVIGATION -->
    <nav class="main-nav" id="mainNav">
      <div class="main_logo_icon-sticy"> <a href="{{ route('home.index') }}"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""> </a></div>
      <ul class="nav-links"> <!-- HOME -->
        <li class="nav-item"> <a href="{{ route('home.index') }}">Home</a> </li> <!-- COLLECTIONS -->
        @if(!empty($all_categories))
            @foreach ($all_categories as $category)
                @php
                    $subcategories = $category->subcategories;
                @endphp
                @if($category->style_type == 1)
                    <li class="nav-item mega-parent"> <a href="javascript:void(0);"> {{ $category->name }} <span class="material-symbols-outlined">
                        keyboard_arrow_down </span> </a> <!-- MEGA MENU -->
                    @if ($subcategories->isNotEmpty())
                    <div class="mega-menu"> <!-- INNER CONTAINER -->
                      <div class="mega-menu-container"> <!-- 4 COLUMN LAYOUT -->
                        <div class="four-column-layout"> <!-- COLUMN -->
                          @foreach ($subcategories->chunk(5) as $chunk)
                            @foreach ($chunk as $sub) 
                            <div class="mega-column">
                              <h4><a href="{{ route('category.show', [$category->slug, $sub->slug]) }}">{{ $sub->name }}</a></h4>
                                @php
                                  $childcategories = $sub->subcategories;
                                @endphp
                                @foreach ($childcategories as $child)
                                <a href="{{ route('category.show', [$category->slug, $sub->slug, $child->slug]) }}">{{ $child->name }}</a> 
                                @endforeach
                                </div> <!-- COLUMN -->
                            @endforeach
                          @endforeach
                          <div class="mega-featured"> <img
                              src="{{ $category->image ?? asset('assets/front/image/pro_img2.jpeg') }}"
                              alt="mega-featured"></div>
                          </div>
                      </div>
                    </div>
                    @endif
                  </li>
                  @elseif($category->style_type == 2)
                      <li class="nav-item mega-parent"> <a href="javascript:void(0);"> {{ $category->name }} <span class="material-symbols-outlined">
                          keyboard_arrow_down </span> </a> <!-- MEGA MENU -->
                      <div class="mega-menu">
                        <div class="mega-menu-container">
                          <div class="menu-card-grid"> <!-- CARD 1 -->
                            @foreach ($subcategories->chunk(4) as $chunk)
                            <div class="menu-card-image-parent">
                              <div class="menu-card-image">
                                @foreach ($chunk as $sub) 
                                <a href="{{ route('category.show', [$category->slug, $sub->slug]) }}" style="position: relative; z-index: 1;"> <img
                                  src="{{ $sub->image ?? 'https://images.unsplash.com/photo-1721206625396-708fa98dff27?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' }}" 
                                  alt="Jewellery Model">
                                </a>
                                @endforeach
                                </div>
                              <h3>{{ $sub->name }}</h3>
                            </div> <!-- CARD 2 -->
                            @endforeach
                          </div>
                      </div>
                     
                    </div>
                    </li>
                  @elseif($category->style_type == 3)
                    <li class="nav-item simple-parent"> <a href="javascript:void(0);"> {{ @$category->name }} <span class="material-symbols-outlined">
                          keyboard_arrow_down </span></a>
                      <div class="simple-menu">
                        <div class="simple-column">
                          @foreach ($subcategories as $sub) 
                          <a href="{{ route('category.show', [$category->slug, $sub->slug]) }}">{{ @$sub->name }}</a> 
                          @endforeach
                        </div>
                      </div>
                    </li>
                  @elseif($category->style_type == 4)
                    <li class="nav-item mega-parent"> <a href="javascript:void(0);"> {{ @$category->name }} <span class="material-symbols-outlined"> keyboard_arrow_down
                      </span></a> <!-- MEGA MENU -->
                      <div class="mega-menu">
                        <div class="mega-menu-container">
                          <div class="menu-list-grid"> <!-- CARD 1 -->
                            @if(!empty($subcategories))
                              @foreach ($subcategories->chunk(4) as $chunk)
                                @foreach ($chunk as $sub)
                                <div class="menu-list-block">
                                  <a href="{{ route('category.show', [$category->slug, $sub->slug]) }}">
                                    <span class="image">
                                      <img src="{{ @$sub->image ?? 'https://images.unsplash.com/photo-1721206625396-708fa98dff27?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' }}" alt="{{ @$sub->name }}">
                                    </span>
                                    {{ @$sub->name }}
                                  </a>
                                </div> <!-- CARD 1 -->
                                @endforeach
                              @endforeach
                            @endif
                          </div>
                        </div>
                      </div>
                    </li>
                  @else 
                      <li class="nav-item">
                          <a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                              {{ @$category->name }}
                          </a>
                      </li>
                  @endif     
                @endforeach
            @endif
            <li class="nav-item simple-parent"> 
              <a href="javascript:void(0);"> Collections
                <span class="material-symbols-outlined">keyboard_arrow_down </span>
              </a>
              <div class="simple-menu">
                <div class="simple-column">
                  @if(!empty($all_collections))
                    @foreach ($all_collections as $collection) 
                      @if($collection->style_type == 2)
                        <li class="nav-item mega-parent"> <a href="javascript:void(0);"> {{ $collection->name }} <span class="material-symbols-outlined">
                            keyboard_arrow_down </span> </a> <!-- MEGA MENU -->
                        <div class="mega-menu">
                          <div class="mega-menu-container">
                            <div class="menu-card-grid"> <!-- CARD 1 -->
                              @foreach ($collection as $sub)
                              <div class="menu-card-image-parent">
                                <div class="menu-card-image">
                                  <a href="{{ route('category.show', [$sub->slug]) }}" style="position: relative; z-index: 1;"> <img
                                    src="{{ $sub->image ?? 'https://images.unsplash.com/photo-1721206625396-708fa98dff27?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' }}" 
                                    alt="Jewellery Model">
                                  </a>
                                  </div>
                                <h3>{{ $sub->name }}</h3>
                              </div> <!-- CARD 2 -->
                              @endforeach
                            </div>
                        </div>
                      
                      </div>
                      </li>
                      @elseif($collection->style_type == 3)
                        <li class="nav-item simple-parent"> <a href="javascript:void(0);"> {{ @$collection->name }} <span class="material-symbols-outlined">
                              keyboard_arrow_down </span></a>
                          <div class="simple-menu">
                            <div class="simple-column">
                              @foreach ($collection as $sub) 
                              <a href="{{ route('category.show', [$sub->slug]) }}">{{ @$sub->name }}</a> 
                              @endforeach
                            </div>
                          </div>
                        </li>
                      @elseif($collection->style_type == 4)
                      <li class="nav-item mega-parent"> <a href="javascript:void(0);"> {{ @$collection->name }} <span class="material-symbols-outlined"> keyboard_arrow_down
                        </span></a> <!-- MEGA MENU -->
                        <div class="mega-menu">
                          <div class="mega-menu-container">
                            <div class="menu-list-grid"> <!-- CARD 1 -->
                              @if(!empty($collection))
                                @foreach ($collection as $sub)
                                <div class="menu-list-block">
                                  <a href="{{ route('category.show', [$sub->slug]) }}">
                                    <span class="image">
                                      <img src="{{ @$sub->image ?? 'https://images.unsplash.com/photo-1721206625396-708fa98dff27?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' }}" alt="{{ @$sub->name }}">
                                    </span>
                                    {{ @$sub->name }}
                                  </a>
                                </div> <!-- CARD 1 -->
                                @endforeach
                              @endif
                            </div>
                          </div>
                        </div>
                      </li>
                      @else 
                          <li class="nav-item">
                              <a href="{{ route('category.show', $collection->slug) }}" class="menu_item_main">
                                  {{ @$collection->name }}
                              </a>
                          </li>
                      @endif 
                    @endforeach
                  @endif  
                </div>
              </div>
            </li>
        </ul>
    </nav>