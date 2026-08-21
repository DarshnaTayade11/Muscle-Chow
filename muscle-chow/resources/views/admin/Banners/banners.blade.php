@include('admin.includes.header')

@include('admin.includes.sidebar')

<div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            Banner Management
        </h4>

        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">Home Page Banners</h5>
            </div>

            <div class="card-body">

                <table id="example11" class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($bannerdetails as $data)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $data->title }}</td>

                            <td>
                                <img src="{{ asset('assets/images/slider/'.$data->banner) }}"
                                     width="200"
                                     class="img-thumbnail">
                            </td>

                            <td>

                                <a href="{{ url('admin/edit-banner/'.$data->bannerId) }}"
                                   class="btn btn-sm btn-primary">

                                    <i class="bx bx-edit"></i>

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@include('admin.includes.footer')