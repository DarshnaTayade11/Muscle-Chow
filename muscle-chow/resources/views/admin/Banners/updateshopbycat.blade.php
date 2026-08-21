    <!-- Navbar -->
    @include('admin.header')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Shop By Category Home Pages!</h1>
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
                  <h3 class="card-title">Update  Details for {{$details->title}}</h3>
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
                <form action="{{url('admin/updateshopbycat/'.$details->id)}}" method="post" enctype="multipart/form-data">
                  @csrf
                 
                  <div class="card-body">
                    
                    <div class="form-group">
                      <label for="shop_image" class="form-label">Upload Image</label><span style="color : red;">*(image size greater than or equals to 400 x 400px and less than 450 x 450px)</span>
                      <input class="form-control" id="shop_image" name="shop_image" type="file" accept="image/*" >
                     
                      <img src="{{asset('public/assets/images/collections/'.$details->image)}}" width="200px" height="auto">
                    
                    </div>
                    <span id="shop_image_error" class="text-danger ms-3"></span>
                  
                    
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