<!-- back to top start -->
<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
    </svg>
</div>
<!-- back to top end -->

<!-- search area -->
<div class="aq-search-wrap aq-search-area">
    <div class="aq-search-close">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M12.75 0.75L0.75 12.75M0.75 0.75L12.75 12.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <div class="aq-search-inner-wrap">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="aq-search-input p-relative">
                       <input type="text" id="searchProduct" placeholder="What are you looking for?">
                        <button type="submit" class="aq-search-input-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path d="M13.6792 12.6197C13.3863 12.3268 12.9114 12.3268 12.6185 12.6197C12.3256 12.9126 12.3256 13.3875 12.6185 13.6804L13.1489 13.15L13.6792 12.6197ZM13.1489 13.15L12.6185 13.6804L16.2185 17.2803L16.7489 16.75L17.2792 16.2197L13.6792 12.6197L13.1489 13.15ZM15.1499 7.94997H15.8999C15.8999 3.55932 12.3406 0 7.94997 0V0.75V1.5C11.5122 1.5 14.3999 4.38775 14.3999 7.94997H15.1499ZM7.94997 0.75V0C3.55932 0 0 3.55932 0 7.94997H0.75H1.5C1.5 4.38775 4.38775 1.5 7.94997 1.5V0.75ZM0.75 7.94997H0C0 12.3406 3.55932 15.8999 7.94997 15.8999V15.1499V14.3999C4.38775 14.3999 1.5 11.5122 1.5 7.94997H0.75ZM7.94997 15.1499V15.8999C12.3406 15.8999 15.8999 12.3406 15.8999 7.94997H15.1499H14.3999C14.3999 11.5122 11.5122 14.3999 7.94997 14.3999V15.1499Z" fill="currentcolor" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
               <div class="row row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2 g-4" id="searchProducts">

    <!-- Product 1 -->
    <div class="col product-item" data-name="Vegetarian Lasagna">
        <div class="aq-product-item aq-product-main ">
            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                <a href="{{ url('/product-detail') }}">
                    <img class="aq-product-img img-fluid"
                        src="{{ asset('assets/img/product/Vegetarian Lasagna.jpg') }}"
                        alt="">
                </a>
            </div>
            <div class=" text-center aq-product-content">
                <h4 class="aq-product-title mb-2">
                    <a href="{{ url('/product-detail') }}">Vegetarian Lasagna</a>
                </h4>
                <div class="aq-product-price">
                    <ins><span class="aq-product-new-price">$13.50</span></ins>
                </div>
            </div>
        </div>
    </div>

    <!-- Product 2 -->
    <div class="col product-item" data-name="Chicken Mince">
        <div class="aq-product-item aq-product-main mb-40">
            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                <a href="{{ url('/product-detail') }}">
                    <img class="aq-product-img img-fluid"
                        src="{{ asset('assets/img/product/Vegan West Cauliflower & Potato Indian Curry.jpg') }}"
                        alt="">
                </a>
            </div>
             <div class=" text-center aq-product-content">
                <h4 class="aq-product-title mb-2">
                    <a href="{{ url('/product-detail') }}">Vegan West Cauliflower & Potato Indian Curry</a>
                </h4>
                <div class="aq-product-price">
                    <ins><span class="aq-product-new-price">$15.00</span></ins>
                </div>
            </div>
        </div>
    </div>

    <!-- Product 3 -->
    <div class="col product-item" data-name="Beef Mince">
        <div class="aq-product-item aq-product-main mb-40">
            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                <a href="{{ url('/product-detail') }}">
                    <img class="aq-product-img img-fluid"
                        src="{{ asset('assets/img/product/Roast Pumpkin & Feta Breakfast Frittata.jpg') }}"
                        alt="">
                </a>
            </div>
            <div class=" text-center aq-product-content">
                <h4 class="aq-product-title mb-2">
                    <a href="{{ url('/product-detail') }}">Roast Pumpkin & Feta Breakfast Frittata</a>
                </h4>
                <div class="aq-product-price">
                    <ins><span class="aq-product-new-price">$16.50</span></ins>
                </div>
            </div>
        </div>
    </div>

    <!-- Product 4 -->
    <div class="col product-item" data-name="Grilled Chicken">
        <div class="aq-product-item aq-product-main mb-40">
            <div class="aq-product-thumb aq-img-hover-wrap p-relative mb-10">
                <a href="{{ url('/product-detail') }}">
                    <img class="aq-product-img img-fluid"
                        src="{{ asset('assets/img/product/Honey Mustard Roast Pork.jpg') }}"
                        alt="">
                </a>
            </div>
             <div class=" text-center aq-product-content">
                <h4 class="aq-product-title mb-2">
                    <a href="{{ url('/product-detail') }}">Honey Mustard Roast Pork</a>
                </h4>
                <div class="aq-product-price">
                    <ins><span class="aq-product-new-price">$14.00</span></ins>
                </div>
            </div>
        </div>
    </div>

</div>
            </div>
        </div>
    </div>
</div>
<!-- search area -->
 

