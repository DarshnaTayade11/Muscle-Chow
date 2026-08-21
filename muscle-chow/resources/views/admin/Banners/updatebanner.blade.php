    <!-- Navbar -->
    @include('admin.includes.header')
@include('admin.includes.sidebar')


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Banner Management for Home Pages!</h1>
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
                  <h3 class="card-title">Update Banner Details for {{$bannerdetails->title}}</h3>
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
                <form action="{{url('admin/updatebanner/'.$bannerdetails->id)}}" method="post" enctype="multipart/form-data">
                  @csrf
                 
                  <div class="card-body">
                    <div class="form-group">
                      <label for="title">Title</label>
                      <input type="text" class="form-control" id="title" name="title" placeholder="Enter title" value="{{$bannerdetails->title}}">
                    
                    </div>
                    <div class="form-group">
                      <label for="subtitle">Sub Title</label>
                      <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Enter title" value="{{$bannerdetails->subtitle}}">
                    
                    </div>
                     <!-- <div class="form-group">
                      <label for="mobilebanner_image" class="form-label">Upload Image For Mobile View</label><span style="color : red;">*(image size greater than 0r equals to 834 x 800px and less than 850 x 900px)</span>
                      <input class="form-control" id="mobilebanner_image" name="mobilebanner_image" type="file" id="formFile" accept="image/*">
                     
                      <img src="{{asset('public/assets/images/hero/'.$bannerdetails->mobile_banner)}}" width="200px" height="auto">
                    
                    </div>
                    <span id="mobilebannerimage_error" class="text-danger ms-3"></span> -->
                    <div class="form-group">
                      <label for="banner_image" class="form-label">Upload Image</label><span style="color : red;">*(image size greater than 0r equals to 1890 x 1580px and less than 1950 x 1600px)</span>
                      <input class="form-control" id="banner_image" name="banner_image" type="file" accept="image/*">
                     
                      <img src="{{asset('public/assets/images/slider/'.$bannerdetails->banner)}}" width="400px" height="auto">
                    
                    </div>
                    <span id="bannerimage_error" class="text-danger ms-3"></span>
                  
                    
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
    @include('admin.includes.footer')