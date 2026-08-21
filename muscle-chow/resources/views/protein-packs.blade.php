@extends('includes.app')
@section('content')

<section class="aq-meal-banner sectionspacing "
    style="background: url('{{ asset('assets/img/banners/weekly-meal-plan.png') }}') center center / cover no-repeat;">
    <div class="aq-meal-banner-overlay"></div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-7">



                <h2 class="aq-meal-banner-title">
                    Protein Packs


                </h2>



            </div>

        </div>
    </div>

</section>



<section class="build-meal  sectionspacing" id="build-your-own-meal">
    <div class="container">

        <!-- Heading -->


        <div class="row">

            <!-- ================= Sidebar ================= -->
            <div class="col-xl-4 col-lg-4 mb-4">

                <div class="filter-item">
                    <div class="col">
                        <div class="aq-product-filter-select-wrap p-relative mb-30">
                            <label>Product Categories</label>

                            <div class="col ms-xl-auto w-100 p-3">
                                <div class="aqf-bundle-select aq-select w-100">
                                    <select class="w-100">
                                        <option>Choose an option</option>

                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="mc-price-filter">

                    <div class="mc-price-header d-flex justify-content-between align-items-center">
                        <p class="mc-price-title">Price Range</p>

                        <span class="mc-price-value" id="mcPriceValue">
                            $15 - $300
                        </span>
                    </div>

                    <div class="mc-range-box">

                        <div class="mc-range-track"></div>

                        <div
                            class="mc-range-progress"
                            id="mcRangeProgress"></div>

                        <input
                            type="range"
                            class="mc-range-input mc-range-min"
                            id="mcMinRange"
                            min="15"
                            max="300"
                            value="30"
                            step="1">

                        <input
                            type="range"
                            class="mc-range-input mc-range-max"
                            id="mcMaxRange"
                            min="15"
                            max="300"
                            value="200"
                            step="1">

                    </div>

                    <div class="mc-price-limits d-flex justify-content-between">
                        <span>$15</span>
                        <span>$300</span>
                    </div>

                </div>



            </div>

            <!-- ================= Products ================= -->
            <div class="col-xl-8 col-lg-8">
                <div class="d-flex justify-content-end mb-4">
                    <div class="col-auto ms-xl-auto">
                        <div class="aqf-bundle-select aq-select">
                            <select>
                                <option>Sort By</option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="row g-4">



                    <div class="col-xl-6 col-md-6">

                        <div class="product-card product-card1">
                            <a href="{{ route('protein-packs-detail') }}" class="d-block">
                                <div class="product-image">

                                    <img src="{{ url('assets/img/product/meal per day(1).png') }}" alt="">

                                </div>
                            </a>
                            <div class="product-content">

                                <div class="product-content2">
                                    <h6 class="aq-product-title">
                                        <a href="{{ route('protein-packs-detail') }}" class="text-decoration-none text-dark">
                                            Beef Steak 400Grams(Cooked Weight)
                                        </a>
                                    </h6>

                                    <p class="aq-product-price">$24.99</p>
                                </div>

                                <div class="button-group">
                                    <a href="{{ route('protein-packs-detail') }}" class="aq-select-options-btn">
                                        SELECT OPTIONS
                                    </a>
                                </div>

                            </div>


                        </div>


                    </div>
                  


<div class="col-xl-6 col-md-6">

                        <div class="product-card product-card1">
                            <a href="{{ route('protein-packs-detail') }}" class="d-block">
                                <div class="product-image">

                                    <img src="{{ url('assets/img/product/meal per day(1).png') }}" alt="">

                                </div>
                            </a>
                            <div class="product-content">

                                <div class="product-content2">
                                    <h6 class="aq-product-title">
                                        <a href="{{ route('protein-packs-detail') }}" class="text-decoration-none text-dark">
                                            Beef Steak 400Grams(Cooked Weight)
                                        </a>
                                    </h6>

                                    <p class="aq-product-price">$24.99</p>
                                </div>

                                <div class="button-group">
                                    <a href="{{ route('protein-packs-detail') }}" class="aq-select-options-btn">
                                        SELECT OPTIONS
                                    </a>
                                </div>

                            </div>


                        </div>


                    </div>
                  







                </div>

            </div>

        </div>



    </div>
</section>


@endsection