<!-- Cartmini area -->
<div class="aq-cartmini-area aq-cartmini-active d-flex flex-column justify-content-between">
    <div class="aq-cartmini-header">
        <!-- <i class="aq-cartmini-close aq-cartmini-close-icon fa-regular fa-xmark"></i>  -->
        <span class="aq-cartmini-close aq-cartmini-close-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M1 1L13 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
        </span>
        <h4 class="aq-cartmini-title">Shopping Cart</h4>

    </div>
    <div class="aq-cartmini-body">
        <div class="aq-cartmini-product-item mb-20 item-delete d-flex align-items-center">
                <div class="aq-cartmini-product-thumbnail">
                    <a href="{{ url('/product-detail') }}">
                        <img src="{{ asset('assets/img/product/Vegetarian Lasagna.jpg') }}" alt="">
                    </a>
                </div>
                <div class="aq-cartmini-product-summary">
                    <h4 class="aq-product-title mb-2"><a href="{{ url('/product-detail') }}">Vegetarian Lasagna </a></h4>
                    <span class="aq-cartmini-product-price">$13.50</span>
                    <div class="aq-product-details-quantity d-flex align-items-center">
                        <div class="aq-product-quantity">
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
                        <button class="aq-line-anim aq-cartmini-remove aq-remove">Remove</button>
                    </div>
                </div>
            </div>
          

        <!-- <div class="cartmini-empty text-center">
            <p>Your Cart is Empty</p>
            <a href="" class="aq-btn-black border-btn">Go to Shop</a>
        </div> -->
    </div>
   <div class="aq-cartmini-footer">
            <div class="aq-cartmini-total d-flex justify-content-between align-items-center">
                <span class="aq-cartmini-total-title">Subtotal</span>
                <span class="aq-cartmini-total-value">$13.50</span>
            </div>
            <div class="aq-cartmini-main-btn d-flex justify-content-between">
                <a href="{{ url('/cart') }}" class="aq-btn-black btn-red-bg text-center  w-100">View Cart</a>
                <a href="{{ url('/checkout') }}" class="aq-btn-black text-center border-btn  w-100">Checkout</a>
            </div>
            <div class="aq-cartmini-tools-box note-active">
                <h4 class="aq-cartmini-tools-text mb-10">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                            <path d="M4.24818 0.75V2.85M9.85182 0.75V2.85M4.24818 7.05H9.84818M4.24818 10.5482H7.04818M13.35 5.3V11.25C13.35 13.35 12.3 14.75 9.85 14.75H4.25C1.8 14.75 0.75 13.35 0.75 11.25V5.3C0.75 3.2 1.8 1.8 4.25 1.8H9.85C12.3 1.8 13.35 3.2 13.35 5.3Z" stroke="currentcolor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>Note</span>
                </h4>
                <div class="aq-cartmini-tools-field mb-10">
                    <form action="#">
                        <textarea placeholder="Add special instructions for your order..."></textarea>
                    </form>
                </div>
                <div class="aq-cartmini-tools-btn d-flex">
                    <button class="aq-btn-black btn-cancel border-btn w-100 text-center ">Cancel</button>
                    <button class="aq-btn-black btn-red-bg w-100 text-center ">Save</button>
                </div>
            </div>
            <div class="aq-cartmini-tools-box coupon-active">
                <h4 class="aq-cartmini-tools-text mb-10">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 17 14" fill="none">
                            <path d="M6.25 9.0625L10.75 4.5625M10.7446 9.0625H10.7536M6.24588 4.9375H6.25262M14.125 7.375C14.125 6.34 14.965 5.5 16 5.5V4.75C16 1.75 15.25 1 12.25 1H4.75C1.75 1 1 1.75 1 4.75V5.125C2.035 5.125 2.875 5.965 2.875 7C2.875 8.035 2.035 8.875 1 8.875V9.25C1 12.25 1.75 13 4.75 13H12.25C15.25 13 16 12.25 16 9.25C14.965 9.25 14.125 8.41 14.125 7.375Z" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>Add A Coupon Code</span>
                </h4>
                <div class="aq-cartmini-tools-field mb-10">
                    <form action="#">
                        <label>Enter Code</label>
                        <input type="text" placeholder="Discount code">
                    </form>
                </div>
                <div class="aq-cartmini-tools-btn d-flex">
                    <button class="aq-btn-black btn-cancel border-btn w-100 text-center ">Cancel</button>
                    <button class="aq-btn-black btn-red-bg w-100 text-center ">Save</button>
                </div>
            </div>
            <div class="aq-cartmini-tools-box shipping-active">
                <h4 class="aq-cartmini-tools-text mb-10">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 17 14" fill="none">
                            <path d="M15.6508 5.90014H16.3008C16.3008 5.79256 16.2741 5.68666 16.2231 5.59195L15.6508 5.90014ZM15.1017 10.6011L14.642 10.1414L14.642 10.1414L15.1017 10.6011ZM8.47092 0.76015L8.67178 0.141963L8.67178 0.141962L8.47092 0.76015ZM9.91555 2.20477L9.29736 2.40563L9.29736 2.40563L9.91555 2.20477ZM10.0991 4.86364L9.48091 5.0645L9.48091 5.06451L10.0991 4.86364ZM11.0622 5.82672L10.8613 6.44491L10.8613 6.44491L11.0622 5.82672ZM2.8681 11.7788C3.22664 11.7967 3.53178 11.5205 3.54965 11.162C3.56752 10.8034 3.29136 10.4983 2.93282 10.4804L2.90046 11.1296L2.8681 11.7788ZM1.19958 10.6011L0.739965 11.0607L0.739965 11.0607L1.19958 10.6011ZM13.3684 10.4804C13.0099 10.4983 12.7337 10.8034 12.7516 11.162C12.7695 11.5205 13.0746 11.7967 13.4331 11.7788L13.4008 11.1296L13.3684 10.4804ZM0.650391 2.44379e-05C0.291406 2.44379e-05 0.000390649 0.291039 0.000390649 0.650024C0.000390649 1.00901 0.291406 1.30002 0.650391 1.30002V0.650024V2.44379e-05ZM1.32025 8.86785C1.30238 8.50931 0.997234 8.23314 0.638694 8.25101C0.280154 8.26888 0.00398801 8.57403 0.0218602 8.93257L0.671054 8.90021L1.32025 8.86785ZM0.650543 3.00001C0.291558 3.00001 0.000543237 3.29102 0.000543237 3.65001C0.000543237 4.00899 0.291558 4.30001 0.650543 4.30001V3.65001V3.00001ZM5.15068 4.30001C5.50967 4.30001 5.80068 4.00899 5.80068 3.65001C5.80068 3.29102 5.50967 3.00001 5.15068 3.00001V3.65001V4.30001ZM0.650543 5.24978C0.291558 5.24978 0.000543237 5.5408 0.000543237 5.89978C0.000543237 6.25877 0.291558 6.54978 0.650543 6.54978V5.89978V5.24978ZM3.65063 6.54978C4.00962 6.54978 4.30063 6.25877 4.30063 5.89978C4.30063 5.5408 4.00962 5.24978 3.65063 5.24978V5.89978V6.54978ZM10.0255 1.50002C9.66656 1.50002 9.37554 1.79104 9.37554 2.15002C9.37554 2.50901 9.66656 2.80002 10.0255 2.80002V2.15002V1.50002ZM14.6934 4.12219L14.1211 4.43036L14.1211 4.43038L14.6934 4.12219ZM13.473 2.41531L13.8063 1.85727L13.8063 1.85727L13.473 2.41531ZM13.4013 11.1499H12.7513C12.7513 11.6194 12.3707 11.9999 11.9013 11.9999V12.6499V13.2999C13.0887 13.2999 14.0513 12.3373 14.0513 11.1499H13.4013ZM11.9013 12.6499V11.9999C11.4318 11.9999 11.0512 11.6194 11.0512 11.1499H10.4012H9.75121C9.75121 12.3373 10.7138 13.2999 11.9013 13.2999V12.6499ZM10.4012 11.1499H11.0512C11.0512 10.6804 11.4318 10.2999 11.9013 10.2999V9.64987V8.99987C10.7138 8.99987 9.75121 9.96246 9.75121 11.1499H10.4012ZM11.9013 9.64987V10.2999C12.3707 10.2999 12.7513 10.6804 12.7513 11.1499H13.4013H14.0513C14.0513 9.96246 13.0887 8.99987 11.9013 8.99987V9.64987ZM5.90147 11.15H5.25147C5.25147 11.6194 4.8709 12 4.40143 12V12.65V13.3C5.58886 13.3 6.55147 12.3374 6.55147 11.15H5.90147ZM4.40143 12.65V12C3.93195 12 3.55138 11.6194 3.55138 11.15H2.90138H2.25138C2.25138 12.3374 3.21399 13.3 4.40143 13.3V12.65ZM2.90138 11.15H3.55138C3.55138 10.6805 3.93195 10.3 4.40143 10.3V9.64996V8.99996C3.21399 8.99996 2.25138 9.96255 2.25138 11.15H2.90138ZM4.40143 9.64996V10.3C4.8709 10.3 5.25147 10.6805 5.25147 11.15H5.90147H6.55147C6.55147 9.96255 5.58886 8.99996 4.40143 8.99996V9.64996ZM15.6508 5.90014H15.0008V7.40017H15.6508H16.3008V5.90014H15.6508ZM12.1257 5.90014V6.55014H15.6508V5.90014V5.25014H12.1257V5.90014ZM15.6508 7.40017H15.0008C15.0008 8.30245 14.9995 8.91377 14.938 9.37099C14.879 9.80951 14.7757 10.0078 14.642 10.1414L15.1017 10.6011L15.5613 11.0607C15.9768 10.6452 16.1481 10.1269 16.2264 9.54421C16.3022 8.98024 16.3008 8.2657 16.3008 7.40017H15.6508ZM6.87558 0.650024V1.30002C7.76377 1.30002 8.05372 1.30804 8.27006 1.37834L8.47092 0.76015L8.67178 0.141962C8.21025 -0.00799471 7.66259 2.44379e-05 6.87558 2.44379e-05V0.650024ZM10.0257 3.80009H10.6757C10.6757 3.01309 10.6837 2.46543 10.5337 2.00391L9.91555 2.20477L9.29736 2.40563C9.36766 2.62197 9.37568 2.91191 9.37568 3.80009H10.0257ZM8.47092 0.76015L8.27006 1.37834C8.75718 1.53661 9.13909 1.91852 9.29736 2.40563L9.91555 2.20477L10.5337 2.00391C10.2469 1.12102 9.55467 0.428828 8.67178 0.141963L8.47092 0.76015ZM10.0257 3.80009H9.37568C9.37568 4.3079 9.36766 4.71596 9.48091 5.0645L10.0991 4.86364L10.7173 4.66278C10.6837 4.55942 10.6757 4.40908 10.6757 3.80009H10.0257ZM12.1257 5.90014V5.25014C11.5167 5.25014 11.3664 5.24212 11.263 5.20854L11.0622 5.82672L10.8613 6.44491C11.2099 6.55816 11.6179 6.55014 12.1257 6.55014V5.90014ZM10.0991 4.86364L9.48091 5.06451C9.69359 5.71906 10.2068 6.23223 10.8613 6.44491L11.0622 5.82672L11.263 5.20854C11.0043 5.12445 10.8014 4.92156 10.7173 4.66278L10.0991 4.86364ZM2.90046 11.1296L2.93282 10.4804C2.12862 10.4403 1.83891 10.3212 1.6592 10.1414L1.19958 10.6011L0.739965 11.0607C1.29059 11.6113 2.02716 11.7369 2.8681 11.7788L2.90046 11.1296ZM10.4012 11.1499L10.4012 10.4999L5.90146 10.5L5.90147 11.15L5.90148 11.8L10.4012 11.7999L10.4012 11.1499ZM13.4008 11.1296L13.4331 11.7788C14.2741 11.7369 15.0107 11.6113 15.5613 11.0607L15.1017 10.6011L14.642 10.1414C14.4623 10.3212 14.1726 10.4403 13.3684 10.4804L13.4008 11.1296ZM0.650391 0.650024V1.30002H6.87558V0.650024V2.44379e-05H0.650391V0.650024ZM0.671054 8.90021L0.0218602 8.93257C0.0637781 9.7735 0.189342 10.5101 0.739965 11.0607L1.19958 10.6011L1.6592 10.1414C1.4795 9.96175 1.36033 9.67204 1.32025 8.86785L0.671054 8.90021ZM0.650543 3.65001V4.30001H5.15068V3.65001V3.00001H0.650543V3.65001ZM0.650543 5.89978V6.54978H3.65063V5.89978V5.24978H0.650543V5.89978ZM10.0255 2.15002V2.80002H11.3915V2.15002V1.50002H10.0255V2.15002ZM14.6934 4.12219L14.1211 4.43038L15.0786 6.20834L15.6508 5.90014L16.2231 5.59195L15.2657 3.81399L14.6934 4.12219ZM11.3915 2.15002V2.80002C11.9503 2.80002 12.3214 2.80078 12.6097 2.82989C12.8834 2.85753 13.028 2.90664 13.1397 2.97335L13.473 2.41531L13.8063 1.85727C13.4738 1.65869 13.1234 1.57516 12.7403 1.53647C12.3718 1.49926 11.9243 1.50002 11.3915 1.50002V2.15002ZM14.6934 4.12219L15.2657 3.81402C15.0131 3.34493 14.8016 2.95057 14.5941 2.64373C14.3784 2.32473 14.1388 2.05586 13.8063 1.85727L13.473 2.41531L13.1397 2.97335C13.2513 3.04005 13.3631 3.14409 13.5172 3.37194C13.6795 3.61195 13.8562 3.93839 14.1211 4.43036L14.6934 4.12219Z" fill="currentcolor" />
                        </svg>
                    </span>
                    <span>Estimate shipping rates</span>
                </h4>
                <div class="aq-cartmini-tools-field mb-10">
                    <div class="aq-cartmini-select aq-select mb-10">
                        <label>State / County</label>
                        <select>
                            <option>New York US</option>
                            <option>Berlin Germany</option>
                            <option>Paris France</option>
                            <option>Tokiyo Japan</option>
                        </select>
                    </div>
                    <form action="#">
                        <div class="aq-cartmini-tools-input">
                            <label>Postal/Zip Code</label>
                            <input type="text" placeholder="17080">
                        </div>
                    </form>
                </div>
                <div class="aq-cartmini-tools-btn d-flex">
                    <button class="aq-btn-black btn-cancel border-btn w-100 text-center ">Cancel</button>
                    <button class="aq-btn-black btn-red-bg w-100 text-center ">Save</button>
                </div>
            </div>
        </div> 
</div>
<!-- Cartmini area -->

