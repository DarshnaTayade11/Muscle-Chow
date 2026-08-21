@extends('includes.app')
@section('content')

<!-- product details area start -->
<div class="aq-product-details-thumbnails-style pt-60 pb-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 ">
                <div class="product-details-slider-wrap aq-sticky-on">
                    <div class="product-slider-main-wrap p-relative mb-10">
                        <div class="product-slider-main slider-for p-relative">
                            <div class="product-slider-for-img">
                                <a href="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" data-fancybox="product-detail-img">
                                    <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" alt="">
                                </a>
                            </div>
                            <div class="product-slider-for-img">
                                <a href="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" data-fancybox="product-detail-img">
                                    <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                                </a>
                            </div>
                            <div class="product-slider-for-img">
                                <a href="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" data-fancybox="product-detail-img">
                                    <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" alt="">
                                </a>
                            </div>
                            <div class="product-slider-for-img">
                                <a href="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" data-fancybox="product-detail-img">
                                    <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                                </a>
                            </div>
                            <div class="product-slider-for-img">
                                <a href="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" data-fancybox="product-detail-img">
                                    <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                                </a>
                            </div>

                        </div>
                        <div class="product-slider-arrow"></div>
                    </div>
                    <div class="product-slider-nav-2 slider-nav-2">
                        <div class="product-slider-nav-img">
                            <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" alt="">
                        </div>
                        <div class="product-slider-nav-img">
                            <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                        </div>
                        <div class="product-slider-nav-img">
                            <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}" alt="">
                        </div>
                        <div class="product-slider-nav-img">
                            <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                        </div>
                        <div class="product-slider-nav-img">
                            <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}" alt="">
                        </div>

                    </div>

                    <!-- product-action -->
                    <div class="aq-product-details-action-wrapper mt-30 mb-25">
                        <h4 class="aq-product-details-title-sm mb-15">
                            Quantity
                        </h4>
                        <div class="aq-product-details-action-item-wrapper d-sm-flex align-items-center">
                            <div class="aq-product-details-quantity">
                                <div class="aq-product-quantity mb-10 mr-10">
                                    <span class="aq-cart-minus">
                                        <svg width="11" height="2" viewBox="0 0 11 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 1H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <input class="aq-cart-input" type="text" value="1">
                                    <span class="aq-cart-plus">
                                        <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 6H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M5.5 10.5V1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div class="aq-product-details-add-to-cart d-flex align-items-center mb-10 w-100">
                                <div class="aq-product-details-add-to-cart-btn w-100">
                                    <!-- <button class="aq-btn-black btn-square w-100">Add To Cart</button> -->
                                     <button
                                type="button"
                                class="aq-btn-black btn-square w-100"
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
            <div class="col-lg-7 ">
                <div class="aq-product-details-wrap pt-25 ml-30">
                    
                    <h3 class="aq-product-details-title mb-10">Beef Mince with Basmati Rice and Mixed Vegetables  </h3> 

                    <!-- inventory details  -->
                    <div class="tp-product-details-inventory">
                        <div class="aq-product-details-rating-wrapper d-flex align-items-center">
                            <div class="aq-product-details-rating-box d-flex align-items-center mb-15">
                                <div class="aq-product-details-rating">
                                    <span>
                                        <i class="fa fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fa fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fa fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fa fa-star-half-o"></i>
                                    </span>
                                    <span>
                                        <i class="fa fa-star-o"></i>
                                    </span>
                                    <span class="avarage">4.75</span>
                                </div>
                                <div class="aq-product-details-reviews">
                                    <span>( 1 review )</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- price info  -->
                   <div class="aq-product-details-price-wrap mb-20">
    <ins>
        <span class="aq-product-details-price new-price">$15.99</span>
    </ins>

    <del>
        <span class="aq-product-details-price old-price">$15.99</span>
    </del>

    <span class="aq-discount-badge">25% off</span>
