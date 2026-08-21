@extends('includes.appuser')
@section('content')


<section class="ee-order-page">
    <div class="ee-order-shell">
        <a href="{{ url('/order') }}" class="ee-order-back"><i class="bi bi-arrow-left"></i><span>Back to Orders</span></a>
        <h1 class="ee-order-heading">Order #48291 Details</h1>
        <div class="ee-order-layout">
            <div class="ee-order-summary-card">
                <div class="ee-order-summary-header">
                    <h2 class="ee-order-summary-title">Items Summary</h2>
                </div>

                <article class="ee-order-item">
                    <div class="ee-order-item-image-box">
                        <img
                            src="{{ asset('assets/img/order/order1.png') }}"
                            class="ee-order-item-image">
                    </div>
                    <div>
                        <h3 class="ee-order-item-name">Free Range Chicken Breast</h3>
                        <div class="ee-order-badge-row"><span class="ee-order-badge ee-order-badge-green">MUSCLE GAIN</span><span class="ee-order-badge">HIGH PROTEIN</span></div>
                        <div class="ee-order-item-meta"><span><i class="bi bi-arrow-down-right"></i>42g Protein</span><span><i class="bi bi-shield-check"></i>480 kcal</span></div>
                    </div>
                    <div class="ee-order-item-qty">x 5</div>
                    <div class="ee-order-item-price"><span class="ee-order-item-price-main">$64.75</span><span class="ee-order-item-price-unit">$12.95 ea</span></div>
                </article>

                <article class="ee-order-item">
                    <div class="ee-order-item-image-box">
                        <img
                            src="{{ asset('assets/img/order/order2.png') }}"
                            class="ee-order-item-image">
                    </div>
                    <div>
                        <h3 class="ee-order-item-name">Beef Rendang</h3>
                        <div class="ee-order-badge-row"><span class="ee-order-badge ee-order-badge-pink">LOW CARB</span><span class="ee-order-badge">SLOW COOKED</span></div>
                        <div class="ee-order-item-meta"><span><i class="bi bi-arrow-down-right"></i>38g Protein</span><span><i class="bi bi-shield-check"></i>520 kcal</span></div>
                    </div>
                    <div class="ee-order-item-qty">x 2</div>
                    <div class="ee-order-item-price"><span class="ee-order-item-price-main">$29.90</span><span class="ee-order-item-price-unit">$14.95 ea</span></div>
                </article>
            </div>

            <aside class="ee-order-side">
                <section class="ee-order-info-card">
                    <h2 class="ee-order-info-title"><i class="bi bi-geo-alt"></i><span>Delivery Address</span></h2>
                    <div class="ee-order-customer">Jameson Doe</div>
                    <p class="ee-order-address">82 High-Performance Way<br>Apt 4B - Athlete Tower<br>San Francisco, CA 94103</p>
                    <a href="#" class="ee-order-note"><i class="bi bi-info-circle"></i><span>"Leave at concierge"</span></a>
                </section>

                <section class="ee-order-info-card">
                    <h2 class="ee-order-info-title"><i class="bi bi-credit-card"></i><span>Billing Info</span></h2>
                    <div class="ee-order-payment-strip" aria-label="Visa card ending in 4242"><span class="ee-order-visa">VISA</span><span class="ee-order-card-number">•••• 4242</span></div>
                    <p class="ee-order-billing-copy">Billing Address: Same as delivery</p>
                    <p class="ee-order-billing-copy">Transaction ID: MC-8374-9182</p>
                </section>

                <section class="ee-order-total-card">
                    <h2 class="ee-order-total-title">Order Total</h2>
                    <div class="ee-order-total-list">
                        <div class="ee-order-total-line"><span>Subtotal</span><strong>$94.65</strong></div>
                        <div class="ee-order-total-line"><span>Delivery Fee</span><strong class="ee-order-total-free">FREE</strong></div>
                        <div class="ee-order-total-line"><span>Sales Tax (8.5%)</span><strong>$8.05</strong></div>
                    </div>
                    <div class="ee-order-total-divider"></div>
                    <div class="ee-order-total-final"><span class="ee-order-total-final-label">Total<br>Paid</span><strong class="ee-order-total-final-price">$102.70</strong></div>
                </section>
            </aside>
        </div>
    </div>
</section>


@endsection