<!-- wishlist popup -->
<!-- <div class="aq-wishlist-popup-wrap aq-wishlist-popup aq-wishlist-active">
        <div class="aq-wishlist-popup-top d-flex justify-content-between align-items-center">
            <div>
                <span class="aq-wishlist-popup-name">Wishlist</span>
                <span class="aq-wishlist-popup-count">(2)</span>
            </div>
            <span class="aq-wishlist-popup-close aq-wishlist-close"><i class="fa-regular fa-xmark"></i></span>
        </div>
        <div class="aq-wishlist-popup-middle">
            <div class="aq-wishlist-popup-item d-flex justify-content-center justify-content-sm-between align-items-center">
                <div class="aq-wishlist-popup-thumb-wrap d-flex align-items-center">
                    <span class="aq-wishlist-popup-remove"><i class="fa-regular fa-xmark"></i></span>
                    <div class="aq-wishlist-popup-thumb  d-flex align-items-center">
                        <a href="product-details-default.html">
                            <img src="assets/img/bag-collection/bag-1.jpg" alt="">
                        </a>
                        <div class="aq-wishlist-popup-thumb-info">
                            <h4 class="aq-wishlist-popup-title"><a href="product-details-default.html">Mosaic Vanity Bag</a></h4>
                            <span class="aq-wishlist-popup-price">578.00</span>
                        </div>
                    </div>
                </div>
                <div class="aq-wishlist-popup-btn">
                    <button class="aq-btn-black btn-red-bg  btn-h-40">Add to bag</button>
                </div>
            </div>
            <div class="aq-wishlist-popup-item d-flex justify-content-center justify-content-sm-between align-items-center">
                <div class="aq-wishlist-popup-thumb-wrap d-flex align-items-center">
                    <span class="aq-wishlist-popup-remove"><i class="fa-regular fa-xmark"></i></span>
                    <div class="aq-wishlist-popup-thumb  d-flex align-items-center">
                        <a href="product-details-default.html">
                            <img src="assets/img/bag-collection/bag-2.jpg" alt="">
                        </a>
                        <div class="aq-wishlist-popup-thumb-info">
                            <h4 class="aq-wishlist-popup-title"><a href="product-details-default.html">Georgia Mini Bag</a></h4>
                            <span class="aq-wishlist-popup-price">578.00</span>
                        </div>
                    </div>
                </div>
                <div class="aq-wishlist-popup-btn">
                    <button class="aq-btn-black btn-red-bg  btn-h-40">Add to bag</button>
                </div>
            </div>
            <div class="aq-wishlist-popup-item d-flex justify-content-center justify-content-sm-between align-items-center">
                <div class="aq-wishlist-popup-thumb-wrap d-flex align-items-center">
                    <span class="aq-wishlist-popup-remove"><i class="fa-regular fa-xmark"></i></span>
                    <div class="aq-wishlist-popup-thumb  d-flex align-items-center">
                        <a href="product-details-default.html">
                            <img src="assets/img/bag-collection/bag-3.jpg" alt="">
                        </a>
                        <div class="aq-wishlist-popup-thumb-info">
                            <h4 class="aq-wishlist-popup-title"><a href="product-details-default.html">Osette Backpack Bag</a></h4>
                            <span class="aq-wishlist-popup-price">578.00</span>
                        </div>
                    </div>
                </div>
                <div class="aq-wishlist-popup-btn">
                    <button class="aq-btn-black btn-red-bg  btn-h-40">Add to bag</button>
                </div>
            </div>
        </div>
        <div class="aq-wishlist-popup-bottom d-flex justify-content-between align-items-center">
            <a class="aq-line-anim" href="wishlist.html">Open wishlist page</a>
            <a class="aq-line-anim" href="product-default.html">Continue shopping</a>
        </div>
        <div class="aq-wishlist-popup-text">
            <p><b>Georgia Mini Bag</b> has been added to Wishlist.</p>
        </div>
    </div> -->
<!-- wishlist popup -->

<!-- compare canvas -->
<!-- <div class="aq-compare-area aq-compare-canvas aq-compare-active" data-bg-color="#fff">
      <span class="aq-compare-canvas-close aq-compare-close">
         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M13 1L1 13M1 1L13 13" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
         </svg>
      </span>
      <div class="container container-1550">
         <div class="row">
            <div class="col-xl-12">
               <div class="aq-compare-wrap all-file-delete d-flex align-items-center">
                  <div class="aq-compare-content">
                     <h3 class="aq-compare-title mb-0">Compare Products</h3>
                  </div>
                  <div class="aq-compare-item-wrap d-flex align-items-center">
                     <div class="aq-compare-item item-delete d-flex align-items-center">
                        <div class="aq-compare-thumb p-relative">
                           <img class="aq-product-img" src="assets/img/fashion-1/product/product-1/front-img-1.jpg" alt="">
                           <span class="aq-compare-remove aq-remove">
                              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 14 14" fill="none">
                                 <path d="M13 1L1 13M1 1L13 13" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </span>
                        </div>
                        <div class="aq-compare-inner-content">
                           <h4 class="aq-product-title mb-10"><a href="product-details-default.html">The Cocoon Crew in Alpaca</a></h4>
                           <div class="aq-product-price mb-0">
                              <span class="aq-product-new-price">$24.00</span>
                           </div>
                        </div>
                     </div>
                     <div class="aq-compare-item item-delete d-flex align-items-center">
                        <div class="aq-compare-thumb p-relative">
                           <img class="aq-product-img" src="assets/img/fashion-1/product/product-1/front-img-2.jpg" alt="">
                           <span class="aq-compare-remove aq-remove">
                              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 14 14" fill="none">
                                 <path d="M13 1L1 13M1 1L13 13" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </span>
                        </div>
                        <div class="aq-compare-inner-content">
                           <h4 class="aq-product-title mb-10"><a href="product-details-default.html">Sweater in Everyday Cotton</a></h4>
                           <div class="aq-product-price mb-0">
                              <span class="aq-product-new-price">$24.00</span>
                           </div>
                        </div>
                     </div>
                     <div class="aq-compare-item item-delete d-flex align-items-center">
                        <div class="aq-compare-thumb p-relative">
                           <img class="aq-product-img" src="assets/img/fashion-1/product/product-1/front-img-3.jpg" alt="">
                           <span class="aq-compare-remove aq-remove">
                              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 14 14" fill="none">
                                 <path d="M13 1L1 13M1 1L13 13" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </span>
                        </div>
                        <div class="aq-compare-inner-content">
                           <h4 class="aq-product-title mb-10"><a href="product-details-default.html">Polo Sweater in Cotton Merino</a></h4>
                           <div class="aq-product-price mb-0">
                              <span class="aq-product-new-price">$24.00</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="aq-compare-btn-box">
                     <a class="aq-btn-black btn-red-bg  w-100 text-center mb-5" href="#">Compare Products</a>
                     <button class="aq-btn-black border-btn  clear-all-file w-100 text-center">Clear ALL</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div> -->
<!-- compare canvas -->

