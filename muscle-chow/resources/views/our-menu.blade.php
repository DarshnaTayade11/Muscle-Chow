@extends('includes.app')
@section('content')

<section class="hero-banner">
   <img src="{{ asset('assets/img/banners/about-banner.png') }}" alt="Banner" class="hero-img">
   <div class="hero-overlay"></div>

</section>

<div class="container sectionspacing">


   <div class="aqf-categories-area pt-30 pb-30">
      <div class="container ">
         <div class="row">
            <div class="col-xl-12">


               <div class="swiper aqf-categories-active">
                  <div class="swiper-wrapper">

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Chicken Pesto Pasta</span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Cheese-crusted keto omelet

                              </span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span> Falafel

                              </span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Beef Stroganoff & Basmati Rice



                              </span>
                           </a>
                        </div>
                     </div>
                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Chicken Pesto Pasta</span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Cheese-crusted keto omelet

                              </span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Falafel

                              </span>
                           </a>
                        </div>
                     </div>

                     <div class="swiper-slide">
                        <div class="aqf-categories-item text-center">
                           <a href="#">
                              <div class="aqf-categories-img">
                                 <img src="{{ asset('assets/img/product/meal2.jpg') }}" alt="">
                              </div>
                              <span>Beef Stroganoff & Basmati Rice



                              </span>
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


<!-- aq product area start -->
<div class="aq-product-area sectionspacing">
   <div class="container">
      <div class="row">
         <div class="col-xl-12">
            <div class="aq-product-wrap">
               <div class="row">
                  <div class="col-xl-12">
                     <div class="aq-product-sidebar-top ">

                        <div class="row mb-3">
                           <div class="col-md-6">
                              <span class="filter-label">Filter:</span>
                           </div>
                           <div class="col-md-6 text-md-end">
                              <span class="sort-label">Sort By:</span>
                           </div>
                        </div>

                        <div class="row row-cols-xl-6 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-1">
                           <div class="col">
                              <div class="aq-product-filter-select-wrap p-relative mb-30">
                                 <div class="aq-product-filter-select">
                                    Meal Preferences
                                    <span>
                                       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="8" viewBox="0 0 10 6" fill="none">
                                          <path d="M0.600098 0.599609L4.6001 4.59961L8.6001 0.599609" stroke="currentcolor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                       </svg>
                                    </span>
                                 </div>
                                 <div class="aq-product-filter-select-content">
                                    <h4 class="aq-product-filter-select-title">Meal Preferences</h4>
                                    <div class="aq-product-sidebar-widget-checkbox">
                                       <ul class="filter-items filter-checkbox">
                                          <li class="filter-item checkbox">
                                             <input id="on_sale2" type="checkbox">
                                             <label for="on_sale2">Veg</label>
                                          </li>
                                          <li class="filter-item checkbox">
                                             <input id="in_stock2" type="checkbox">
                                             <label for="in_stock2">Non Veg</label>
                                          </li>

                                       </ul><!-- .filter-items -->
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col">
                              <div class="aq-product-filter-select-wrap p-relative mb-30">
                                 <div class="aq-product-filter-select">
                                    Product Sizes
                                    <span>
                                       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="8" viewBox="0 0 10 6" fill="none">
                                          <path d="M0.600098 0.599609L4.6001 4.59961L8.6001 0.599609" stroke="currentcolor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                       </svg>
                                    </span>
                                 </div>
                                 <div class="aq-product-filter-select-content">
                                    <h4 class="aq-product-filter-select-title">Sizes</h4>
                                    <div class="aq-product-sidebar-widget-checkbox">
                                       <ul class="filter-items filter-checkbox">
                                          <li class="filter-item checkbox">
                                             <input id="s" type="checkbox">
                                             <label for="s">S</label>
                                          </li>
                                          <li class="filter-item checkbox">
                                             <input id="m" type="checkbox">
                                             <label for="m">M</label>
                                          </li>
                                          <li class="filter-item checkbox">
                                             <input id="l" type="checkbox">
                                             <label for="l">L</label>
                                          </li>

                                       </ul><!-- .filter-items -->
                                    </div>
                                 </div>

                              </div>
                           </div>
                           <div class="col">
                              <div class="aq-product-filter-select-wrap p-relative mb-30">
                                 <div class="aq-product-filter-select">
                                    Price
                                    <span>
                                       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="8" viewBox="0 0 10 6" fill="none">
                                          <path d="M0.600098 0.599609L4.6001 4.59961L8.6001 0.599609" stroke="currentcolor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                       </svg>
                                    </span>
                                 </div>
                                 <div class="aq-product-filter-select-content">


                                    <div class="aq-product-sidebar-widget-checkbox">

                                       <div class="aq-product-sidebar-widget-range">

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
                                                id="mcRangeProgress">
                                             </div>

                                             <input
                                                type="range"
                                                class="mc-range-input mc-range-min"
                                                id="mcMinRange"
                                                min="15"
                                                max="300"
                                                value="15"
                                                step="1">

                                             <input
                                                type="range"
                                                class="mc-range-input mc-range-max"
                                                id="mcMaxRange"
                                                min="15"
                                                max="300"
                                                value="300"
                                                step="1">

                                          </div>

                                          <div class="mc-price-limits d-flex justify-content-between mt-3">
                                             <span>$15</span>
                                             <span>$300</span>
                                          </div>

                                       </div>

                                    </div>

                                 </div>
                              </div>
                           </div>

                           <div class="col ms-xl-auto">
                              <div class="aqf-bundle-select aq-select">

                                 <select>
                                    <option>Best Selling</option>
                                    <option>Price, high to low</option>
                                    <option>Low to Hight</option>
                                 </select>
                              </div>
                           </div>
                        </div>

                        <div class="row mb-3  products-count-main">
                           <div class="col-md-6">
                              <span class="products-count">95 products</span>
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



