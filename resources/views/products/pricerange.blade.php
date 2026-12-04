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
                        <h1>{{ 'Price Range : 1 To '.$pricerange }}</h1>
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

            <div class="inner_collection_sec">
                <div class="row" id="product-list">
                    @include('products.list')

                    @if(0 && $products->hasPages())
                        <div class="pagignation-box mt-5 mb-5">
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link"><i
                                                class="fa-solid fa-angle-left"></i></span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}"><i
                                                class="fa-solid fa-angle-left"></i></a></li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($products->links()->elements[0] as $page => $url)
                                    <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($products->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}"><i
                                                class="fa-solid fa-angle-right"></i></a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link"><i
                                                class="fa-solid fa-angle-right"></i></span></li>
                                @endif
                            </ul>
                        </div>
                    @endif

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
        var productMinPrice = 0;
        var productMaxPrice = $pricerange;
        var productListUrl = "{{ route('home.pricerange', $pricerange ) }}";
    </script>
    <script src="https://cdn.jsdelivr.net/npm/nouislider@15.7.0/dist/nouislider.min.js"></script>
    <script src="{{ asset('assets/front/js/product_list.js') }}"></script>
@endpush