<!-- login modal -->
<!-- <div class="aq-login-modal-style">
    <div class="modal fade" id="exampleModalToggle" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggle" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="aq-login-wrapper">
                    <div class="aq-login-top text-center mb-30">
                        <h3 class="aq-login-title">Sign in to bazaro.</h3>
                        <p>Please enter your details below to sign in.</p>
                    </div>
                    <div class="aq-login-option">
                        <div class="aq-login-input-wrapper">
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Your Email <span>*</span></label>
                                <input class="aq-form-control" type="email" placeholder="email@address.com">
                            </div>
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Password <span>*</span></label>
                                <div class="aq-login-input p-relative">
                                    <input class="aq_password aq-form-control" type="password" placeholder="6+ characters required">
                                    <div class="aq-login-input-eye password-show-toggle">
                                        <span class="open-eye">
                                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 6.77778C1 6.77778 3.90909 1 9 1C14.0909 1 17 6.77778 17 6.77778C17 6.77778 14.0909 12.5556 9 12.5556C3.90909 12.5556 1 6.77778 1 6.77778Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M9.00018 8.94466C10.2052 8.94466 11.182 7.97461 11.182 6.77799C11.182 5.58138 10.2052 4.61133 9.00018 4.61133C7.79519 4.61133 6.81836 5.58138 6.81836 6.77799C6.81836 7.97461 7.79519 8.94466 9.00018 8.94466Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <span class="close-eye">
                                            <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.8822 11.7457C6.72311 11.7457 6.56402 11.6871 6.43842 11.5615C5.7518 10.8749 5.375 9.9622 5.375 8.99926C5.375 6.99803 6.99943 5.3736 9.00066 5.3736C9.9636 5.3736 10.8763 5.7504 11.5629 6.43701C11.6801 6.55424 11.7471 6.71333 11.7471 6.8808C11.7471 7.04827 11.6801 7.20736 11.5629 7.32459L7.32599 11.5615C7.20039 11.6871 7.0413 11.7457 6.8822 11.7457ZM9.00066 6.6296C7.69442 6.6296 6.631 7.69302 6.631 8.99926C6.631 9.41793 6.73986 9.81985 6.94082 10.1715L10.1729 6.93941C9.82125 6.73845 9.41933 6.6296 9.00066 6.6296Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M3.63816 14.4503C3.49582 14.4503 3.3451 14.4001 3.22787 14.2996C2.33192 13.5376 1.52808 12.5998 0.841463 11.5112C-0.0461127 10.1296 -0.0461127 7.87721 0.841463 6.48723C2.88456 3.28861 5.8571 1.44647 8.99711 1.44647C10.8393 1.44647 12.6563 2.08285 14.2472 3.28024C14.5235 3.48957 14.5821 3.88312 14.3728 4.15944C14.1635 4.43576 13.7699 4.49437 13.4936 4.28504C12.1204 3.24674 10.5629 2.70248 8.99711 2.70248C6.29252 2.70248 3.70515 4.32691 1.89651 7.16547C1.2685 8.14516 1.2685 9.85332 1.89651 10.833C2.52451 11.8127 3.24462 12.6584 4.04009 13.345C4.29966 13.5711 4.33315 13.9646 4.10707 14.2326C3.98984 14.3749 3.814 14.4503 3.63816 14.4503Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M9.00382 16.552C7.89017 16.552 6.80163 16.3259 5.75496 15.8821C5.43678 15.7482 5.28606 15.3797 5.42003 15.0616C5.554 14.7434 5.92243 14.5927 6.24062 14.7266C7.12819 15.1034 8.05764 15.296 8.99545 15.296C11.7 15.296 14.2874 13.6716 16.0961 10.833C16.7241 9.85333 16.7241 8.14517 16.0961 7.16548C15.8365 6.75519 15.5518 6.36164 15.2503 5.99321C15.0326 5.72527 15.0745 5.33172 15.3425 5.10564C15.6104 4.88793 16.0039 4.92142 16.23 5.19775C16.5566 5.59967 16.8748 6.03508 17.1595 6.48724C18.047 7.86885 18.047 10.1213 17.1595 11.5113C15.1164 14.7099 12.1438 16.552 9.00382 16.552Z" fill="currentcolor" />
                                                <path d="M9.58061 12.5747C9.28754 12.5747 9.01959 12.3654 8.96098 12.0639C8.89399 11.7206 9.12007 11.3941 9.46338 11.3355C10.3845 11.168 11.1548 10.3976 11.3223 9.47657C11.3893 9.13327 11.7158 8.91556 12.0591 8.97417C12.4024 9.04116 12.6285 9.36772 12.5615 9.71103C12.2936 11.1596 11.1381 12.3068 9.69783 12.5747C9.65597 12.5663 9.62247 12.5747 9.58061 12.5747Z" fill="currentcolor" />
                                                <path d="M0.625908 18.0007C0.466815 18.0007 0.307721 17.9421 0.18212 17.8165C-0.0607068 17.5736 -0.0607068 17.1717 0.18212 16.9289L6.43702 10.674C6.67984 10.4312 7.08177 10.4312 7.32459 10.674C7.56742 10.9168 7.56742 11.3188 7.32459 11.5616L1.0697 17.8165C0.944096 17.9421 0.785002 18.0007 0.625908 18.0007Z" fill="currentcolor" />
                                                <path d="M11.122 7.50881C10.9629 7.50881 10.8038 7.45019 10.6782 7.32459C10.4354 7.08177 10.4354 6.67984 10.6782 6.43702L16.9331 0.182121C17.1759 -0.0607068 17.5779 -0.0607068 17.8207 0.182121C18.0635 0.424948 18.0635 0.826869 17.8207 1.0697L11.5658 7.32459C11.4402 7.45019 11.2811 7.50881 11.122 7.50881Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="aq-login-suggetions d-sm-flex align-items-center justify-content-between mb-20">
                            <div class="aq-login-remeber">
                                <input class="aq-form-checkbox" id="remeber" type="checkbox">
                                <label class="aq-form-checkbox-label" for="remeber">Remember me</label>
                            </div>
                            <div class="aq-login-forgot">
                                <a data-bs-target="#exampleModalToggle3" data-bs-toggle="modal" href="javascript:void(0);">Forgot Password?</a>
                            </div>
                        </div>
                        <div class="aq-login-bottom-wrap mb-30">
                            <button class="aq-login-btn w-100 mb-10">Login</button>
                            <button data-bs-target="#exampleModalToggle2" data-bs-toggle="modal" class="aq-login-btn btn-transparent w-100">Create Account</button>
                        </div>
                        <div class="aq-login-mail text-center mb-20">
                            <p>Or continue with</p>
                        </div>
                        <div class="aq-login-social d-flex flex-wrap align-items-center justify-content-center">
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M19.25 9.83876C19.25 9.04738 19.1845 8.46988 19.0427 7.871H9.82144V11.4429H15.2341C15.125 12.3306 14.5357 13.6674 13.2262 14.5657L13.2078 14.6852L16.1234 16.8987L16.3254 16.9185C18.1805 15.2395 19.25 12.769 19.25 9.83876Z" fill="#4285F4" />
                                        <path d="M9.82083 19.25C12.4726 19.25 14.6994 18.3943 16.3254 16.9185L13.2262 14.5657C12.3968 15.1325 11.2831 15.5282 9.82083 15.5282C7.22363 15.5282 5.01929 13.8493 4.23351 11.5285L4.11833 11.5381L1.08667 13.8375L1.04703 13.9455C2.66208 17.0896 5.97954 19.25 9.82083 19.25Z" fill="#34A853" />
                                        <path d="M4.23351 11.5285C4.02617 10.9297 3.90675 10.288 3.90675 9.62497C3.90675 8.96188 4.02674 8.32023 4.22317 7.72135L4.21768 7.59381L1.14803 5.25756L1.04759 5.30438C0.381948 6.60912 0 8.07428 0 9.62497C0 11.1757 0.381383 12.6407 1.04703 13.9455L4.23351 11.5285Z" fill="#FBBC05" />
                                        <path d="M9.82088 3.72164C11.6651 3.72164 12.9091 4.50233 13.6185 5.15474L16.3903 2.5025C14.688 0.951809 12.4726 0 9.82088 0C5.97957 0 2.66266 2.16024 1.04759 5.30438L4.22317 7.72135C5.01987 5.40066 7.22367 3.72164 9.82088 3.72164Z" fill="#EB4335" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="20" viewBox="0 0 17 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M15.4121 17.1597C15.9996 16.2597 16.2186 15.7997 16.6667 14.7897C13.361 13.5298 12.8333 8.79989 16.0991 6.98994C15.1034 5.72997 13.6995 5 12.3753 5C11.4194 5 10.7623 5.25 10.1748 5.48C9.67699 5.66999 9.22894 5.83997 8.67135 5.83997C8.07395 5.83997 7.54623 5.65 6.98865 5.45C6.38129 5.23001 5.74405 5 4.9475 5C3.46394 5 1.88081 5.90998 0.875176 7.46994C-0.53869 9.66988 -0.289768 13.7898 1.99034 17.3097C2.8068 18.5696 3.90205 19.9796 5.32587 19.9996C5.92328 20.0096 6.31159 19.8296 6.73973 19.6396C7.22762 19.4196 7.75532 19.1796 8.68131 19.1796C9.60729 19.1696 10.125 19.4196 10.6129 19.6396C11.0311 19.8296 11.4095 20.0096 11.9969 19.9996C13.4407 19.9796 14.5956 18.4196 15.4121 17.1597Z" fill="#010F1C" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.1721 0C12.3314 1.09997 11.8833 2.18995 11.2959 2.94993C10.6686 3.76991 9.57333 4.40988 8.51791 4.36988C8.32873 3.30991 8.81661 2.21993 9.41402 1.48995C10.0811 0.689972 11.2062 0.0699982 12.1721 0Z" fill="#010F1C" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M20 10C20 4.5 15.5 0 10 0C4.5 0 0 4.5 0 10C0 15 3.625 19.125 8.375 19.875V12.875H5.875V10H8.375V7.75C8.375 5.25 9.875 3.875 12.125 3.875C13.25 3.875 14.375 4.125 14.375 4.125V6.625H13.125C11.875 6.625 11.5 7.375 11.5 8.125V10H14.25L13.75 12.875H11.375V20C16.375 19.25 20 15 20 10Z" fill="#2151F9" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.04202 0H0L5.97809 8.15716L0.38242 15H2.96778L7.19998 9.82455L10.958 14.9525H16L9.84822 6.55824L9.85911 6.57272L15.1559 0.0952909H12.5705L8.63704 4.90552L5.04202 0ZM2.78311 1.42858H4.35275L13.2169 13.5238H11.6472L2.78311 1.42858Z" fill="#141414" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalToggle2" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggle2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="aq-login-wrapper">
                    <div class="aq-login-top text-center mb-30">
                        <h3 class="aq-login-title">Create Account</h3>
                        <p>Please register below to create an account.</p>
                    </div>
                    <div class="aq-login-option">
                        <div class="aq-login-input-wrapper">
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Full Name <span>*</span></label>
                                <input class="aq-form-control" type="text" placeholder="your name">
                            </div>
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Your Email <span>*</span></label>
                                <input class="aq-form-control" type="email" placeholder="email@address.com">
                            </div>
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Password <span>*</span></label>
                                <div class="aq-login-input p-relative">
                                    <input class="aq_password" type="password" placeholder="6+ characters required">
                                    <div class="aq-login-input-eye password-show-toggle">
                                        <span class="open-eye">
                                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 6.77778C1 6.77778 3.90909 1 9 1C14.0909 1 17 6.77778 17 6.77778C17 6.77778 14.0909 12.5556 9 12.5556C3.90909 12.5556 1 6.77778 1 6.77778Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M9.00018 8.94466C10.2052 8.94466 11.182 7.97461 11.182 6.77799C11.182 5.58138 10.2052 4.61133 9.00018 4.61133C7.79519 4.61133 6.81836 5.58138 6.81836 6.77799C6.81836 7.97461 7.79519 8.94466 9.00018 8.94466Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <span class="close-eye">
                                            <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.8822 11.7457C6.72311 11.7457 6.56402 11.6871 6.43842 11.5615C5.7518 10.8749 5.375 9.9622 5.375 8.99926C5.375 6.99803 6.99943 5.3736 9.00066 5.3736C9.9636 5.3736 10.8763 5.7504 11.5629 6.43701C11.6801 6.55424 11.7471 6.71333 11.7471 6.8808C11.7471 7.04827 11.6801 7.20736 11.5629 7.32459L7.32599 11.5615C7.20039 11.6871 7.0413 11.7457 6.8822 11.7457ZM9.00066 6.6296C7.69442 6.6296 6.631 7.69302 6.631 8.99926C6.631 9.41793 6.73986 9.81985 6.94082 10.1715L10.1729 6.93941C9.82125 6.73845 9.41933 6.6296 9.00066 6.6296Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M3.63816 14.4503C3.49582 14.4503 3.3451 14.4001 3.22787 14.2996C2.33192 13.5376 1.52808 12.5998 0.841463 11.5112C-0.0461127 10.1296 -0.0461127 7.87721 0.841463 6.48723C2.88456 3.28861 5.8571 1.44647 8.99711 1.44647C10.8393 1.44647 12.6563 2.08285 14.2472 3.28024C14.5235 3.48957 14.5821 3.88312 14.3728 4.15944C14.1635 4.43576 13.7699 4.49437 13.4936 4.28504C12.1204 3.24674 10.5629 2.70248 8.99711 2.70248C6.29252 2.70248 3.70515 4.32691 1.89651 7.16547C1.2685 8.14516 1.2685 9.85332 1.89651 10.833C2.52451 11.8127 3.24462 12.6584 4.04009 13.345C4.29966 13.5711 4.33315 13.9646 4.10707 14.2326C3.98984 14.3749 3.814 14.4503 3.63816 14.4503Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M9.00382 16.552C7.89017 16.552 6.80163 16.3259 5.75496 15.8821C5.43678 15.7482 5.28606 15.3797 5.42003 15.0616C5.554 14.7434 5.92243 14.5927 6.24062 14.7266C7.12819 15.1034 8.05764 15.296 8.99545 15.296C11.7 15.296 14.2874 13.6716 16.0961 10.833C16.7241 9.85333 16.7241 8.14517 16.0961 7.16548C15.8365 6.75519 15.5518 6.36164 15.2503 5.99321C15.0326 5.72527 15.0745 5.33172 15.3425 5.10564C15.6104 4.88793 16.0039 4.92142 16.23 5.19775C16.5566 5.59967 16.8748 6.03508 17.1595 6.48724C18.047 7.86885 18.047 10.1213 17.1595 11.5113C15.1164 14.7099 12.1438 16.552 9.00382 16.552Z" fill="currentcolor" />
                                                <path d="M9.58061 12.5747C9.28754 12.5747 9.01959 12.3654 8.96098 12.0639C8.89399 11.7206 9.12007 11.3941 9.46338 11.3355C10.3845 11.168 11.1548 10.3976 11.3223 9.47657C11.3893 9.13327 11.7158 8.91556 12.0591 8.97417C12.4024 9.04116 12.6285 9.36772 12.5615 9.71103C12.2936 11.1596 11.1381 12.3068 9.69783 12.5747C9.65597 12.5663 9.62247 12.5747 9.58061 12.5747Z" fill="currentcolor" />
                                                <path d="M0.625908 18.0007C0.466815 18.0007 0.307721 17.9421 0.18212 17.8165C-0.0607068 17.5736 -0.0607068 17.1717 0.18212 16.9289L6.43702 10.674C6.67984 10.4312 7.08177 10.4312 7.32459 10.674C7.56742 10.9168 7.56742 11.3188 7.32459 11.5616L1.0697 17.8165C0.944096 17.9421 0.785002 18.0007 0.625908 18.0007Z" fill="currentcolor" />
                                                <path d="M11.122 7.50881C10.9629 7.50881 10.8038 7.45019 10.6782 7.32459C10.4354 7.08177 10.4354 6.67984 10.6782 6.43702L16.9331 0.182121C17.1759 -0.0607068 17.5779 -0.0607068 17.8207 0.182121C18.0635 0.424948 18.0635 0.826869 17.8207 1.0697L11.5658 7.32459C11.4402 7.45019 11.2811 7.50881 11.122 7.50881Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Password confirmation <span>*</span></label>
                                <div class="aq-login-input p-relative">
                                    <input class="aq_password" type="password" placeholder="Password confirmation">
                                    <div class="aq-login-input-eye password-show-toggle">
                                        <span class="open-eye">
                                            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 6.77778C1 6.77778 3.90909 1 9 1C14.0909 1 17 6.77778 17 6.77778C17 6.77778 14.0909 12.5556 9 12.5556C3.90909 12.5556 1 6.77778 1 6.77778Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M9.00018 8.94466C10.2052 8.94466 11.182 7.97461 11.182 6.77799C11.182 5.58138 10.2052 4.61133 9.00018 4.61133C7.79519 4.61133 6.81836 5.58138 6.81836 6.77799C6.81836 7.97461 7.79519 8.94466 9.00018 8.94466Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <span class="close-eye">
                                            <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.8822 11.7457C6.72311 11.7457 6.56402 11.6871 6.43842 11.5615C5.7518 10.8749 5.375 9.9622 5.375 8.99926C5.375 6.99803 6.99943 5.3736 9.00066 5.3736C9.9636 5.3736 10.8763 5.7504 11.5629 6.43701C11.6801 6.55424 11.7471 6.71333 11.7471 6.8808C11.7471 7.04827 11.6801 7.20736 11.5629 7.32459L7.32599 11.5615C7.20039 11.6871 7.0413 11.7457 6.8822 11.7457ZM9.00066 6.6296C7.69442 6.6296 6.631 7.69302 6.631 8.99926C6.631 9.41793 6.73986 9.81985 6.94082 10.1715L10.1729 6.93941C9.82125 6.73845 9.41933 6.6296 9.00066 6.6296Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M3.63816 14.4503C3.49582 14.4503 3.3451 14.4001 3.22787 14.2996C2.33192 13.5376 1.52808 12.5998 0.841463 11.5112C-0.0461127 10.1296 -0.0461127 7.87721 0.841463 6.48723C2.88456 3.28861 5.8571 1.44647 8.99711 1.44647C10.8393 1.44647 12.6563 2.08285 14.2472 3.28024C14.5235 3.48957 14.5821 3.88312 14.3728 4.15944C14.1635 4.43576 13.7699 4.49437 13.4936 4.28504C12.1204 3.24674 10.5629 2.70248 8.99711 2.70248C6.29252 2.70248 3.70515 4.32691 1.89651 7.16547C1.2685 8.14516 1.2685 9.85332 1.89651 10.833C2.52451 11.8127 3.24462 12.6584 4.04009 13.345C4.29966 13.5711 4.33315 13.9646 4.10707 14.2326C3.98984 14.3749 3.814 14.4503 3.63816 14.4503Z" fill="currentcolor" />
                                                <path opacity="0.5" d="M9.00382 16.552C7.89017 16.552 6.80163 16.3259 5.75496 15.8821C5.43678 15.7482 5.28606 15.3797 5.42003 15.0616C5.554 14.7434 5.92243 14.5927 6.24062 14.7266C7.12819 15.1034 8.05764 15.296 8.99545 15.296C11.7 15.296 14.2874 13.6716 16.0961 10.833C16.7241 9.85333 16.7241 8.14517 16.0961 7.16548C15.8365 6.75519 15.5518 6.36164 15.2503 5.99321C15.0326 5.72527 15.0745 5.33172 15.3425 5.10564C15.6104 4.88793 16.0039 4.92142 16.23 5.19775C16.5566 5.59967 16.8748 6.03508 17.1595 6.48724C18.047 7.86885 18.047 10.1213 17.1595 11.5113C15.1164 14.7099 12.1438 16.552 9.00382 16.552Z" fill="currentcolor" />
                                                <path d="M9.58061 12.5747C9.28754 12.5747 9.01959 12.3654 8.96098 12.0639C8.89399 11.7206 9.12007 11.3941 9.46338 11.3355C10.3845 11.168 11.1548 10.3976 11.3223 9.47657C11.3893 9.13327 11.7158 8.91556 12.0591 8.97417C12.4024 9.04116 12.6285 9.36772 12.5615 9.71103C12.2936 11.1596 11.1381 12.3068 9.69783 12.5747C9.65597 12.5663 9.62247 12.5747 9.58061 12.5747Z" fill="currentcolor" />
                                                <path d="M0.625908 18.0007C0.466815 18.0007 0.307721 17.9421 0.18212 17.8165C-0.0607068 17.5736 -0.0607068 17.1717 0.18212 16.9289L6.43702 10.674C6.67984 10.4312 7.08177 10.4312 7.32459 10.674C7.56742 10.9168 7.56742 11.3188 7.32459 11.5616L1.0697 17.8165C0.944096 17.9421 0.785002 18.0007 0.625908 18.0007Z" fill="currentcolor" />
                                                <path d="M11.122 7.50881C10.9629 7.50881 10.8038 7.45019 10.6782 7.32459C10.4354 7.08177 10.4354 6.67984 10.6782 6.43702L16.9331 0.182121C17.1759 -0.0607068 17.5779 -0.0607068 17.8207 0.182121C18.0635 0.424948 18.0635 0.826869 17.8207 1.0697L11.5658 7.32459C11.4402 7.45019 11.2811 7.50881 11.122 7.50881Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="aq-login-suggetions d-sm-flex align-items-center justify-content-between mb-20">
                            <div class="aq-login-remeber">
                                <input class="aq-form-checkbox" id="remeber1" type="checkbox">
                                <label class="aq-form-checkbox-label" for="remeber1">Remember me</label>
                            </div>
                        </div>
                        <div class="aq-login-bottom-wrap mb-30 text-center">
                            <button class="aq-login-btn w-100 mb-15">Login</button>
                            <span class="aq-login-account">Already have an account? <button data-bs-target="#exampleModalToggle" data-bs-toggle="modal">Login here</button></span>
                        </div>
                        <div class="aq-login-mail text-center mb-20">
                            <p>Or continue with</p>
                        </div>
                        <div class="aq-login-social d-flex flex-wrap align-items-center justify-content-center">
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M19.25 9.83876C19.25 9.04738 19.1845 8.46988 19.0427 7.871H9.82144V11.4429H15.2341C15.125 12.3306 14.5357 13.6674 13.2262 14.5657L13.2078 14.6852L16.1234 16.8987L16.3254 16.9185C18.1805 15.2395 19.25 12.769 19.25 9.83876Z" fill="#4285F4" />
                                        <path d="M9.82083 19.25C12.4726 19.25 14.6994 18.3943 16.3254 16.9185L13.2262 14.5657C12.3968 15.1325 11.2831 15.5282 9.82083 15.5282C7.22363 15.5282 5.01929 13.8493 4.23351 11.5285L4.11833 11.5381L1.08667 13.8375L1.04703 13.9455C2.66208 17.0896 5.97954 19.25 9.82083 19.25Z" fill="#34A853" />
                                        <path d="M4.23351 11.5285C4.02617 10.9297 3.90675 10.288 3.90675 9.62497C3.90675 8.96188 4.02674 8.32023 4.22317 7.72135L4.21768 7.59381L1.14803 5.25756L1.04759 5.30438C0.381948 6.60912 0 8.07428 0 9.62497C0 11.1757 0.381383 12.6407 1.04703 13.9455L4.23351 11.5285Z" fill="#FBBC05" />
                                        <path d="M9.82088 3.72164C11.6651 3.72164 12.9091 4.50233 13.6185 5.15474L16.3903 2.5025C14.688 0.951809 12.4726 0 9.82088 0C5.97957 0 2.66266 2.16024 1.04759 5.30438L4.22317 7.72135C5.01987 5.40066 7.22367 3.72164 9.82088 3.72164Z" fill="#EB4335" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="20" viewBox="0 0 17 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M15.4121 17.1597C15.9996 16.2597 16.2186 15.7997 16.6667 14.7897C13.361 13.5298 12.8333 8.79989 16.0991 6.98994C15.1034 5.72997 13.6995 5 12.3753 5C11.4194 5 10.7623 5.25 10.1748 5.48C9.67699 5.66999 9.22894 5.83997 8.67135 5.83997C8.07395 5.83997 7.54623 5.65 6.98865 5.45C6.38129 5.23001 5.74405 5 4.9475 5C3.46394 5 1.88081 5.90998 0.875176 7.46994C-0.53869 9.66988 -0.289768 13.7898 1.99034 17.3097C2.8068 18.5696 3.90205 19.9796 5.32587 19.9996C5.92328 20.0096 6.31159 19.8296 6.73973 19.6396C7.22762 19.4196 7.75532 19.1796 8.68131 19.1796C9.60729 19.1696 10.125 19.4196 10.6129 19.6396C11.0311 19.8296 11.4095 20.0096 11.9969 19.9996C13.4407 19.9796 14.5956 18.4196 15.4121 17.1597Z" fill="#010F1C" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12.1721 0C12.3314 1.09997 11.8833 2.18995 11.2959 2.94993C10.6686 3.76991 9.57333 4.40988 8.51791 4.36988C8.32873 3.30991 8.81661 2.21993 9.41402 1.48995C10.0811 0.689972 11.2062 0.0699982 12.1721 0Z" fill="#010F1C" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path d="M20 10C20 4.5 15.5 0 10 0C4.5 0 0 4.5 0 10C0 15 3.625 19.125 8.375 19.875V12.875H5.875V10H8.375V7.75C8.375 5.25 9.875 3.875 12.125 3.875C13.25 3.875 14.375 4.125 14.375 4.125V6.625H13.125C11.875 6.625 11.5 7.375 11.5 8.125V10H14.25L13.75 12.875H11.375V20C16.375 19.25 20 15 20 10Z" fill="#2151F9" />
                                    </svg>
                                </a>
                            </div>
                            <div class="aq-login-option-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.04202 0H0L5.97809 8.15716L0.38242 15H2.96778L7.19998 9.82455L10.958 14.9525H16L9.84822 6.55824L9.85911 6.57272L15.1559 0.0952909H12.5705L8.63704 4.90552L5.04202 0ZM2.78311 1.42858H4.35275L13.2169 13.5238H11.6472L2.78311 1.42858Z" fill="#141414" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalToggle3" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggle3" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="aq-login-wrapper">
                    <div class="aq-login-top text-center mb-30">
                        <h3 class="aq-login-title">Forgot password</h3>
                        <p>No worries, we’ll send you reset instructions.</p>
                    </div>
                    <div class="aq-login-option">
                        <div class="aq-login-input-wrapper">
                            <div class="aq-login-input-box">
                                <label class="aq-form-label">Your Email <span>*</span></label>
                                <input class="aq-form-control" type="email" placeholder="email@address.com">
                            </div>
                        </div>
                        <div class="aq-login-bottom-wrap text-center mb-20">
                            <button class="aq-login-btn w-100 mb-10">Reset Password</button>
                            <button class="aq-login-account color" data-bs-target="#exampleModalToggle" data-bs-toggle="modal"><span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                        <path d="M10.75 5.75H0.75M0.75 5.75L5.75 10.75M0.75 5.75L5.75 0.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span> Back to Log in</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- login modal -->