<div class="aqf-seller-area  fix sectionspacing">
   <div class="container">


      <div class="aq-product-wrap">
         <div class="row g-3">
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Curried Sausages.jpg') }}"
                           class="img-fluid"
                           alt="Curried Sausages">
                     </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">

                        <div class="meal-nutrition">
                           Cals: 621 | P: 22.5g | C: 48.6g |<br>
                           F: 36g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $23.99
                        </div>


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
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                            <span class="clr-hot">Frozen</span>
                                        </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                           class="img-fluid"
                           alt="">
                     </a>
                  </div>

                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 432 | P: 26.8g | C: 41.0g |<br>
                           F: 16.7g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $17.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Beef Steak with Mixed Vegetables
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>




                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                           class="img-fluid">
                     </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 418 | P: 40.9g | C: 24.6g |<br>
                           F: 15.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $17.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Turkey Mince with Mixed Vegetables
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>


                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                            <span class="clr-new">Fresh</span>
                                        </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                           class="img-fluid">
                     </a>
                  </div>
                  <div class="aq-product-content">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">

                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 485 | P: 30.4g | C: 39.6g |<br>
                           F:22.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $15.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Chicken Mince & Basmati Rice </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>

                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-sale">Frozen</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                           class="img-fluid"
                           alt="Curried Sausages">
                     </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">

                        <div class="meal-nutrition">
                           Cals: 432 | P: 26.8g | C: 41.0g |<br>
                           F: 16.7g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $17.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Chipotle Chicken Burrito Bowl
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>



                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <!-- <img class="assets/img/indexpage/Link → Figure → Curried Sausages.png" alt=""> -->

                        <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                           class="img-fluid"
                           alt="">
                     </a>
                  </div>

                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 418 | P: 40.9g | C: 24.6g |<br>
                           F: 15.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $16.49
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Fusilli Bolognese
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn  w-100">
                           Buy now
                        </a>


                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <!-- <img class="assets/img/indexpage/Link → Figure → Curried Sausages.png" alt=""> -->

                        <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                           class="img-fluid"
                           alt="">
                     </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 485 | P: 30.4g | C: 39.6g |<br>
                           F:22.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $17.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Teriyake prime beef bowl
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>


                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <!-- <img class="assets/img/indexpage/Link → Figure → Curried Sausages.png" alt=""> -->

                        <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                           class="img-fluid"
                           alt="">
                     </a>
                  </div>
                  <div class="aq-product-content">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 485 | P: 30.4g | C: 39.6g |<br>
                           F:22.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $16.49
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Chilli Con Carne</a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>

                     </div>

                  </div>

               </div>

            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-sale">Frozen</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}"
                           class="img-fluid"
                           alt="Curried Sausages"> </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">

                        <div class="meal-nutrition">
                           Cals: 432 | P: 26.8g | C: 41.0g |<br>
                           F: 16.7g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $6.50
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Lemon Coconut Protein ballse</a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>



                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <!-- <img class="assets/img/indexpage/Link → Figure → Curried Sausages.png" alt=""> -->
                        <img src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                           class="img-fluid"> </a>
                  </div>

                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 418 | P: 40.9g | C: 24.6g |<br>
                           F: 15.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $23.99
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Salmon with Mixed Vegetables
                           </a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn  w-100">
                           Buy now
                        </a>


                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                           class="img-fluid"> </a>
                  </div>
                  <div class="aq-product-content ">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 485 | P: 30.4g | C: 39.6g |<br>
                           F:22.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $6.50
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Peanut Butter Protein Balls</a>
                        </h4>
                        <a href="{{ url('/product-detail') }}" class="btn sliderbtn w-100">
                           Buy now
                        </a>


                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
               <div class="aq-product-item aq-product-main mb-60" data-lazy="true">
                  <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                     <!-- <div class="aq-product-badge">
                                        <span class="clr-new">Fresh</span>
                                    </div> -->

                     <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Yellow Fish Curry - Barramundi.jpg') }}"
                           class="img-fluid"> </a>
                  </div>
                  <div class="aq-product-content">
                     <div class="aq-product-ratting forspacing">
                        <img src="{{ asset('assets/img/indexpage/hp.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/lc.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/gf.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/df.png') }}" alt="">
                        <img src="{{ asset('assets/img/indexpage/di.png') }}" alt="">
                     </div>
                     <div class="forspacing">
                        <div class="meal-nutrition">
                           Cals: 485 | P: 30.4g | C: 39.6g |<br>
                           F:22.2g
                        </div>

                        <!-- Price -->
                        <div class="meal-price">
                           $6.5
                        </div>

                        <!-- Product Name -->
                        <h4 class="aq-product-title text-start">
                           <a href="{{ url('/product-detail') }}">Lemon Coconut Protein Balls</a>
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



