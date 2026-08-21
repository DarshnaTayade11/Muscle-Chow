<footer class="footer-section">

    <!-- Top Curve -->
    <div class="footer-curve">
        <svg viewBox="0 0 1440 180" preserveAspectRatio="none">
            <path fill="#ffffff"
                d="M0,55
                   C170,5 420,5 620,40
                   C860,85 1010,150 1230,130
                   C1340,120 1405,90 1440,70
                   L1440,0
                   L0,0
                   Z">
            </path>
        </svg>
    </div>

    <div class="container">

        <!-- Newsletter -->
        <div class="newsletter-box">

            <h2>Sign up for our newsletter</h2>

            <form class="newsletter-form">

                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email">
                    <button type="submit">Submit</button>
                </form>
            </form>

            <p>
                Get access to healthy information, online only discounts plus reminders to place your order.
            </p>

        </div>

        <div class="row footer-main">

            <!-- Logo -->
            <div class="col-lg-5 col-md-4 col-sm-12">
                <div class="footer-links">
                     <a href="{{ route('home') }}">
                                <img data-width="130" src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo">
                            </a>
                    <!-- <a href="index.php">
                        <img src="assets/img/logo/logo.png" class="footer-logo">
                    </a> -->
                    <p class="footer-desc">
                        FRESH & HEALTHY MEALS DELIVERED TO YOUR DOOR OR WORKPLACE.
                    </p>
                    <div class="aq-footer-widget-social-box mb-3">
                        <!-- <h4 class="aq-footer-widget-social-title mb-10">Follow Us On</h4> -->
                        <div class="aq-footer-widget-social">
                            <!-- <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M9.52217 6.77491L15.4785 0H14.0671L8.89516 5.88256L4.76437 0H0L6.24656 8.89547L0 16H1.41155L6.87321 9.78782L11.2356 16H16L9.52183 6.77491H9.52217ZM7.58887 8.97384L6.95596 8.08805L1.92015 1.03974H4.0882L8.15216 6.72795L8.78507 7.61374L14.0677 15.0075H11.8997L7.58887 8.97418V8.97384Z" fill="currentcolor"></path>
                                </svg>
                            </a> -->


                            <a href="https://www.facebook.com/musclechow" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook-f"></i>
                            </a>

                            <a href="https://www.instagram.com/musclechow/" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-instagram fa-lg"></i>
                            </a>

                            <a href="https://www.linkedin.com/company/musclechow/" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Links -->
            <div class="col-lg-3 col-md-3 col-sm-12">
                <div class="footer-links">
                    <h4>Quick Links</h4>

                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about-us') }}">About</a></li>
                        <li><a href="{{ url('/our-menu') }}">Menu</a></li>
                        <li><a href="{{ url('/build-meal') }}">Meal Plan</a></li>
                        <li><a href="{{ url('/contact-us') }}">Contact Us</a></li>
                    </ul>
                </div>


            </div>

            <!-- Contact -->
            <div class="col-lg-4 col-md-4 col-sm-12">

                <h4>Get In Touch</h4>

                <div class="aq-footer-widget footer-col-6-1 mb-90">
                    <div class="aq-footer-contact-wrap">
                        <div class="aq-footer-contact-item d-flex align-items-start">
                            <span>
                                <i class="fa fa-map-marker"></i>
                            </span>
                            <a href="">6 Charlotte Street, Eden Terrace.</a>
                        </div>
                        <div class="aq-footer-contact-item d-flex align-items-start">
                            <span>
                                <i class="fa fa-phone"></i>
                            </span>
                            <a href="">
                                Sales: 021 259 0824
                            </a>
                        </div>
                        <div class="aq-footer-contact-item d-flex align-items-start">
                            <span>
                                <i class="fa fa-phone"></i>
                            </span>
                            <a href="tel:+64212590824">
                                Contact: +64 21 259 0824
                            </a>
                        </div>
                        <div class="aq-footer-contact-item d-flex align-items-start">
                            <span>
                                <i class="fa fa-envelope"></i>
                            </span>
                            <a href="mailto:hello@musclechow.co.nz">
                                hello@musclechow.co.nz
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</footer>
<div class="aq-copyright-area">
    <div class="container">
        <div class="aq-copyright-border pt-15 pb-10">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-7 col-md-12">
                    <div class="aq-copyright-text text-center text-md-start pb-20">
                        <p class="mb-0">© 2026 Muscle Chow. All Rights Reserved. Designed By : <a href="https://sirsonite.com" target="_blank">Sirsonite Solutions Pvt. Ltd.</a></p>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 col-md-12">
                    <div class="aq-copyright-payment  text-center text-md-end pb-20">
                        <a href="{{url('/terms-conditions')}}">Terms & Conditions |</a>
                        <a href="{{url('/privacy-policy')}}">Privacy Policy |</a>
                        <a href="{{url('/return-refund')}}">Refund & Returns Policy </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>






