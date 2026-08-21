@extends('includes.app')
 @section('content')


 <div class="aq-checkout-page">
     <div class="aq-checkout-shell">

         <div class="aq-checkout-topbar">
             <div class="aq-checkout-user">
                 <div class="aq-checkout-avatar">
                     <i class="bi bi-person"></i>
                 </div>
                 <div>
                     <h1 class="aq-checkout-user-name">Sarah Johnson</h1>
                     <p class="aq-checkout-user-meta">sarah@example.com · Member since 2022</p>
                 </div>
             </div>

            <nav class="aq-checkout-top-actions" aria-label="Checkout links">
    <a class="aq-checkout-top-link" href="{{ url('/our-menu') }}">
        <i class="bi bi-arrow-left me-1"></i> Back to Shop
    </a>

    <a class="aq-checkout-top-link aq-checkout-top-link--green" href="{{ url('/sign-in') }}">
        <i class="bi bi-lock me-1"></i> Return to Login
    </a>
</nav>
         </div>

         <div class="aq-checkout-layout">

             <main class="aq-checkout-main">

                 <section class="aq-checkout-section">
                     <div class="aq-checkout-section-head">
                         <div class="aq-checkout-section-title-wrap">
                             <span class="aq-checkout-step">1</span>
                             <h4 class="aq-checkout-section-title">Delivery Address</h4>
                         </div>
                         <button class="aq-checkout-add-button" type="button" onclick="openModal()">
                             <i class="bi bi-plus me-1"></i> Add new
                         </button>

                     </div>


                     <div class="aq-checkout-section-body">

                         <label class="aq-checkout-address-card">
                             <div class="aq-checkout-address-top">
                                 <input class="aq-checkout-address-radio" type="radio" name="aq_checkout_address" value="home">
                                 <div class="aq-checkout-address-content">
                                     <div class="aq-checkout-address-name-line">
                                         <i class="bi bi-house-door aq-checkout-address-icon"></i>
                                         <span class="aq-checkout-address-name">Home</span>
                                         <span class="aq-checkout-default">DEFAULT</span>
                                     </div>
                                     <p class="aq-checkout-address-lines">
                                         <strong>Sarah Johnson</strong><br>
                                         12 Maple Avenue, Ponsonby<br>
                                         Auckland 1011<br>
                                         021 123 4567
                                     </p>
                                     <div class="aq-checkout-instruction">📝 Leave at front door</div>
                                 </div>
                             </div>
                             <div class="aq-checkout-card-actions">
                                 <button class="aq-checkout-card-action" type="button" onclick="openModal()">
                                     <i class="bi bi-pencil me-1"></i>Edit
                                 </button>
                             </div>
                         </label>

                         <label class="aq-checkout-address-card">
                             <div class="aq-checkout-address-top">
                                 <input class="aq-checkout-address-radio" type="radio" name="aq_checkout_address" value="work" checked>
                                 <div class="aq-checkout-address-content">
                                     <div class="aq-checkout-address-name-line">
                                         <i class="bi bi-building aq-checkout-address-icon"></i>
                                         <span class="aq-checkout-address-name">Work</span>
                                     </div>
                                     <p class="aq-checkout-address-lines">
                                         <strong>Sarah Johnson</strong><br>
                                         Level 4, 42 Queen St, CBD<br>
                                         Auckland 1010<br>
                                         021 123 4567
                                     </p>
                                 </div>
                             </div>
                             <div class="aq-checkout-card-actions">
                                 <button class="aq-checkout-card-action" type="button" onclick="openModal()">
                                     <i class="bi bi-pencil me-1"></i>Edit
                                 </button>
                                 <button class="aq-checkout-card-action aq-checkout-card-action--muted" type="button">
                                     Set as default
                                 </button>
                                 <button class="aq-checkout-card-action aq-checkout-card-action--danger" type="button">
                                     <i class="bi bi-trash3 me-1"></i>Remove
                                 </button>
                             </div>
                         </label>

                         <label class="aq-checkout-address-card">
                             <div class="aq-checkout-address-top">
                                 <input class="aq-checkout-address-radio" type="radio" name="aq_checkout_address" value="mum">
                                 <div class="aq-checkout-address-content">
                                     <div class="aq-checkout-address-name-line">
                                         <i class="bi bi-geo-alt aq-checkout-address-icon"></i>
                                         <span class="aq-checkout-address-name">Mum's Place</span>
                                     </div>
                                     <p class="aq-checkout-address-lines">
                                         <strong>Linda Johnson</strong><br>
                                         7 Ferndale Road, Mt Eden<br>
                                         Auckland 1024<br>
                                         021 987 6543
                                     </p>
                                     <div class="aq-checkout-instruction">📝 Ring bell twice</div>
                                 </div>
                             </div>
                             <div class="aq-checkout-card-actions">
                                 <button class="aq-checkout-card-action" type="button" onclick="openModal()">
                                     <i class="bi bi-pencil me-1"></i>Edit
                                 </button>
                                 <button class="aq-checkout-card-action aq-checkout-card-action--muted" type="button">
                                     Set as default
                                 </button>
                                 <button class="aq-checkout-card-action aq-checkout-card-action--danger" type="button">
                                     <i class="bi bi-trash3 me-1"></i>Remove
                                 </button>
                             </div>
                         </label>

                     </div>
                 </section>

                 <section class="aq-checkout-section">
                     <div class="aq-checkout-section-head">
                         <div class="aq-checkout-section-title-wrap">
                             <span class="aq-checkout-step">2</span>
                             <h4 class="aq-checkout-section-title">Shipping Address</h4>
                         </div>
                     </div>

                     <div class="aq-checkout-section-body">
                         <div class="aq-checkout-switch-row">
                             <input class="form-check-input aq-checkout-switch" type="checkbox" role="switch"
                                 id="aqCheckoutSameAddress" checked>
                             <label class="aq-checkout-switch-label" for="aqCheckoutSameAddress">
                                 Same as delivery address
                             </label>
                         </div>

                         <div class="aq-checkout-shipping-address" id="aqCheckoutShippingBox">
                             <i class="bi bi-geo-alt aq-checkout-shipping-icon"></i>
                             <div class="aq-checkout-shipping-copy">
                                 <strong>Sarah Johnson</strong>
                                 Level 4, 42 Queen St<br>
                                 CBD, Auckland 1010<br>
                                 021 123 4567
                             </div>
                             <button class="aq-checkout-change" type="button" onclick="openModal()">
                                 <i class="bi bi-pencil me-1"></i>Change
                             </button>
                         </div>

                         <p class="aq-checkout-subtitle">Shipping Method</p>

                         <label class="aq-checkout-method">
                             <div class="aq-checkout-method-row">
                                 <input class="aq-checkout-method-radio" type="radio" name="aq_checkout_method"
                                     value="standard" data-price="0" checked>
                                 <i class="bi bi-truck aq-checkout-method-icon"></i>
                                 <div class="aq-checkout-method-copy">
                                     <p class="aq-checkout-method-title">
                                         Standard Delivery
                                         <span class="aq-checkout-free-badge">FREE</span>
                                     </p>
                                     <div class="aq-checkout-method-meta">Tue – Fri · 9am–5pm</div>
                                 </div>
                                 <div class="aq-checkout-method-price">Free</div>
                             </div>
                         </label>

                         <label class="aq-checkout-method">
                             <div class="aq-checkout-method-row">
                                 <input class="aq-checkout-method-radio" type="radio" name="aq_checkout_method"
                                     value="express" data-price="6.99">
                                 <i class="bi bi-box-seam aq-checkout-method-icon"></i>
                                 <div class="aq-checkout-method-copy">
                                     <p class="aq-checkout-method-title">Express Delivery</p>
                                     <div class="aq-checkout-method-meta">Next business day</div>
                                 </div>
                                 <div class="aq-checkout-method-price">$6.99</div>
                             </div>
                         </label>

                         <label class="aq-checkout-method">
                             <div class="aq-checkout-method-row">
                                 <input class="aq-checkout-method-radio" type="radio" name="aq_checkout_method"
                                     value="collect" data-price="0">
                                 <i class="bi bi-shop aq-checkout-method-icon"></i>
                                 <div class="aq-checkout-method-copy">
                                     <p class="aq-checkout-method-title">
                                         Click &amp; Collect
                                         <span class="aq-checkout-free-badge">FREE</span>
                                     </p>
                                     <div class="aq-checkout-method-meta">Eden Terrace, Mon–Fri 9–5</div>
                                 </div>
                                 <div class="aq-checkout-method-price">Free</div>
                             </div>
                         </label>
                     </div>
                 </section>

                 <section class="aq-checkout-section">
                     <div class="aq-checkout-section-head">
                         <div class="aq-checkout-section-title-wrap">
                             <span class="aq-checkout-step">3</span>
                             <h4 class="aq-checkout-section-title">Choose Delivery Slot</h4>
                         </div>
                     </div>

                     <div class="aq-checkout-section-body">
                         <div class="aq-checkout-alert">
                             <i class="bi bi-exclamation-circle me-1"></i>
                             No deliveries on public holidays.
                         </div>

                         <div class="aq-checkout-slot-grid">
                             <label class="aq-checkout-slot">
                                 <input class="aq-checkout-slot-radio" type="radio" name="aq_checkout_slot"
                                     value="Tue 29 Jul, 9am-1pm" checked>
                                 <div class="aq-checkout-slot-day">Tue</div>
                                 <div class="aq-checkout-slot-date">29 Jul</div>
                                 <span class="aq-checkout-slot-time">9am – 1pm</span>
                             </label>

                             <label class="aq-checkout-slot">
                                 <input class="aq-checkout-slot-radio" type="radio" name="aq_checkout_slot"
                                     value="Wed 30 Jul, 1pm-5pm">
                                 <div class="aq-checkout-slot-day">Wed</div>
                                 <div class="aq-checkout-slot-date">30 Jul</div>
                                 <span class="aq-checkout-slot-time">1pm – 5pm</span>
                             </label>

                             <label class="aq-checkout-slot">
                                 <input class="aq-checkout-slot-radio" type="radio" name="aq_checkout_slot"
                                     value="Thu 31 Jul, 9am-1pm">
                                 <div class="aq-checkout-slot-day">Thu</div>
                                 <div class="aq-checkout-slot-date">31 Jul</div>
                                 <span class="aq-checkout-slot-time">9am – 1pm</span>
                             </label>

                             <label class="aq-checkout-slot">
                                 <input class="aq-checkout-slot-radio" type="radio" name="aq_checkout_slot"
                                     value="Fri 01 Aug, 9am-5pm">
                                 <div class="aq-checkout-slot-day">Fri</div>
                                 <div class="aq-checkout-slot-date">01 Aug</div>
                                 <span class="aq-checkout-slot-time">9am – 5pm</span>
                             </label>
                         </div>
                     </div>
                 </section>

                 <section class="aq-checkout-section">
                     <div class="aq-checkout-section-head">
                         <div class="aq-checkout-section-title-wrap">
                             <span class="aq-checkout-step aq-checkout-step--muted">4</span>
                             <h4 class="aq-checkout-section-title">
                                 Delivery Note
                                 <span class="aq-checkout-section-optional">(optional)</span>
                             </h4>
                         </div>
                     </div>

                     <div class="aq-checkout-section-body">
                         <textarea class="aq-checkout-note"
                             placeholder="e.g. Leave at front door, gate code 1234, no-contact delivery, ring bell..."></textarea>
                     </div>
                 </section>

             </main>




             <aside class="aq-checkout-summary-wrap">
                 <div class="aq-checkout-summary">
                     <h4 class="aq-checkout-summary-title">ORDER SUMMARY</h4>

                     <div class="aq-checkout-promo-label">
                         <i class="bi bi-tag me-1"></i> PROMO CODE
                     </div>

                     <div class="aq-checkout-promo-row">
                         <input class="aq-checkout-promo-input" id="aqCheckoutPromo"
                             type="text" placeholder="Try GAINS15">
                         <button class="aq-checkout-apply" data-bs-toggle="modal"
                             data-bs-target="#couponSuccessModal" id="aqCheckoutApply" type="button">APPLY</button>
                     </div>

                     <div class="aq-checkout-promo-label">
                         <i class="bi bi-tag me-1"></i> FIRSTBITE – NZ$20 off orders over NZ$ 100
                     </div>

                     <div class="aq-checkout-promo-row">
                         <input class="aq-checkout-promo-input" id="aqCheckoutPromo"
                             type="text" placeholder="Try GAINS15">
                         <button class="aq-checkout-apply btncolor " data-bs-toggle="modal"
                             data-bs-target="#couponSuccessModal" id="aqCheckoutApply" type="button">APPlIED</button>
                     </div>
                     <div class="aq-checkout-promo-label">
                         <i class="bi bi-tag me-1"></i> 15% off for new subscribers -TRYCHOW
                     </div>

                     <div class="aq-checkout-promo-row">
                         <input class="aq-checkout-promo-input" id="aqCheckoutPromo"
                             type="text" placeholder="Try GAINS15">
                         <button class="aq-checkout-apply " data-bs-toggle="modal"
                             data-bs-target="#couponSuccessModal" id="aqCheckoutApply" type="button">APPLY</button>
                     </div>
                     <div class="aq-checkout-promo-label">
                         <i class="bi bi-tag me-1"></i> FRIEND10 – Give a friend NZ$10 off, earn NZ$10 credit when they order
                     </div>

                     <div class="aq-checkout-promo-row">
                         <input class="aq-checkout-promo-input" id="aqCheckoutPromo"
                             type="text" placeholder="Try GAINS15">
                         <button class="aq-checkout-apply"data-bs-toggle="modal"
                             data-bs-target="#couponSuccessModal" id="aqCheckoutApply" type="button">APPLY</button>
                     </div>
                     <div class="aq-checkout-promo-label">
                         <i class="bi bi-tag me-1"></i>CHOWGOODIES - get our free goodies above order $250
                     </div>

                     <div class="aq-checkout-promo-row">
                         <input class="aq-checkout-promo-input" id="aqCheckoutPromo"
                             type="text" placeholder="Try GAINS15">
                         <button class="aq-checkout-apply" data-bs-toggle="modal"
                             data-bs-target="#couponSuccessModal" id="aqCheckoutApply" type="button">APPLY</button>
                     </div>



                     <div class="aq-checkout-promo-message" id="aqCheckoutPromoMessage"></div>

                     <div class="aq-checkout-divider"></div>

                     <div class="aq-checkout-summary-line">
                         <span>Subtotal</span>
                         <strong>$344.05</strong>
                     </div>

                     <div class="aq-checkout-summary-line">
                         <span>Shipping <small class="aq-checkout-shipping-small">CHILLED</small></span>
                         <strong id="aqCheckoutShippingPrice">Free</strong>
                     </div>

                     <div class="aq-checkout-divider"></div>

                     <div class="aq-checkout-total">
                         <span class="aq-checkout-total-label">TOTAL</span>
                         <span class="aq-checkout-total-price" id="aqCheckoutTotal">$344.05</span>
                     </div>

                     <div class="aq-checkout-secure">
                         Secure checkout · Apple Pay · Visa · Mastercard
                     </div>
                 </div>

                 <!-- <a class="aq-checkout-continue" href="#">
                     ← CONTINUE SHOPPING
                 </a> -->
                    <a class="aq-checkout-continue" href="{{ route('our-menu') }}">
    ← CONTINUE SHOPPING
</a>
             </aside>

         </div>
     </div>
 </div>

 @endsection