<!-- Modal -->
<div class="modal fade aq-product-modal" id="producQuickViewModal" role="dialog" tabindex="-1" aria-labelledby="producQuickViewModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="aq-product-modal-content">
                <button type="button" class="aq-product-modal-close-btn" data-bs-toggle="modal" data-bs-target="#producQuickViewModal"><i class="fa-regular fa-xmark"></i></button>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="aq-modal-slider-wrap">
                        <div class="swiper aq-modal-slider-active p-relative">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="aq-modal-slider">
                                        <img class="w-100" src="assets/img/fashion-1/product/product-1/front-img-1.jpg" alt="">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="aq-modal-slider">
                                        <img class="w-100" src="assets/img/fashion-1/product/product-2/front-img-1.jpg" alt="">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="aq-modal-slider">
                                        <img class="w-100" src="assets/img/fashion-1/product/product-3/front-img-1.jpg" alt="">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="aq-modal-slider">
                                        <img class="w-100" src="assets/img/fashion-1/product/product-4/front-img-1.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="aq-modal-slider-arrow">
                                <button class="aq-modal-prev">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                            <path d="M10.75 5.75H0.75M0.75 5.75L5.75 10.75M0.75 5.75L5.75 0.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                                <button class="aq-modal-next">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                            <path d="M0.75 5.75H10.75M10.75 5.75L5.75 0.75M10.75 5.75L5.75 10.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="aq-product-details-wrap pt-20">

                        <!-- product info  -->
                        <div class="aq-product-details-category"><span>Girls Clothes</span></div>
                        <h3 class="aq-product-details-title mb-10">Osette backpack Bags</h3>

                        <!-- inventory details  -->
                        <div class="tp-product-details-inventory">
                            <div class="aq-product-details-rating-wrapper d-flex align-items-center">
                                <div class="aq-product-details-rating-box d-flex align-items-center mb-10">
                                    <div class="aq-product-details-rating">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                                <path d="M6.6574 0L8.50892 4.4516L13.3148 4.83688L9.65322 7.9734L10.7719 12.6631L6.6574 10.15L2.5429 12.6631L3.66157 7.9734L0 4.83688L4.80587 4.4516L6.6574 0Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                                <path d="M6.6574 0L8.50892 4.4516L13.3148 4.83688L9.65322 7.9734L10.7719 12.6631L6.6574 10.15L2.5429 12.6631L3.66157 7.9734L0 4.83688L4.80587 4.4516L6.6574 0Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                                <path d="M6.6574 0L8.50892 4.4516L13.3148 4.83688L9.65322 7.9734L10.7719 12.6631L6.6574 10.15L2.5429 12.6631L3.66157 7.9734L0 4.83688L4.80587 4.4516L6.6574 0Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                                <path d="M6.6574 0L8.50892 4.4516L13.3148 4.83688L9.65322 7.9734L10.7719 12.6631L6.6574 10.15L2.5429 12.6631L3.66157 7.9734L0 4.83688L4.80587 4.4516L6.6574 0Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                                <path d="M6.6574 0L8.50892 4.4516L13.3148 4.83688L9.65322 7.9734L10.7719 12.6631L6.6574 10.15L2.5429 12.6631L3.66157 7.9734L0 4.83688L4.80587 4.4516L6.6574 0Z" fill="currentcolor" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="aq-product-details-reviews">
                                        <span>( 1 review )</span>
                                    </div>
                                </div>
                                <div class="aq-product-details-fomo-mesg mb-10">
                                    <span><i>🔥</i> 41 sold in last 16 hours</span>
                                </div>
                            </div>
                        </div>

                        <!-- price info  -->
                        <div class="aq-product-details-price-wrap mb-30">
                            <ins><span class="aq-product-details-price new-price">$160.00</span></ins>
                        </div>

                        <!-- product-variation -->
                        <div class="aq-product-details-size mb-20">
                            <h4 class="aq-product-details-title-sm mb-15"><label>Size:</label> M</h4>
                            <div class="aq-product-details-size-list">
                                <button>XS</button>
                                <button>S</button>
                                <button>L</button>
                                <button>M</button>
                            </div>
                        </div>

                        <!-- product-variation -->
                        <div class="aq-product-details-variation mb-30">
                            <h4 class="aq-product-details-title-sm mb-15">
                                <label>Color:</label> Chestnut
                            </h4>
                            <div class="aq-product-details-variation-wrap d-flex align-items-center">
                                <div class="aq-product-details-variation-item active">
                                    <img src="assets/img/fashion-1/product/product-1/front-img-1.jpg" alt="">
                                </div>
                                <div class="aq-product-details-variation-item">
                                    <img src="assets/img/fashion-1/product/product-1/front-img-2.jpg" alt="">
                                </div>
                                <div class="aq-product-details-variation-item">
                                    <img src="assets/img/fashion-1/product/product-1/front-img-3.jpg" alt="">
                                </div>
                            </div>
                        </div>

                        <!-- product-action -->
                        <div class="aq-product-details-action-wrapper mb-20">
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
                                <div class="aq-product-details-add-to-cart product-btn-style-2 d-flex align-items-center mb-10 w-100">
                                    <button class="aq-product-details-add-to-cart-btn aq-btn-black radius-30 w-100">Add To Cart</button>
                                    <button type="button" class="aq-product-action-btn aq-wishlist-btn aq-tooltip-top">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                                            <path d="M14.7197 1.52347C12.5744 0.244089 10.7019 0.759666 9.57712 1.58092C9.11591 1.91766 8.88531 2.08602 8.74963 2.08602C8.61396 2.08602 8.38336 1.91766 7.92215 1.58092C6.79733 0.759666 4.9249 0.244089 2.77958 1.52347C-0.0359114 3.20253 -0.67299 8.7418 5.82126 13.4151C7.05821 14.3052 7.67668 14.7502 8.74963 14.7502C9.82258 14.7502 10.4411 14.3052 11.678 13.4151C18.1723 8.7418 17.5352 3.20253 14.7197 1.52347Z" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>
                                        <span class="aq-tooltip-item">Wishlist</span>
                                    </button>
                                    <button type="button" class="aq-product-action-btn aq-compare-btn aq-tooltip-top">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none">
                                            <path d="M11.6755 5.91828L14.2612 3.33412M14.2612 3.33412L11.6755 0.75M14.2612 3.33412L1.74999 3.33374M3.33562 8.07153L0.75 10.6557L3.33562 13.2398M13.7724 10.75H1.26122" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <span class="aq-tooltip-item">Compare</span>
                                    </button>
                                </div>
                            </div>
                            <button class="aq-product-details-buy-now-btn aq-btn-black btn-red-bg  radius-30 w-100">Buy Now</button>
                        </div>

                        <!-- product view details btn -->
                        <a class="product-view-details-btn aq-line-anim" href="#">
                            View Full Details
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                    <path d="M0.75 5.75H10.75M10.75 5.75L5.75 0.75M10.75 5.75L5.75 10.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->