<!-- ------------------------- cart modal----------------- -->
<div class="modal fade cart-popup-modal" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Close Button -->
            <button type="button"
                class="btn-close popup-close changesize"
                data-bs-dismiss="modal"
                aria-label="Close">
            </button>

            <div class="modal-body">

                <h5 class="popup-title">
                    Added to cart Successfully !
                </h5>

                <div class="product-box">
                    <div class="product-img">
                        <img src="{{ asset('assets/img/product/Asian Stir Fried Rice.jpg') }}" alt="">
                    </div>

                    <div class="product-content1">
                        <h6>Honey Mustard Roast Pork</h6>
                        <h3>$344.05</h3>
                    </div>
                </div>

                <a href="{{ url('/cart') }}" class="btn-cart">
                    VIEW CART
                </a>

                <!-- <button type="button"
                    class="btn btn-outline-success btn-lg btn-continue w-100"
                    data-bs-dismiss="modal">
                    GO TO SHOP
                </button> -->
                <a href="{{ route('our-menu') }}" class="btn btn-outline-success btn-lg btn-continue w-100">
    GO TO SHOP
</a>

            </div>

        </div>
    </div>
</div>


<!-- login modal -->
   <div class="aq-login-modal-style">
      <div class="modal fade" id="add-address" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggle" tabindex="-1">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="aq-login-wrapper">
                  <div class="modal-content">
            <div class="modal-body ff-address-modal-body">

                <h5 class="mb-4"> Add New Address</h5>
                <form>
                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">Full Name</label>
                        <input type="text"
                               class="ff-address-modal-input"
                               placeholder="e.g. John Doe">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">Street Address</label>
                        <input type="text"
                               class="ff-address-modal-input"
                               placeholder="123 Queen Street">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">
                            Apartment, Suite, etc. (Optional)
                        </label>

                        <input type="text"
                               class="ff-address-modal-input"
                               placeholder="Apartment 4B">
                    </div>

                    <div class="ff-address-modal-row">

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">City</label>
                            <input type="text"
                                   class="ff-address-modal-input"
                                   placeholder="Auckland">
                        </div>

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">State</label>

                            <select class="ff-address-modal-select">
                                <option value="" selected disabled>Choose region</option>
                                <option>Auckland</option>
                                <option>Bay of Plenty</option>
                                <option>Canterbury</option>
                                <option>Gisborne</option>
                                <option>Hawke's Bay</option>
                                <option>Manawatū-Whanganui</option>
                                <option>Marlborough</option>
                                <option>Nelson</option>
                                <option>Northland</option>
                                <option>Otago</option>
                                <option>Southland</option>
                                <option>Taranaki</option>
                                <option>Tasman</option>
                                <option>Waikato</option>
                                <option>Wellington</option>
                                <option>West Coast</option>
                            </select>
                        </div>

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">Zip Code</label>
                            <input type="text"
                                   class="ff-address-modal-input"
                                   placeholder="1010">
                        </div>

                    </div>

                    <div class="ff-address-modal-field ff-address-modal-phone">
                        <label class="ff-address-modal-label">Phone</label>
                        <input type="tel"
                               class="ff-address-modal-input"
                               placeholder="+64 21 123 4567">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">
                            Delivery Instructions
                        </label>

                        <textarea rows="2"
                                  class="ff-address-modal-textarea"
                                  placeholder="Leave at the front desk or with the concierge..."></textarea>
                    </div>

                    <div class="ff-address-modal-actions">
                        <button type="submit" class="ff-address-modal-save">
                            Save Address
                        </button>

                        <button type="button"
                                class="ff-address-modal-cancel"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>

            </div>
        </div>
               </div>
            </div>
         </div>
      </div>
    
   </div>
   <!-- login modal -->



  <div class="aq-login-modal-style">
      <div class="modal fade" id="edit-address" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggle" tabindex="-1">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="aq-login-wrapper">
                  <div class="modal-content">
            <div class="modal-body ff-address-modal-body">

                <h5 class="mb-4"> Edit Address</h5>
                 <form>
                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">Full Name</label>
                        <input type="text"
                               class="ff-address-modal-input"
                               value="Shital Sirsonite">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">Street Address</label>
                        <input type="text"
                               class="ff-address-modal-input"
                               value="124 Performance Way">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">
                            Apartment, Suite, etc. (Optional)
                        </label>

                        <input type="text"
                               class="ff-address-modal-input"
                               value="Suite 405, Athletics Park">
                    </div>

                    <div class="ff-address-modal-row">

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">City</label>
                            <input type="text"
                                   class="ff-address-modal-input"
                                   value="Auckland">
                        </div>

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">State</label>

                            <select class="ff-address-modal-select">
                                <option selected>Auckland</option>
                                <option>Bay of Plenty</option>
                                <option>Canterbury</option>
                                <option>Gisborne</option>
                                <option>Hawke's Bay</option>
                                <option>Manawatū-Whanganui</option>
                                <option>Marlborough</option>
                                <option>Nelson</option>
                                <option>Northland</option>
                                <option>Otago</option>
                                <option>Southland</option>
                                <option>Taranaki</option>
                                <option>Tasman</option>
                                <option>Waikato</option>
                                <option>Wellington</option>
                                <option>West Coast</option>
                            </select>
                        </div>

                        <div class="ff-address-modal-field">
                            <label class="ff-address-modal-label">Zip Code</label>
                            <input type="text"
                                   class="ff-address-modal-input"
                                   value="1010">
                        </div>

                    </div>

                    <div class="ff-address-modal-field ff-address-modal-phone">
                        <label class="ff-address-modal-label">Phone</label>
                        <input type="tel"
                               class="ff-address-modal-input"
                               value="+64 21 123 4567">
                    </div>

                    <div class="ff-address-modal-field">
                        <label class="ff-address-modal-label">
                            Delivery Instructions
                        </label>

                        <textarea rows="2"
                                  class="ff-address-modal-textarea">Leave at the front desk.</textarea>
                    </div>

                    <div class="ff-address-modal-actions">
                        <button type="submit" class="ff-address-modal-save">
                            Update Address
                        </button>

                        <button type="button"
                                class="ff-address-modal-cancel"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>

            </div>
        </div>
               </div>
            </div>
         </div>
      </div>
    
   </div>




