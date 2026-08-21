    <!-- Navbar -->
    @include('admin.header')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-12">
              <h1>Bellow Banner Section HOME Pages!</h1>
            </div>

          </div>
        </div><!-- /.container-fluid -->
      </section>
      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <!-- left column -->
            <div class="col-xl-12 col-md-12 col-sm-12">
              <!-- general form elements -->
              <div class="card card-primary">
                <div class="card-header">
                  <h3 class="card-title">Update Details for {{$bannerdetails->title}}</h3>
                </div>
                @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('status') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @endif
                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{url('admin/updatebellowbanner/'.$bannerdetails->id)}}" method="post" enctype="multipart/form-data">
                  @csrf

                  <div class="card-body">
                    <div class="form-group">
                      <label for="title1">Title-1</label>
                      <input type="text" class="form-control" id="title1" name="title1" placeholder="Enter title1" value="{{$bannerdetails->title1}}">

                    </div>
                    <div class="form-group">
                      <label for="subtitle">Sub Title</label>
                      <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Enter title" value="{{$bannerdetails->subtitle}}">

                    </div>
                    <div class="form-group">
                      <label for="title2">Title-2</label>
                      <input type="text" class="form-control" id="title2" name="title2" placeholder="Enter title2" value="{{$bannerdetails->title2}}">

                    </div>
                    <div class="form-group">
                      <label for="title3">Title-3</label>
                      <input type="text" class="form-control" id="title3" name="title3" placeholder="Enter title3" value="{{$bannerdetails->title3}}">

                    </div>

                    <div class="form-group">
                      <label for="bellowimage1" class="form-label">Upload Image-1</label><span style="color : red;">*(image size greater than 0r equals to 1058 x 1194px and less than 1150 x 1200px)</span>

                      <input class="form-control" id="bellowimage1" name="image1" type="file" accept="image/*">

                      <img src="{{asset('public/assets/images/collections/'.$bannerdetails->image1)}}" width="200px" height="auto">

                    </div>
                    <span id="bellowimage1_error" class="text-danger ms-3"></span>
                    <div class="form-group">
                      <label for="bellowimage2" class="form-label">Upload Image-2</label><span style="color : red;">*(image size greater than 0r equals to 1056 x 575px and less than 1100 x 580px)</span>
                      <input class="form-control" id="bellowimage2" name="image2" type="file" accept="image/*">

                      <img src="{{asset('public/assets/images/collections/'.$bannerdetails->image2)}}" width="200px" height="auto">

                    </div>
                    <span id="bellowimage2_error" class="text-danger ms-3"></span>
                    <div class="form-group">
                      <label for="bellowimage3" class="form-label">Upload Image-3</label><span style="color : red;">*(image size greater than 0r equals to 1056 x 575px and less than 1100 x 580px)</span>
                      <input class="form-control" id="bellowimage3" name="image3" type="file" accept="image/*">

                      <img src="{{asset('public/assets/images/collections/'.$bannerdetails->image3)}}" width="200px" height="auto">

                    </div>

                    <span id="bellowimage3_error" class="text-danger ms-3"></span>

                    <!-- /.card-body -->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Update</button>
                    </div>

                  </div>
                </form>
                <!-- /.card -->


              </div>
              <!--/.col (left) -->
            </div>
            <!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
      </section>
      <!-- /.content -->





    </div>

    <!-- /.content-wrapper -->
    @include('admin.footer')