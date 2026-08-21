@include('admin.includes.header')
@include('admin.includes.sidebar')

<div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card">

            <div class="card-header d-flex justify-content-between">

                <h4>Products</h4>

                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Add Product
                </a>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead>

                    <tr>

                        <th>#</th>

                        <th>Image</th>

                        <th>Name</th>

                        <th>Category</th>

                        <th>Price</th>

                        <th>Status</th>

                        <th width="180">Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($products as $key=>$product)

                        <tr>

                            <td>{{ $key+1 }}</td>

                            <td>
                                <img src="{{ asset('public/assets/images/products/'.$product->thumbnail) }}"
                                     width="70">
                            </td>

                            <td>{{ $product->meal_name }}</td>

                            <td>{{ $product->category->name ?? '' }}</td>

                            <td>${{ $product->price }}</td>

                            <td>

                                @if($product->status)

                                    <span class="badge bg-success">Active</span>

                                @else

                                    <span class="badge bg-danger">Inactive</span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('products.show',$product->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="bx bx-show"></i>
                                </a>

                                <a href="{{ route('products.edit',$product->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bx bx-edit"></i>
                                </a>

                                <form action="{{ route('products.destroy',$product->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        <i class="bx bx-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">
                                No Products Found
                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@include('admin.includes.footer')