<!-- offcanvas area start -->
<div class="aq-offcanvas-wrap">
    <div class="aq-offcanvas-top d-flex align-items-center justify-content-between">
        <div class="aq-offcanvas-logo">
            <!-- <a href="#"><img width="115" src="assets/img/logo/logo.png" alt=""></a> -->
             <a href="{{ route('home') }}">
    <img width="115" src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo">
</a>
        </div>
        <div class="aq-offcanvas-close">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M10.75 0.75L0.75 10.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M0.75 0.75L10.75 10.75" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </div>
    </div>
    <div class="aq-offcanvas-menu-wrap">
        <div class="aq-offcanvas-menu">
            <nav></nav>
        </div>
    </div>
    <div class="aq-offcanvas-bottom">
        <div class="aq-offcanvas-btn-wrap d-flex justify-content-between align-items-center">
          <a class="aq-offcanvas-btn" href="{{ route('signin') }}">Login</a>
            <!-- <a class="aq-offcanvas-btn btn-black-bg" href="#">Wishlist</a> -->
        </div>
        <!-- <div class="d-flex align-items-center justify-content-between">
                <div class="aq-header-top-menu-item aq-header-lang p-relative">
                    <span class="aq-header-lang-toggle">English</span>
                    <ul>
                        <li>
                            <a href="#">Spanish</a>
                        </li>
                        <li>
                            <a href="#">Russian</a>
                        </li>
                        <li>
                            <a href="#">Portuguese</a>
                        </li>
                    </ul>
                </div>
                <div class="aq-header-top-menu-item aq-header-currency p-relative">
                    <span class="aq-header-currency-toggle">USD</span>
                    <ul>
                        <li>
                            <a href="#">EUR</a>
                        </li>
                        <li>
                            <a href="#">CHF</a>
                        </li>
                        <li>
                            <a href="#">GBP</a>
                        </li>
                        <li>
                            <a href="#">KWD</a>
                        </li>
                    </ul>
                </div>
            </div> -->
    </div>