<section class="faq-section sectionspacing">
   <div class="container">

      <h2 class="faq-title mb-4">All Products FAQs</h2>

      <div class="faq-box">

         <div class="accordion" id="faqAccordion">

            <!-- FAQ 1 -->
            <div class="accordion-item">
               <h2 class="accordion-header">
                  <button class="accordion-button collapsed"
                     type="button"
                     data-bs-toggle="collapse"
                     data-bs-target="#faq1"
                     aria-expanded="false">

                     <span class="icon">+</span>
                     Do you have allergy friendly meals?
                  </button>
               </h2>

               <div id="faq1" class="accordion-collapse collapse">
                  <div class="accordion-body">
                     Yes. We offer allergy-friendly meals prepared with carefully selected ingredients.
                  </div>
               </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item">
               <h2 class="accordion-header">
                  <button class="accordion-button collapsed"
                     type="button"
                     data-bs-toggle="collapse"
                     data-bs-target="#faq2">

                     <span class="icon">+</span>
                     Are all of your ready made meals delivered fresh?
                  </button>
               </h2>

               <div id="faq2" class="accordion-collapse collapse">
                  <div class="accordion-body">
                     Yes. All meals are freshly prepared and delivered chilled.
                  </div>
               </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item">
               <h2 class="accordion-header">
                  <button class="accordion-button collapsed"
                     type="button"
                     data-bs-toggle="collapse"
                     data-bs-target="#faq3">

                     <span class="icon">+</span>
                     What if I'm not home for the delivery of my gluten free meals?
                  </button>
               </h2>

               <div id="faq3" class="accordion-collapse collapse">
                  <div class="accordion-body">
                     Your order will be left in a safe place if requested.
                  </div>
               </div>
            </div>

         </div>

      </div>

   </div>
</section>

<div class="col-12 text-center sectionspacing">
   <a href="#" target="_blank" rel="noopener noreferrer">
      <img src="{{ asset('assets/img/indexpage/achive.png') }}"
         alt="">
   </a>
</div>

@endsection