<!-- ===========footer scroller======================== -->
<div class="order-cutoff-bar" id="orderCutoffBar">
    <div class="container">
        <p class="mb-0">
            ORDER CUTOFF SUNDAY 1PM - FOR MONDAY DELIVERY; 
            CUTOFF TUESDAY 1PM - FOR WEDNESDAY DELIVERY; 
            CUTOFF THURSDAY 1PM - FOR FRIDAY DELIVERY
            <button type="button" class="order-dismiss-btn" onclick="closeCutoffBar()">
                Dismiss
            </button>
        </p>
    </div>
</div>
<script>
    function closeCutoffBar() {
        document.getElementById("orderCutoffBar").style.display = "none";
        document.body.style.paddingBottom = "0";
    }
</script>



<!-- Success Modal -->
<div class="modal fade" id="couponSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content aq-success-modal">

            <div class="modal-body">

                <div class="aq-success-icon">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h3 class="aq-success-title">
                    Coupon Applied Successfully!
                </h3>

                <p class="aq-success-text">
                    Congratulations! Your discount has been applied
                    to this order.
                </p>

                <div class="aq-coupon-badge">
                    <i class="bi bi-check-lg"></i>
                    FOOD20
                </div>

                <div class="aq-price-summary">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Previous Total</span>
                        <strong>₹699</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2 aq-discount-row">
                        <span>Discount</span>
                        <strong>-₹140</strong>
                    </div>

                    <div class="d-flex justify-content-between aq-total-row">
                        <span>New Total</span>
                        <strong>₹559</strong>
                    </div>

                </div>

                <button type="button"
                    class="btn aq-checkout-btn w-100"
                    data-bs-dismiss="modal">
                    Continue to Checkout
                </button>

            </div>

        </div>
    </div>
</div>


<!-- order conform -->

<div class="modal fade" id="ordersuccess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content aq-success-modal">

            <div class="modal-body">



                <h3 class="aq-success-title">
                    Order Confirmed!
                </h3>

                <p class="aq-success-text">
                    Thanks for your order. We've sent a confirmation to <span>Your email.</span>
                </p>



                <div class="aq-price-summary">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Order total</span>
                        <strong>$344.05</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2 ">
                        <span>Order#</span>
                        <strong>MC-10389</strong>
                    </div>



                </div>

                <button type="button"
                    class="btn aq-checkout-btn w-100"
                    data-bs-dismiss="modal">
                    Continue Shopping
                </button>

            </div>

        </div>
    </div>
</div>
<!-- ===========footer scroller-end======================== -->