</div>

                    <p class="mb-25"> 150 G BEEF MINCE, 150 G BASMATI RICE, 80 G MIXED VEGETABLES
                        Premium Beef mince cooked with Caramelized onion, garlic, spices and Gluten free soy sauce, served with steamed Basmati Rice and mixed vegetables. Rich in Protein, Iron and Carbohydrates.<br>
                        CONTAINS  SOY <br>
                        While meals are prepared in the kitchen complete care is taken, as this meal was made in the kitchen also handling egg, nuts, sesame and soy.
                        HEATING INSTRUCTIONS – This meal is packed in special recycled plastic. You can, heat it in the microwave by simply peeling the lid film and microwave for 2-3 mins.
                        STORAGE INSTRUCTIONS – Keep refrigerated at 1-4 degrees.</p>

                    <div class="portion-section mb-30">
                        <div class="aq-product-details-size d-flex justify-content-between">
                            <h4 class="aq-product-details-title-sm mb-15"><label>Portion Size</label></h4>
                        </div>
                        <div class="portion-options">

                            <input type="radio" name="portion" id="small" checked>
                            <label for="small" class="portion-card">
                                <span class="size">Small</span>
                                <span class="weight">250g</span>
                                <span class="price discount">-$2.00</span>
                            </label>

                            <input type="radio" name="portion" id="regular">
                            <label for="regular" class="portion-card">
                                <span class="size">Regular</span>
                                <span class="weight">380g</span>
                                <span class="price">-</span>
                            </label>

                            <input type="radio" name="portion" id="large">
                            <label for="large" class="portion-card">
                                <span class="size">Large</span>
                                <span class="weight">500g</span>
                                <span class="price">+$2.50</span>
                            </label>

                        </div>
                    </div>

                    <div class="spice-section mb-30">
                        <div class="aq-product-details-size d-flex justify-content-between">
                            <h4 class="aq-product-details-title-sm mb-15"><label>Spice Level</label></h4>
                        </div>

                        <div class="spice-options">

                            <input type="radio" name="spice" id="mild" checked>
                            <label for="mild" class="spice-card">
                                � Mild
                            </label>

                            <input type="radio" name="spice" id="medium">
                            <label for="medium" class="spice-card">
                                🌶️ Medium
                            </label>

                            <input type="radio" name="spice" id="hot">
                            <label for="hot" class="spice-card">
                                🌶️ Hot
                            </label>

                            <input type="radio" name="spice" id="fiery">
                            <label for="fiery" class="spice-card">
                                🌶️ � Fiery
                            </label>

                        </div>
                    </div>

                    <div class="allergen-section mb-30">
                        <div class="aq-product-details-size d-flex justify-content-between">
                            <h4 class="aq-product-details-title-sm mb-15"><label>Allergens</label></h4>
                        </div>

                        <div class="allergen-options">
                            <input type="checkbox" id="soy">
                            <label for="soy" class="allergen-card">
                                <span class="icon">⚠</span> Soy
                            </label>

                            <input type="checkbox" id="gluten">
                            <label for="gluten" class="allergen-card">
                                <span class="icon">⚠</span> Gluten Free
                            </label>

                            <input type="checkbox" id="dairy">
                            <label for="dairy" class="allergen-card">
                                <span class="icon">⚠</span> Dairy Free
                            </label>

                            <input type="checkbox" id="egg">
                            <label for="egg" class="allergen-card">
                                <span class="icon">⚠</span> Egg
                            </label>

                            <input type="checkbox" id="sesame">
                            <label for="sesame" class="allergen-card">
                                <span class="icon">⚠</span> Sesame
                            </label>

                            <input type="checkbox" id="nuts">
                            <label for="nuts" class="allergen-card">
                                <span class="icon">⚠</span> Nuts
                            </label>

                        </div>
                    </div>

                    <div class="nutrition-card">

                        <div class="nutrition-header">
                            <h5>Nutrition Per Serving</h5>

                            <div class="nutrition-calories">
                                <span class="calories">520</span>
                                <span>kcal</span>
                            </div>
                        </div>

                        <div class="nutrition-boxes">

                            <div class="nutrition-box">
                                <h3 class="protein-color">38g</h3>
                                <p>Protein</p>
                            </div>

                            <div class="nutrition-box">
                                <h3 class="carbs-color">52g</h3>
                                <p>Carbs</p>
                            </div>

                            <div class="nutrition-box">
                                <h3 class="fat-color">18g</h3>
                                <p>Fat</p>
                            </div>

                        </div>

                        <!-- Protein -->
                        <div class="nutrition-item">
                            <div class="nutrition-label ">
                                <span>Protein</span>
                                <span>38g</span>
                            </div>

                            <progress class="progress protein" value="38" max="100"></progress>
                        </div>

                        <!-- Carbs -->
                        <div class="nutrition-item">
                            <div class="nutrition-label">
                                <span>Carbs</span>
                                <span>52g</span>
                            </div>

                            <progress class="progress carbs" value="52" max="100"></progress>
                        </div>

                        <!-- Fat -->
                        <div class="nutrition-item">
                            <div class="nutrition-label mb-0">
                                <span>Fat</span>
                                <span>18g</span>
                            </div>

                            <progress class="progress fat" value="18" max="100"></progress>
                        </div>

                    </div>



                </div>
            </div>
        </div>
    </div>