</div>
<!-- offcanvas area end -->

<!-- Body Overlay -->
<div class="body-overlay"></div>
<!-- Body Overlay -->

<!-- bottom-sticky header -->
<div class="aq-bottom-menu d-xl-none d-lg-none">
    <div class="container">
        <div class="row row-cols-4">
            <div class="col">
                <a href="{{ url('/') }}">
                    <div class="aq-bottom-menu-item">
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                                <path d="M14.6336 6.77452L8.38359 0.374602C8.1492 0.13474 7.83138 0 7.5 0C7.16862 0 6.8508 0.13474 6.61641 0.374602L0.366414 6.77452C0.249777 6.89307 0.157319 7.03418 0.0944167 7.18964C0.0315145 7.34511 -0.000577075 7.51183 7.85428e-06 7.68011V15.36C7.85428e-06 15.5297 0.0658559 15.6925 0.183066 15.8126C0.300276 15.9326 0.459247 16 0.625007 16H5.625C5.79076 16 5.94973 15.9326 6.06694 15.8126C6.18415 15.6925 6.25 15.5297 6.25 15.36V10.8801H8.75V15.36C8.75 15.5297 8.81585 15.6925 8.93306 15.8126C9.05027 15.9326 9.20924 16 9.375 16H14.375C14.5408 16 14.6997 15.9326 14.8169 15.8126C14.9341 15.6925 15 15.5297 15 15.36V7.68011C15.0006 7.51183 14.9685 7.34511 14.9056 7.18964C14.8427 7.03418 14.7502 6.89307 14.6336 6.77452ZM13.75 14.72H10V10.2401C10 10.0703 9.93415 9.90755 9.81694 9.78753C9.69973 9.66751 9.54076 9.60008 9.375 9.60008H5.625C5.45924 9.60008 5.30027 9.66751 5.18306 9.78753C5.06585 9.90755 5 10.0703 5 10.2401V14.72H1.25001V7.68011L7.5 1.28019L13.75 7.68011V14.72Z" fill="#343330" />
                            </svg>
                        </i>
                        <span>Home</span>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ url('/sign-in') }}">
                    <div class="aq-bottom-menu-item">
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                                <path d="M15.9093 14.0873C14.7389 12.1146 12.9352 10.7001 10.8303 10.0295C11.8715 9.42526 12.6804 8.50449 13.1329 7.40862C13.5854 6.31276 13.6563 5.10239 13.3349 3.9634C13.0135 2.82441 12.3174 1.81978 11.3537 1.10378C10.3899 0.387776 9.2117 0 8 0C6.7883 0 5.6101 0.387776 4.64633 1.10378C3.68257 1.81978 2.98653 2.82441 2.6651 3.9634C2.34368 5.10239 2.41464 6.31276 2.8671 7.40862C3.31955 8.50449 4.12848 9.42526 5.16965 10.0295C3.06476 10.6993 1.26112 12.1138 0.0907097 14.0873C0.0477887 14.1555 0.0193195 14.2314 0.00698187 14.3106C-0.00535579 14.3897 -0.00131202 14.4704 0.0188746 14.548C0.0390612 14.6256 0.0749818 14.6984 0.124517 14.7623C0.174052 14.8261 0.236198 14.8796 0.307289 14.9196C0.37838 14.9597 0.456975 14.9854 0.538437 14.9954C0.6199 15.0053 0.702579 14.9992 0.781598 14.9775C0.860616 14.9558 0.934373 14.9189 0.998516 14.8689C1.06266 14.819 1.11589 14.757 1.15507 14.6866C2.6029 12.2472 5.16197 10.7907 8 10.7907C10.838 10.7907 13.3971 12.2472 14.8449 14.6866C14.8841 14.757 14.9373 14.819 15.0015 14.8689C15.0656 14.9189 15.1394 14.9558 15.2184 14.9775C15.2974 14.9992 15.3801 15.0053 15.4616 14.9954C15.543 14.9854 15.6216 14.9597 15.6927 14.9196C15.7638 14.8796 15.8259 14.8261 15.8755 14.7623C15.925 14.6984 15.9609 14.6256 15.9811 14.548C16.0013 14.4704 16.0054 14.3897 15.993 14.3106C15.9807 14.2314 15.9522 14.1555 15.9093 14.0873ZM3.69646 5.39639C3.69646 4.56657 3.94886 3.7554 4.42174 3.06543C4.89462 2.37547 5.56674 1.83771 6.35311 1.52015C7.13948 1.2026 8.00478 1.11951 8.83958 1.2814C9.67438 1.44329 10.4412 1.84288 11.0431 2.42965C11.6449 3.01641 12.0548 3.764 12.2208 4.57786C12.3869 5.39173 12.3017 6.23533 11.976 7.00197C11.6502 7.76862 11.0986 8.42388 10.3909 8.8849C9.6832 9.34592 8.85116 9.59199 8 9.59199C6.85901 9.5908 5.76509 9.14838 4.95829 8.36181C4.15148 7.57524 3.69768 6.50876 3.69646 5.39639Z" fill="#343330" />
                            </svg>
                        </i>
                        <span>Account</span>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="#" class="aq-search-toggle">
                    <div class="aq-bottom-menu-item">
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 18 18" fill="none">
                                        <path d="M16.7495 16.75L12.8828 12.8833M14.9722 7.86111C14.9722 11.7885 11.7885 14.9722 7.86111 14.9722C3.93375 14.9722 0.75 11.7885 0.75 7.86111C0.75 3.93375 3.93375 0.75 7.86111 0.75C11.7885 0.75 14.9722 3.93375 14.9722 7.86111Z" stroke="#144110" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                        </i>
                        <span>Search</span>
                    </div>
                </a>
            </div>
            <!-- <div class="col">
                    <div class="aq-bottom-menu-item">
                        <button class="p-relative">
                            <span class="count-box">3</span>
                            <i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="15" viewBox="0 0 18 15" fill="none">
                                    <path d="M13.0179 0C11.3585 0 9.90563 0.693914 9 1.86685C8.09437 0.693914 6.64152 0 4.98214 0C3.66125 0.00144779 2.39489 0.512355 1.46088 1.42064C0.52687 2.32892 0.00148881 3.56039 0 4.84489C0 10.3149 8.34027 14.7425 8.69545 14.9254C8.78906 14.9744 8.8937 15 9 15C9.1063 15 9.21094 14.9744 9.30455 14.9254C9.65973 14.7425 18 10.3149 18 4.84489C17.9985 3.56039 17.4731 2.32892 16.5391 1.42064C15.6051 0.512355 14.3387 0.00144779 13.0179 0ZM9 13.6595C7.53268 12.828 1.28571 9.04041 1.28571 4.84489C1.28699 3.89193 1.67684 2.97835 2.36978 2.3045C3.06272 1.63065 4.00218 1.25154 4.98214 1.25029C6.54509 1.25029 7.85732 2.05986 8.40536 3.36017C8.45379 3.47483 8.53618 3.57289 8.64206 3.64191C8.74794 3.71093 8.87253 3.74778 9 3.74778C9.12747 3.74778 9.25206 3.71093 9.35794 3.64191C9.46382 3.57289 9.54621 3.47483 9.59464 3.36017C10.1427 2.05752 11.4549 1.25029 13.0179 1.25029C13.9978 1.25154 14.9373 1.63065 15.6302 2.3045C16.3232 2.97835 16.713 3.89193 16.7143 4.84489C16.7143 9.03416 10.4657 12.8272 9 13.6595Z" fill="#343330" />
                                </svg>
                            </i>
                        </button>
                        <span>Wishlist</span>
                    </div>
                </div> -->
            <div class="col">
                <div class="aq-bottom-menu-item aq-cart-btn">
                    <button class="p-relative">
                        <span class="count-box">3</span>
                        <i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 17 14" fill="none">
                                <path d="M15.6923 0H1.30769C0.960871 0 0.628254 0.13409 0.383014 0.372773C0.137774 0.611456 0 0.935179 0 1.27273V12.7273C0 13.0648 0.137774 13.3885 0.383014 13.6272C0.628254 13.8659 0.960871 14 1.30769 14H15.6923C16.0391 14 16.3717 13.8659 16.617 13.6272C16.8622 13.3885 17 13.0648 17 12.7273V1.27273C17 0.935179 16.8622 0.611456 16.617 0.372773C16.3717 0.13409 16.0391 0 15.6923 0ZM15.6923 12.7273H1.30769V1.27273H15.6923V12.7273ZM12.4231 3.81818C12.4231 4.83083 12.0098 5.802 11.274 6.51804C10.5383 7.23409 9.54046 7.63636 8.5 7.63636C7.45954 7.63636 6.46169 7.23409 5.72597 6.51804C4.99025 5.802 4.57692 4.83083 4.57692 3.81818C4.57692 3.64941 4.64581 3.48755 4.76843 3.3682C4.89105 3.24886 5.05736 3.18182 5.23077 3.18182C5.40418 3.18182 5.57049 3.24886 5.69311 3.3682C5.81573 3.48755 5.88462 3.64941 5.88462 3.81818C5.88462 4.49328 6.16016 5.14072 6.65064 5.61809C7.14112 6.09546 7.80636 6.36364 8.5 6.36364C9.19364 6.36364 9.85888 6.09546 10.3494 5.61809C10.8398 5.14072 11.1154 4.49328 11.1154 3.81818C11.1154 3.64941 11.1843 3.48755 11.3069 3.3682C11.4295 3.24886 11.5958 3.18182 11.7692 3.18182C11.9426 3.18182 12.109 3.24886 12.2316 3.3682C12.3542 3.48755 12.4231 3.64941 12.4231 3.81818Z" fill="#343330" />
                            </svg>
                        </i>
                    </button>
                    <span>Cart</span>
                </div>
            </div>
        </div>
    </div>
