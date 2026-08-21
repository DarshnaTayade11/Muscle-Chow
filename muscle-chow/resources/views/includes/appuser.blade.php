<!doctype html>
<html class="no-js" lang="zxx">

@include('includes/header')

<body>
    
        @include('includes/menu')
	    <div class="wrapper">
	    @include('includes/slider')
        @yield('content')
		</div>
        @include('includes/footer')
        

</body>


</html>