</div>
<!-- product details area end -->


<!-- Content -->
<div class="product-details-tab ">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="product-details-tab-nav">
                    <nav>
                        <div class="product-details-nav nav nav-tab justify-content-center p-relative" id="navPresentationTab" role="tablist">
                            <button class="nav-links active" id="nav-description-tab" data-bs-toggle="tab" data-bs-target="#nav-description" type="button" role="tab" aria-controls="nav-description" aria-selected="true">Description</button>
                            <button class="nav-links" id="nav-addInfo-tab" data-bs-toggle="tab" data-bs-target="#nav-addInfo" type="button" role="tab" aria-controls="nav-addInfo" aria-selected="false">Heating</button>
                            <button class="nav-links" id="nav-review-tab" data-bs-toggle="tab" data-bs-target="#nav-review" type="button" role="tab" aria-controls="nav-review" aria-selected="false">Storage</button>
                            <button class="nav-links" id="nav-question-tab" data-bs-toggle="tab" data-bs-target="#nav-question" type="button" role="tab" aria-controls="nav-question" aria-selected="false">Delivery</button>
                            <!-- <button class="nav-links" id="nav-faq-tab" data-bs-toggle="tab" data-bs-target="#nav-faq" type="button" role="tab" aria-controls="nav-faq" aria-selected="false">Faq</button> -->
                        </div>
                    </nav>
                    <div class="tab-content" id="navPresentationTabContent">
                        <div class="tab-pane fade show active" id="nav-description" role="tabpanel" aria-labelledby="nav-description-tab" tabindex="0">
                            <div class="product-details-tab-item">
							<div class="row justify-content-center mt-40">
                                    <div class="col-lg-11">

                                        <p class="text-center desc-text">
                                            Our Standard Meal plans cover all the basics.You get your essential proteins,
                                            carbohydrates and vegetables. But these meals are low in sodium, low in oil
                                            and have no added sugar or sweeteners. Perfect for the clean eater.
                                        </p>

                                        <p class="text-center fw-semibold mb-3">
                                            You will get 1st Set of 4 meals from the picture above plus 1 white fish
                                        </p>

                                        <p class="text-center text-muted mb-4">
                                            Two delivery options are not available:
                                        </p>

                                        <ul class="delivery-list1 text-center">
                                            <li>
                                                Complete 6 Meal Pack Delivered At Once. You may contact us if you wish to
                                                schedule a different delivery date.
                                            </li>

                                            <li>
                                                No Split Delivery for this plan
                                            </li>
                                        </ul>

                                        <p class="text-center holiday-text">
                                            *No deliveries on Public Holidays*
                                        </p>

                                        <p class="text-center fw-semibold mb-3">
                                            All meals come with a small portion of vegetables
                                        </p>

                                        <p class="text-center text-muted">
                                            Subscription should continue for a minimum 8 weeks, cancellation fees may
                                            apply if subscription cancelled before 8 weeks or minimum 8 transactions.
                                        </p>

                                    </div>
                                </div>
							</div>
                        </div>
                        <div class="tab-pane fade" id="nav-addInfo" role="tabpanel" aria-labelledby="nav-addInfo-tab" tabindex="0">
                          <div class="product-details-tab-item">
                                <div class="product-details-additional-info">
                                    <!-- <div class="row">
                                        <div class="col-xl-12">
                                            <h4 class="product-details-additional-info-title">Additional information</h4>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>Brand</td>
                                                        <td>Sulwhasoo</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Color</td>
                                                        <td>Orange, Dark, Pink</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Use for</td>
                                                        <td>Whole Body</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Product Dimensions</td>
                                                        <td>2.04 x 2.66 x 5.4 inches; 1.7 Ounces</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Item Volume</td>
                                                        <td>50 Milliliters</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Item Form</td>
                                                        <td>Cream</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Country of Origin</td>
                                                        <td>USA</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div> 
                                    </div> --> <div>
                    <div class="mxmeal-info-list">
                        <article class="mxmeal-info-card mxmeal-info-card--heating">
                            <div class="mxmeal-info-icon">🥤</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Microwave</h3>
                                <p class="mxmeal-info-text">Peel back the lid film slightly and microwave on high for 2–3 minutes. Let stand for 1 minute before eating.</p>
                            </div>
                        </article>
                        <article class="mxmeal-info-card mxmeal-info-card--heating">
                            <div class="mxmeal-info-icon">♨️</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Oven</h3>
                                <p class="mxmeal-info-text">Transfer to an oven-safe dish. Cover with foil and bake at 180°C for 15–20 minutes or until heated through.</p>
                            </div>
                        </article>
                    </div>
                    <p class="mxmeal-note">This meal is packed in special recycled plastic. Please do not place the original container in the oven.</p>
                </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-review" role="tabpanel" aria-labelledby="nav-review-tab" tabindex="0">
                            <div class="product-details-tab-item">
                                <div class="product-details-review-wrapper">
                                    <div ">
                    <div class="mxmeal-info-list">
                        <article class="mxmeal-info-card mxmeal-info-card--storage">
                            <div class="mxmeal-info-icon">❄️</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Refrigerate</h3>
                                <p class="mxmeal-info-text">Keep refrigerated at 1–4°C. Consume within 4–5 days of delivery.</p>
                            </div>
                        </article>
                        <article class="mxmeal-info-card mxmeal-info-card--storage">
                            <div class="mxmeal-info-icon">🧊</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Freezing</h3>
                                <p class="mxmeal-info-text">Not recommended unless stated on the label. Freezing may affect texture and flavour.</p>
                            </div>
                        </article>
                    </div>
                </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-question" role="tabpanel" aria-labelledby="nav-question-tab" tabindex="0">
                            <div class="product-details-tab-item">

                             <div class="mxmeal-info-list">
                        <article class="mxmeal-info-card mxmeal-info-card--delivery">
                            <div class="mxmeal-info-icon">🚚</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Delivery Schedule</h3>
                                <p class="mxmeal-info-text">We deliver Tuesday to Friday. Orders placed before Sunday midnight are delivered the following week. No deliveries on public holidays.</p>
                            </div>
                        </article>
                        <article class="mxmeal-info-card mxmeal-info-card--delivery">
                            <div class="mxmeal-info-icon">🏪</div>
                            <div class="mxmeal-info-copy">
                                <h3 class="mxmeal-info-title">Pick Up</h3>
                                <p class="mxmeal-info-text">Available from our Eden Terrace store. 6 Charlotte Street, Eden Terrace. Pick-up times: Mon–Fri 9am–5pm.</p>
                            </div>
                        </article>
                    </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>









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
    <div class="container">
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

