<script>
    const dishes = [{
            name: "Chicken Protein Bowl",
            tag: "chicken rice bowl protein healthy",
            image: "assets/img/product/meal1.jpg"
        },
        {
            name: "Greek Chicken Wrap",
            tag: "chicken wrap greek fresh",
            image: "assets/img/product/meal2.jpg"
        },
        {
            name: "Beef Stir Fry",
            tag: "beef stir fry spicy",
            image: "assets/img/product/meal3.jpg"
        },
        {
            name: "Salmon Salad",
            tag: "salmon salad healthy",
            image: "assets/img/product/meal4.jpg"
        },
        {
            name: "Veggie Power Plate",
            tag: "veggie healthy plate",
            image: "assets/img/product/build-meal1.jpg"
        },
        {
            name: "Turkey Meal Prep",
            tag: "turkey meal prep protein",
            image: "assets/img/product/build-meal2.jpg"
        }
    ];

    const input = document.getElementById("searchInput");
    const suggestionBox = document.getElementById("suggestions");

    function renderSuggestions(value) {
        if (!input || !suggestionBox) return;

        const searchValue = value.toLowerCase().trim();

        if (searchValue === "") {
            suggestionBox.style.display = "none";
            suggestionBox.innerHTML = "";
            return;
        }

        const filtered = dishes.filter(dish => {
            const haystack = `${dish.name} ${dish.tag}`.toLowerCase();
            return haystack.includes(searchValue);
        });

        if (filtered.length === 0) {
            suggestionBox.innerHTML = '<div class="search-item">No dish found</div>';
            suggestionBox.style.display = "block";
            return;
        }

        suggestionBox.innerHTML = filtered.map(dish => `
            <a href="our-menu.php" class="search-item">
                <img src="${dish.image}" alt="${dish.name}">
                <div class="search-info">
                    <h5>${dish.name}</h5>
                    <p>Healthy meal option</p>
                </div>
            </a>
        `).join("");
        suggestionBox.style.display = "block";
    }

    if (input) {
        input.addEventListener("input", function() {
            renderSuggestions(this.value);
        });
    }

    document.addEventListener("click", function(e) {
        if (!e.target.closest(".grc-header-search")) {
            if (suggestionBox) {
                suggestionBox.style.display = "none";
            }
        }
    });
</script>
<script>
    $('[data-fancybox="product-detail-img"]').fancybox({
        buttons: [
            "slideShow",
            "thumbs",
            "zoom",
            "fullScreen",
            "close"
        ],
        loop: false,
        protect: true
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ccPaymentRadios = document.querySelectorAll(".cc-payment-radio");
        const ccPaymentCards = document.querySelectorAll("[data-cc-method-card]");
        const ccPaymentPanels = document.querySelectorAll("[data-cc-panel]");
        const ccUpiButtons = document.querySelectorAll(".cc-payment-upi-button");

        function ccUpdatePaymentMethod() {
            const ccSelected = document.querySelector(".cc-payment-radio:checked");

            if (!ccSelected) {
                return;
            }

            const ccSelectedValue = ccSelected.value;

            ccPaymentCards.forEach(function(ccCard) {
                ccCard.classList.toggle(
                    "cc-payment-method-active",
                    ccCard.getAttribute("data-cc-method-card") === ccSelectedValue
                );
            });

            ccPaymentPanels.forEach(function(ccPanel) {
                ccPanel.classList.toggle(
                    "cc-payment-panel-active",
                    ccPanel.getAttribute("data-cc-panel") === ccSelectedValue
                );
            });
        }

        ccPaymentRadios.forEach(function(ccRadio) {
            ccRadio.addEventListener("change", ccUpdatePaymentMethod);
        });

        ccUpiButtons.forEach(function(ccButton) {
            ccButton.addEventListener("click", function() {
                ccUpiButtons.forEach(function(ccItem) {
                    ccItem.classList.remove("cc-payment-upi-active");
                });

                ccButton.classList.add("cc-payment-upi-active");
            });
        });

        ccUpdatePaymentMethod();
    });
</script>
<script>
    document.getElementById('searchProduct').addEventListener('keyup', function() {

        let value = this.value.toLowerCase();

        document.querySelectorAll('.product-item').forEach(function(item) {

            let product = item.getAttribute('data-name').toLowerCase();

            if (product.includes(value)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }

        });

    });
</script>

<!-- JS here -->
<script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
<script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
<script src="{{ asset('assets/js/nice-select.js') }}"></script>
<script src="{{ asset('assets/js/purecounter.js') }}"></script>
<script src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
<script src="{{ asset('assets/js/lazysize.min.js') }}"></script>
<script src="{{ asset('assets/js/slider-active.js') }}"></script>
<script src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
<script src="{{ asset('assets/js/ajax-form.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>