@include('admin.includes.header')
@include('admin.includes.sidebar')

<div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header">

                <h4>Product Details</h4>

            </div>

            <div class="card-body">

                <img src="{{ asset('public/assets/images/products/'.$product->thumbnail) }}"
                    width="250"
                    class="mb-3">

                <table class="table">

                    <tr>
                        <th>Name</th>
                        <td>{{ $product->meal_name }}</td>
                    </tr>

                    <tr>
                        <th>Category</th>
                        <td>{{ $product->category->name ?? '' }}</td>
                    </tr>

                    <tr>
                        <th>Price</th>
                        <td>${{ $product->price }}</td>
                    </tr>

                    <tr>
                        <th>Description</th>
                        <td>{!! $product->description !!}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@include('admin.includes.footer')