<section class="faq-section sectionspacing custom-faq">
    <div class="container ">

        <h2 class="faq-title mb-4 fortiltsize">Delivery</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-delivery">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-1"
                            data-bs-parent="#faqAccordion-delivery"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            How much is delivery?
                        </button>
                    </h2>

                    <div id="delivery-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-2"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            Do you deliver to my suburb?
                        </button>
                    </h2>

                    <div id="delivery-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-3"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            What should I expect for my delivery?
                        </button>
                    </h2>

                    <div id="delivery-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#delivery-faq-4"
                            data-bs-parent="#faqAccordion-delivery">

                            <span class="icon">+</span>
                            I live in an apartment building - what do I need to know?
                        </button>
                    </h2>

                    <div id="delivery-faq-4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>





<section class="faq-section sectionspacing custom-faq">
    <div class="container">

        <h2 class="faq-title mb-4 fortiltsize">How it works</h2>

        <div class="faq-box forremoveborder">

            <div class="accordion" id="faqAccordion-how-it-works">

                <!-- FAQ 1 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-1"
                            data-bs-parent="#faqAccordion-how-it-works"
                            aria-expanded="false">

                            <span class="icon">+</span>
                            When do I need to order by?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-1" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-2"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Do I need to sign up to a contract or commit to a weekly order?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes. All meals are freshly prepared and delivered chilled.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-3"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I repeat my order automatically?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>

                <div class="accordion-item changweight ">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-4"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            What do I do with the delivery packaging?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-5"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I use my NDIS Package?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-5" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
                <div class="accordion-item changweight">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#how-it-works-faq-6"
                            data-bs-parent="#faqAccordion-how-it-works">

                            <span class="icon">+</span>
                            Can I use my Home Care Package to purchase meals?
                        </button>
                    </h2>

                    <div id="how-it-works-faq-6" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Your order will be left in a safe place if requested.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>





@endsection