@forelse($cartItems as $item)
<div class="tf-mini-cart-item">
    <div class="tf-mini-cart-image">
        <a href="{{ route('product-detail.show', $item->slug) }}" class="img-box">
            <img src="{{ asset('public/assets/images/products/' . $item->image1) }}" alt="">
        </a>
    </div>
    <div class="tf-mini-cart-info">
        <a class="title link" href="#">{{ $item->name }}</a>
        <div class="price fw-6"><span>&#8377;</span>{{ $item->price }}</div>
        <div class="tf-mini-cart-btns">
            <div class="wg-quantity small" data-cart-id="{{ $item->cart_id }}"  data-origin="modal">
                <span class="btn-quantity minus-btn">-</span>
                <!-- <input type="text" name="number" value="{{ $item->quantity }}"> -->
                 <input type="number" class="qty-input" min="1" value="{{ $item->quantity }}" readonly>

                <span class="btn-quantity plus-btn">+</span>
            </div>

            <div class="tf-mini-cart-remove" data-cart-id="{{ $item->cart_id }}">Remove</div>

        </div>
    </div>
</div>
@empty
<div class="tf-page-cart text-center ">
    <img src="{{ asset('public/assets/images/gif/empty-cart.gif') }} " width="200px" class="img-fluid" />
    <p class="mb_24">Empty Cart</p>
    <a href="{{url('/')}}" class="tf-btn btn-sm radius-3 btn-fill btn-icon animate-hover-btn">Shop Now<i class="icon icon-arrow1-top-left"></i></a>
</div>
@endforelse