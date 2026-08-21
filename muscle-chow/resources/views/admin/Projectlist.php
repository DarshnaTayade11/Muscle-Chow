<?php include('includes/header.php'); ?>


<?php include('includes/sidebar.php'); ?>


<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Client /</span> Summary</h4>

        <!-- Contextual Classes -->

        <div class="card">
            <h5 class="card-header">List Of Projects</h5>
            <div class="card-body">
                <div class="table-responsive ">
                    <table class="table stripe" id="myTable">
                        <thead>
                            <tr>
                                <th>Sr. No</th>
                                 <th>Cpanel</th>
                                <th>Project</th>
                                
                              
                              
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php $i = 1;

                            foreach ($list as $key) {


                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                      <td><a href="<?= $key['cpanel'] ?>" target="_blank"><img src="<?= base_url(); ?>sneatassets/assets/img/ico.jpg" width="50px"></a></td>
                                    <td><i class="fab fa-vuejs fa-lg text-success me-3"></i> <strong><?= $key['website'] ?></strong></td>


                                  

                                   
                                    <td>
                                        <div class="dropdown">
                                         
                                            <button
                                                type="button"
                                                class="btn btn-warning cpanel"
                                                data-bs-toggle="modal" data-id="<?= $key['id'] ?>">
                                                Cpanel
                                            </button>
                                       

                                        
                                        </div>
                </div>
                </td>
                </tr>


            <?php $i++;
                            } ?>

            </tbody>
            </table>
            </div>
        </div>
    </div>
    <!--/ Contextual Classes -->






</div>
<!-- / Content -->



<div class="content-backdrop fade"></div>
<!-- Large Modal -->
<div class="modal fade" id="largeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel3">CPanel Credential</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
               
                <div class="row g-2">
                    <div class="col mb-0">
                        <label for="email" class="form-label">User Name</label>
                        <input type="text" id="username" class="form-control" placeholder="xxxx@xxx.xx" />
                    </div>
                    
                </div>
                <div class="row g-2">
                    <div class="col mb-0">
                        <label for="renewdate" class="form-label">Password</label>
                        <input type="text" id="password" class="form-control" placeholder="*****" />
                    </div>
                </div>    
                <div class="row g-2">
                   
                    <div class="col mb-0">
                        <label for="website" class="form-label">Website</label>
                        <input type="text" id="website" class="form-control" placeholder="www.xyz.com" />
                    </div>
                </div>
             
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.cpanel', function() {
        let id = $(this).data('id');
        // alert("ID: " + id  );  
        let url = "<?= base_url('getClientInfo/') ?>" + id;
        $.ajax({
            method: "GET",
            url: url,
            success: function(response) {
                //    alert(response.name);
                $('#username').val(response.username);
                $('#password').val(response.cpassword);
                // $('#renewdate').val(response.renewdate);
                $('#website').val(response.website);
               
            }
        });
        $('#largeModal').modal('show');
    });

  
</script>
<!-- Content wrapper -->

<?php include('includes/footer.php'); ?>