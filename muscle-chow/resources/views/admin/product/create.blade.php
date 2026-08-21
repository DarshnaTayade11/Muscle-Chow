@include('admin.includes.header')
@include('admin.includes.sidebar')

<div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header">
                <h4>Add Product</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('products.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    @include('admin.product._form')

                    <button class="btn btn-primary">
                        Save Product
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@include('admin.includes.footer')