</div>




<header>

    <!-- header area start -->
    <div class="grc-header-ptb" data-bg-color="#C9E4F8">
        <div class="container-fluid">
            <div class="grc-header-main-wrap">
                <div class="row align-items-center grc-header-main-wrap-row">
                    <div class="col-lg-2 col-md-2 col-6">
                        <div class="aq-header-logo">

                            <a href="{{ route('home') }}">
                                <img data-width="130" src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6  d-none d-md-none d-lg-block">
                        <div class="grc-header-search-wrap">
                            <div class="grc-header-search p-relative">
                                                                    <input type="text" id="searchInput" autocomplete="off" placeholder="Search for ...">

                                <span class="grc-header-search-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M16.7495 16.75L12.8828 12.8833M14.9722 7.86111C14.9722 11.7885 11.7885 14.9722 7.86111 14.9722C3.93375 14.9722 0.75 11.7885 0.75 7.86111C0.75 3.93375 3.93375 0.75 7.86111 0.75C11.7885 0.75 14.9722 3.93375 14.9722 7.86111Z" stroke="#144110" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <!-- <button class="grc-header-search-btn">
                              Search
                           </button> -->
                                <!-- Suggestions -->
                                <div class="search-suggestions" id="suggestions"></div>

                            </div>


                        </div>
                    </div>
                    <div class="col-lg-4 col-md-10 col-6">
                        <div class="aq-header-right-options grc-header-right-option text-end">
                            <ul>
                                <li class="aq-header-top-account d-lg-block d-md-none d-none d-md-inline-flex">
                                    <div class="aq-header-top-account-item">
                                        <a class="grc-option-style" href="{{ url('/sign-in') }}">
                                            <i>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="20" viewBox="0 0 17 20" fill="none">
                                                    <path d="M16.212 18.75C16.212 15.267 12.747 12.45 8.481 12.45C4.215 12.45 0.75 15.267 0.75 18.75M12.9805 5.25C12.9805 7.73528 10.9657 9.75 8.48047 9.75C5.99519 9.75 3.98047 7.73528 3.98047 5.25C3.98047 2.76472 5.99519 0.75 8.48047 0.75C10.9657 0.75 12.9805 2.76472 12.9805 5.25Z" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </i>
                                            <span>Account</span>
                                        </a>

                                    </div>
                                </li>
                                <!-- <li class="aq-header-top-wishlist d-none d-xl-inline-flex">
                                        <button class="grc-option-style aq-wishlist-btn">
                                            <span class="count-box">2</span>
                                            <i>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none">
                                                    <path d="M6.50726 4.80303C5.44195 5.14334 4.68503 6.09974 4.59044 7.22502M10.4856 18.6038C12.6562 17.2679 14.6755 15.6957 16.5073 13.9152C17.7951 12.633 18.7756 11.0698 19.3735 9.3454C20.4494 6.00032 19.1927 2.17084 15.6755 1.03753C13.827 0.442448 11.8081 0.782566 10.2505 1.95149C8.69225 0.783989 6.67412 0.443991 4.82552 1.03753C1.30833 2.17084 0.0425004 6.00032 1.11845 9.3454C1.71636 11.0698 2.69679 12.633 3.98465 13.9152C5.81647 15.6957 7.83575 17.2679 10.0064 18.6038L10.2414 18.75L10.4856 18.6038Z" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </i>
                                        </button>
                                    </li> -->

                                <li class="aq-header-top-cart aq-cart-btn d-lg-block d-none d-md-none d-md-inline-flex ">
                                    <div class="aq-header-top-account-item alternet">
                                        <button class="grc-option-style alternet">
                                            <!-- <span class="count-box">3</span> -->
                                            <i>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                                    <path d="M5.48681 5.07041C5.48681 2.68433 7.4211 0.750039 9.80717 0.750039C10.9562 0.74517 12.0598 1.1982 12.874 2.00895C13.6882 2.81971 14.1459 3.92139 14.1458 5.07041M6.84107 9.57384H6.88684M12.6721 9.57388H12.7179M5.62368 19.972H13.9715C17.0379 19.972 19.3903 18.8645 18.7221 14.4068L17.944 8.3656C17.5321 6.14134 16.1134 5.29008 14.8685 5.29008H4.69004C3.42688 5.29008 2.0905 6.20542 1.61453 8.3656L0.836493 14.4068C0.268988 18.361 2.55732 19.972 5.62368 19.972Z" stroke="currentcolor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </i>
                                            <span>$0.00</span>
                                            <span> (0)</span>
                                        </button>
                                    </div>
                                </li>
                                <li class="aq-header-top-bar d-lg-none">
                                    <button class="grc-header-bar aq-offcanvas-toggle">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="16" viewBox="0 0 32 16" fill="none">
                                                <path d="M31 8H1M31 1H1M31 15H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="aq-header-bottom-area d-none d-xl-block p-relative" data-bg-color="#316828">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="aq-header-menu aq-header-dropdown text-start">
                        <nav class="aq-mobile-menu-active">
                            <ul>
                                <li>
                                    <a href="{{ url('/') }}">Home</a>
                                </li>


                                <li class="has-dropdown">
                                    <a href="{{ url('/our-menu') }}">Our Menu</a>
                                    <ul class="aq-submenu submenu">

                                        <li class="has-dropdown">
                                            <a href="{{ url('/our-menu') }}">Fresh meals</a>
                                            <ul class="aq-submenu submenu">
                                                <li><a href="{{ url('/our-menu') }}">Standard meals </a></li>
                                                <li><a href="{{ url('/our-menu') }}">Premium meals </a></li>
                                                <li><a href="{{ url('/our-menu') }}">Keto meals </a></li>
                                                <li><a href="{{ url('/our-menu') }}">Vegetarian and vegan meals </a></li>
                                                <!-- <li><a href="#">Protein packs and breakfast </a></li>
                                                    <li><a href="#">Fruit and vegetable boxes </a></li> -->

                                            </ul>
                                        </li>
                                        <li><a href="{{ url('/our-menu') }}">Frozen meals </a></li>
                                        <li> <a href="{{ url('/weekly-meal-plan') }}">Weekly meal plan</a></li>


                                        <!-- <li class="has-dropdown">
                                                <a href="#">Weekly meal plan</a>
                                                <ul class="aq-submenu submenu">
                                                    <li><a href="#">Standard meals </a></li>
                                                    <li><a href="#">Premium meals </a></li>
                                                    <li><a href="#">Keto meals </a></li>
                                                    <li><a href="#">Vegetarian and vegan meals </a></li>
                                                    <li><a href="#">Protein packs and breakfast </a></li>
                                                    <li><a href="#">Fruit and vegetable boxes </a></li>

                                                </ul>
                                            </li> -->
                                        <li>
                                            <a href="{{ url('/our-menu') }}">Chia puddings</a>
                                        </li>
                                        <li>
                                            <a href="{{ url('/our-menu') }}">Bites & boosters </a>
                                        </li>
                                       

                                        <li class="has-dropdown">
                                            <a href="#">Protein packs and breakfast</a>
                                            <ul class="aq-submenu submenu">
                                                <li><a href="{{ url('/protein-packs') }}">Protein Packs </a></li>
                                                <li><a href="{{ url('/veg-and-carb-packs') }}">Veg and Carb Packs </a></li>
                                                <li><a href="{{ url('/non-veg-protien') }}">Build your Own Protein Size </a></li>
                                                <li><a href="{{ url('/protein-size') }}">Build your Own Veg Size </a></li>
                                            </ul>
                                        </li>

                                        <li>
                                           <a href="{{ url('/fruit-and-veggie-boxes') }}">Fruit and veggie boxes </a>
                                        </li>

                                    </ul>
                                </li>

                                <li>
                                    <a href="{{ url('/build-meal') }}">Build your own meal </a>
                                </li>


                                <li class="has-dropdown">
                                    <a href="#"> Delivery & pickup</a>
                                    <ul class="aq-submenu submenu">
                                        <li><a href="">Home Delivery</a></li>

                                        <li class="has-dropdown">
                                            <a href="">Locations </a>
                                            <ul class="aq-submenu submenu">
                                                <li><a href="{{ url('#') }}">Eden Terrace</a></li>

                                            </ul>
                                        </li>
                                        <li><a href="{{ url('/instore-pick-up') }}">Instore Pick Up</a></li>
                                        <li><a href="{{ url('/how-it-work') }}">How it works</a></li>
                                        <li>  <a href="{{ url('/faq') }}">FAQS</a></li>

                                    </ul>
                                </li>


                                <li>
                                    <a href="{{ url('/about-us') }}">About</a>
                                </li>

                                <li>
                                     <a href="{{ url('/contact-us') }}">Contact</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="location-menu-main-div ">
                        <div class="location-menu">
                            <div>
                                <img src="assets/img/icons/home.svg" class="img-fluid" />
                            </div>
                            <div class="location-menu-content">
                                 <a href="{{ url('#') }}">
                                <span>My store  |  Closing at 5pm</span>
                             
    <p>Eden Terrace</p>
</a>
                            </div>
                        </div>
                        <div class="location-menu">
                            <div>
                                <img src="assets/img/icons/delivery.svg" class="img-fluid" />
                            </div>
                            <div class="location-menu-content">
                                <span>Home Delivery</span>
                                <p>Across New Zealand</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- header area end -->

</header>


<main>