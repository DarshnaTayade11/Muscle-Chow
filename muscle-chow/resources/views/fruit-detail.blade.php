@extends('includes.app')

@section('content')

<section class="aa-seven-day-section">
    <div class="container-fluid aa-seven-day-container">
        <div class="row align-items-start aa-seven-day-row">

            <div class="col-lg-5">
                <div class="aa-seven-day-image-box">
                    <img
                        src="{{ asset('assets/img/product/fruit.jpg') }}"
                        alt="Prepared Vegetables"
                        class="aa-seven-day-image">
                </div>
            </div>

            <div class="col-lg-7 ">
                <div class="aa-seven-day-content">

                    <h2 class="aa-seven-day-title">
                        Fresh Fruit Box
                    </h2>

                    <p class="aa-seven-day-price">
                        $0.00
                    </p>

                    <div class="aa-seven-day-description">
                        <p>

                            Get a top up of Essential fresh fruit and vegetables for reliable price.
                            15 plus Pieces per box and 4 to 6 verities.
                            Each box can contain any of the following:
                            Bananas, Apples, Pears or Peaches, Oranges or Mandarins, Green Kiwifruit or Gold Kiwifruit and Persimmons, avocados.
                            * items may vary due to supply and season.
                        </p>

                        <div class="purchase-bottom">

                            <div class="qty-box">
                                <button type="button" id="cartMinus">−</button>
                                <input type="text" id="cartQty" value="1" readonly>
                                <button type="button" id="cartPlus">+</button>
                            </div>
                            <!-- <button class="purchase-btn">
                            ADD TO CART
                        </button> -->

                            <button
                                type="button"
                                class="purchase-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#cartModal">
                                ADD TO CART
                            </button>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<div class="aqf-seller-area  fix sectionspacing">
    <div class="container">
        <div class="aqf-collection-top mb-40">
            <div class="row align-items-end">
                <div class="aqf-collection-title-box text-center text-md-start mb-15">
                    <h4 class="aq-section-title ff-satoshi-med fs-38 mb-0 text-center">Releted Product</h4>
                </div>
            </div>

        </div>
    </div>

      <div class="aq-product-slide-wrap p-relative">

            <div class="swiper aq-product-active">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <!-- <div class="aq-product-badge">
                                    <span class="clr-sale">.</span>
                                </div> -->
                                <div class="aq-product-badge">
                                    <span class="clr-sale"></span>
                                </div>
                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Curried Sausages.jpg') }}"
                                        class="img-fluid"
                                        alt="Curried Sausages">
                                </a>
                            </div>
                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">

                                    <div class="meal-nutrition">
                                        Cals: 621 |
                                        P: 22.5g |
                                        C: 48.6g |<br>
                                        F: 36g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $13.50
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Curried Sausages</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>



                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">

                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>
                                <!--   <div class="aq-product-badge">
                                    <span class="clr-hot">Frozen</span>
                                </div> -->

                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                                        class="img-fluid"
                                        alt="Asian Stir Fried Rice">
                                </a>
                            </div>

                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 432 | P: 26.8g | C: 41.0g |<br>
                                        F: 16.7g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $13.00
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Asian Stir Fried Rice</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn  w-100">
                                        Buy now
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <!-- <div class="aq-product-badge">
                                    <span class="clr-new">Fresh</span>
                                </div> -->
                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>
                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                                        class="img-fluid"
                                        alt="Roast Pork">
                                </a>
                            </div>
                            <div class="aq-product-content ">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 418 | P: 40.9g | C: 24.6g |<br>
                                        F: 15.2g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $14.00
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Honey Mustard Roast Pork</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                                <div class="aq-product-badge">
                                    <span class="clr-hot"></span>
                                </div>

                                <a href="{{ url('/product-detail') }}">
                                    <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                                        class="img-fluid"
                                        alt="Barramundi">
                                </a>
                            </div>
                            <div class="aq-product-content">
                                <div class="aq-product-ratting forspacing">
                                    <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="Star">
                                    <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="Star">
                                </div>
                                <div class="forspacing">
                                    <div class="meal-nutrition">
                                        Cals: 485 | P: 30.4g | C: 39.6g |<br>
                                        F:22.2g
                                    </div>

                                    <!-- Price -->
                                    <div class="meal-price">
                                        $14.50
                                    </div>

                                    <!-- Product Name -->
                                    <h4 class="aq-product-title text-start">
                                        <a href="{{ url('/product-detail') }}">Yellow Fish Curry - Barramundi</a>
                                    </h4>
                                    <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                                        Buy now
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
</div>
</div>
</div>
@endsection