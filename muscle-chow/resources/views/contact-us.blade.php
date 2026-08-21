@extends('includes.app')
@section('content')



<section class="contact-sec">

<div class="container">

<div class="row">

<div class="col-lg-6">

<h1 class="contact-heading">
GOT A QUESTION?
</h1>

<p class="contact-text">
Fill out the form, and our team will get back to you in under 48 hours to bring your vision to life. We're here to help make it awesome!
</p>

<form>

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" >
</div>

<div class="mb-3">
<label class="form-label">Email-id</label>
<input type="email" >
</div>

<div class="mb-3">
<label class="form-label">Phone Number</label>
<input type="text" >
</div>

<div class="mb-3">
<label class="form-label">Message</label>
<textarea ></textarea>
</div>

<button class="submit-btn">
Submit
</button>

<p class="policy">
By clicking "Submit" you agree to our Privacy Policy and Terms & Conditions
</p>

</form>

</div>

<div class="col-lg-6 right-side">

    <img src="{{ asset('assets/img/image copy 14.png') }}" class="contact-image img-fluid" alt="">

    <img src="{{ asset('assets/img/contact-page-img.png') }}" class="veggie" alt="">

</div>

</div>

</div>

</section>

@endsection