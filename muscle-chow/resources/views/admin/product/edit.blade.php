@include('admin.includes.header')
@include('admin.includes.sidebar')

<div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header">
                <h4>Edit Product</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('products.update',$product->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @method('PUT')

                    @include('admin.product._form')

                    <button class="btn btn-success">
                        Update Product
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@include('admin.includes.footer')