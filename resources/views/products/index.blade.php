@extends('layouts.app')

@section('content')

    <div class="breadcrumb_main">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="breadcrumb_inner">
                        <ul>
                            <li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>

                            @if(!empty($category->name))
                                @if(!empty($subCategory->name))
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('category.show', $category->slug) }}">{{$category->name}}</a></li>
                                    @if(!empty($childCategory->name))
                                        <li class="breadcrumb-item"><a
                                                href="{{ route('category.show', [$category->slug, $subCategory->slug]) }}">{{$subCategory->name}}</a>
                                        </li>
                                        <li class="breadcrumb-item">{{$childCategory->name}}</li>
                                    @else
                                        <li class="breadcrumb-item">{{$subCategory->name}}</li>
                                    @endif
                                @else
                                    <li class="breadcrumb-item">{{$category->name}}</li>
                                @endif
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="product-counts">
                        <h1>{{ $showingCategoryName }}</h1>
                        <span class="total_design_number">
                            (
                                <span class="items_quantity">{{ $products->total() }}</span>
                                <span class="custom_designs">Designs</span>
                            )
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="collection_main">
        <div class="container">

            {{--<div class="main_filter_inner">
                <div class="btn_filter_animation">
                    <button type="button" class="sort-btn" id="sort_filter">
                        <img src="{{ asset('assets/front/image/sort.svg') }}" alt="img">
                        Sort
                    </button>
                    <button type="button" class="filter-btn" id="filters_filter">
                        <img src="{{ asset('assets/front/image/filter-icon.svg') }}" alt="img">
                        Filters
                    </button>
                        <form id="productFilterForm1" class="filter-form"
                            data-url="{{ route('category.show', $parentSlug, $childSlug, $subchildSlug) }}">
                            <input type="hidden" id="sortBy" name="sortBy" value="{{ request('sortBy') }}">

                            <div class="sort_filter_main" id="sort_filter_main">
                                <div class="sort_filter_main_bg"></div>
                                <div class="sort_filter_main_inner">
                                    <div class="close_btn_sort" id="close_btn_sort">
                                        <img src="{{ asset('assets/front/image/sort-close-icon.jpg') }}" alt="img">
                                    </div>
                                    <h5 class="title_txt">Sorting</h5>
                                    <div class="sort_inner">
                                        <ul>
                                            <!-- <li class="best-matches active"><a class="dropdown-box__anchor best-matches sortProduct" data-sort="best-matches"
                                                    href="javascript:void(0);">Best-Matches <span class="tick-iocn"></span></a></li> -->
                                            <li class="new-arrival"><a class="dropdown-box__anchor new-arrival sortProduct" data-sort="new-arrival"
                                                    href="javascript:void(0);">New Arrivals <span class="tick-iocn"></span></a></li>
                                            <li class="best-seller"><a class="dropdown-box__anchor best-seller sortProduct" data-sort="best-seller"
                                                    href="javascript:void(0);">Best Sellers <span class="tick-iocn"></span></a></li>
                                            <li class="low_high"><a class="dropdown-box__anchor price-low-to-high sortProduct" data-sort="low_high"
                                                    href="javascript:void(0);">Price (Low To High) <span class="tick-iocn"></span></a></li>
                                            <li class="high_low"><a class="dropdown-box__anchor price-high-to-low sortProduct" data-sort="high_low"
                                                    href="javascript:void(0);">Price (High to Low) <span class="tick-iocn"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="filters_filter_main" id="filters_filter_main">
                                <div class="filters_filter_main_bg"></div>
                                <div class="filters_filter_main_inner">
                                    <div class="close_btn_filter" id="close_btn_filter">
                                        <img src="{{ asset('assets/front/image/sort-close-icon.jpg') }}" alt="img">
                                    </div>
                                    <h5 class="title_txt">Filter By</h5>
                                    <div class="filter_left_inner">
                                        <div class="accordion accordion-flush" id="accordionFlushExample">

                                            @if(!empty($variants))
                                                @foreach($variants as $variant)
                                                    @php
                                                        $selected = request()->input('variants.' . $variant->id, []);
                                                    @endphp
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                                data-bs-target="#flush-collapse{{$variant?->id}}" aria-expanded="false"
                                                                aria-controls="flush-collapseOne">
                                                                {{ $variant?->label ?? ucwords(strtolower($variant->name)) }}
                                                            </button>
                                                        </h2>
                                                        <div id="flush-collapse{{$variant?->id}}" class="accordion-collapse collapse"
                                                            data-bs-parent="#accordionFlushExample">
                                                            <div class="accordion-body">
                                                                <div class="occasion_list">
                                                                    @if($variant->variant_values->isNotEmpty())
                                                                        <ul>
                                                                            @foreach ($variant->variant_values as $variant_value)
                                                                                <li>
                                                                                    <input type="checkbox" class="form-check-input"
                                                                                        name="variants[{{ $variant->id }}][]" value="{{ $variant_value->id }}"
                                                                                        {{ in_array($variant_value->id, $selected) ? 'checked' : '' }}>
                                                                                    {{ $variant_value->name }}
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                            @if(!empty($attributes))
                                                @foreach($attributes as $attribute)
                                                    @php
                                                        $selected = request()->input('attributes.' . $attribute->id, []);
                                                    @endphp
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                                data-bs-target="#flush-collapse-attribute{{$attribute?->id}}" aria-expanded="false"
                                                                aria-controls="flush-collapse-attribute{{$attribute?->id}}">
                                                                {{ $attribute?->label ?? ucwords(strtolower($attribute->name)) }}
                                                            </button>
                                                        </h2>
                                                        <div id="flush-collapse-attribute{{$attribute?->id}}" class="accordion-collapse collapse"
                                                            data-bs-parent="#accordionFlushExample">
                                                            <div class="accordion-body">
                                                                <div class="occasion_list">
                                                                    @if($attribute->attribute_values->isNotEmpty())
                                                                        <ul>
                                                                            @foreach ($attribute->attribute_values as $attribute_value)
                                                                                <li>
                                                                                    <input type="checkbox" class="form-check-input"
                                                                                        name="variants[{{ $variant->id }}][]" value="{{ $attribute_value->id }}"
                                                                                        {{ in_array($attribute_value->id, $selected) ? 'checked' : '' }}>
                                                                                    {{ $attribute_value->name }}
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseOne" aria-expanded="false"
                                                        aria-controls="flush-collapseOne">
                                                        Price
                                                    </button>
                                                </h2>
                                                <div id="flush-collapseOne" class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionFlushExample">
                                                    <div class="accordion-body">
                                                        <div class="occasion_list">

                                                            <div class="sort-dropdown price_filter_box">
                                                                <div id="price-slider"></div>
                                                                <div class="price-value"></div>
                                                                <a id="priceSlider--link"
                                                                    class="text-size--small text--bold text--center text--white text--decoration-off "
                                                                    href="javascript:void(0);">
                                                                    <span>Range : {{ $prices->min_price }}</span> - <span class="right-side">{{ $prices->max_price }}</span>
                                                                </a>
                                                            </div>

                                                            <!--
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
                                                            -->

                                                            <div class="multiple-pricing-filter-text">For multiple filter selection, use the
                                                                range input below</div>
                                                            <div class="price-filter-container">
                                                                <div class="price-min-container">
                                                                    <label class="sr-only" for="min-price">Min Price</label>
                                                                    <input type="text" class="price-input price-input-min" id="min-price"
                                                                        name="min_price" value="{{ request('min_price', $prices?->min_price) }}"
                                                                        placeholder="Min Val">
                                                                </div>
                                                                <span class="text-label">To</span>
                                                                <div class="price-max-container">
                                                                    <label class="sr-only" for="max-price">Max Price</label>
                                                                    <input type="text" class="price-input price-input-max" id="max-price"
                                                                        name="max_price" value="{{ request('max_price', $prices?->max_price) }}"
                                                                        placeholder="Max Val">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="filter_actions_btn">
                                                <button type="button" class="btn_add_to_cart mt-4"
                                                    onclick="window.location.href = '{{ route('category.show', $parentSlug, $childSlug, $subchildSlug) }}'">Clear
                                                    All</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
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
            </div>--}}


            <div class="inner_collection_sec">
                <div class="row" id="product-list">
                    @include('products.list')
                </div>
            </div>
        </div>
    </div>



@endsection

@push('stylesheet')
    <link href="https://cdn.jsdelivr.net/npm/nouislider@15.7.0/dist/nouislider.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        var productMinPrice = {{ $prices?->min_price ?? 0 }};
        var productMaxPrice = {{ $prices?->max_price ?? 0 }};
        var productListUrl = "{{ route('category.show', $parentSlug, $childSlug, $subchildSlug) }}";
    </script>
    <script src="https://cdn.jsdelivr.net/npm/nouislider@15.7.0/dist/nouislider.min.js"></script>
    <script src="{{ asset('assets/front/js/product_list.js') }}"></script>
@endpush