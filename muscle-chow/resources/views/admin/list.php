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
                    <table id="myTable" class="display table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr. No</th>
                                <th>Project</th>
                                <th>Cpanel</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php $i = 1;

                            foreach ($list as $key) {


                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><i class="fab fa-vuejs fa-lg text-success me-3"></i> <strong><?= $key['website'] ?></strong></td>


                                    <td><a href="<?= $key['cpanel'] ?>" target="_blank"><img src="<?= base_url(); ?>sneatassets/assets/img/ico.jpg" width="50px"></a></td>
                                     <?php
                                    $livedate = $key['livedate']; // e.g. "2024-09-13"
                                    $expirydate = date('Y-m-d', strtotime($livedate . ' +1 year'));
                                    ?>
                                    <td><?= $expirydate  ?></td>
                                    <!--<td></?= $key['renewdate'] ?></td>-->
                                    <td><span class="badge bg-label-info me-1"><?= $key['status'] ?></span></td>
                                    <td>
                                        <div class="dropdown cpanel-padding">
                                            <button
                                                type="button"
                                                class="btn btn-primary renewme"
                                                data-bs-toggle="modal" data-id="<?= $key['id'] ?>">
                                                Renew Now
                                            </button>
                                        
                                            <button type="button" class="btn  dropdown-toggle hide-arrow btn-danger" data-bs-toggle="dropdown">
                                                :
                                            </button>

                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="<?php echo base_url(); ?>EditClientInfo/<?= $key['id'] ?>"><i class="bx bx-edit-alt me-1" style="color:blue"></i> Edit</a>
                                                <a class="dropdown-item" href="<?php echo base_url(); ?>DeleteClient/<?= $key['id'] ?>"><i class="bx bx-trash me-1"></i> Delete</a>
                                                <a href="#"
                                                    class="dropdown-item seebtn danger"

                                                    data-id="<?= $key['id'] ?>">
                                                    <i class="menu-icon tf-icons bx bx-cube-alt"></i> See more
                                                </a>

                                            </div>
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
                <h5 class="modal-title" id="exampleModalLabel3">Modal title</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" class="form-control" placeholder="Enter Name" />
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col mb-0">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" class="form-control" placeholder="xxxx@xxx.xx" />
                    </div>
                    <div class="col mb-0">
                        <label for="renewdate" class="form-label">Coming Renew Date</label>
                        <input type="text" id="renewdate" class="form-control" placeholder="DD / MM / YY" />
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col mb-0">
                        <label for="contact" class="form-label">Contact</label>
                        <input type="text" id="contact" class="form-control" />
                    </div>
                    <div class="col mb-0">
                        <label for="website" class="form-label">Website</label>
                        <input type="text" id="website" class="form-control" placeholder="DD / MM / YY" />
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col mb-0">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" class="form-control" />
                    </div>
                    <div class="col mb-0">
                        <label for="GSTIN" class="form-label">GSTIN</label>
                        <input type="text" id="GSTIN" class="form-control" placeholder="DD / MM / YY" />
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

<!-- Modal -->
<div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Client Bio</h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="<?= base_url(); ?>Set-Renewed-Date" method="post">
                <div class="modal-body">

                    <div class="row g-2">
                        <div class="col mb-0">
                            <input type="hidden" id="ClientId" name="cid" class="form-control" placeholder="Enter How Many Year" Readonly />
                            <label for="period" class="form-label">Renew Period</label>
                            <input type="number" name="crenewperiod" id="period" class="form-control" placeholder="Enter How Many Year" required/>
                        </div>

                    </div>
                    <div class="row">

                        <div class="col mb-0">
                            <label for="renewdatenw" class="form-label">New Renew Date</label>
                            <input type="date" id="renewdatenw" name="renewdatenw" class="form-control" placeholder="DD / MM / YY" required />
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<script>
    $(document).on('click', '.seebtn', function() {
        let id = $(this).data('id');
        // alert("ID: " + id  );  
        let url = "<?= base_url('getClientInfo/') ?>" + id;
        $.ajax({
            method: "GET",
            url: url,
            success: function(response) {
                //    alert(response.name);
                $('#name').val(response.name);
                $('#email').val(response.email);
                $('#renewdate').val(response.renewdate);
                $('#website').val(response.website);
                $('#contact').val(response.contact);
                $('#GSTIN').val(response.GSTIN);
                $('#address').val(response.address);
            }
        });
        $('#largeModal').modal('show');
    });

    $(document).on('click', '.renewme', function() {
        let id = $(this).data('id');
        $('#ClientId').val(id);
        $('#exampleModalLabel1').text("Client ID: " + id);
        $('#basicModal').modal('show');

    });
</script>
<!-- Content wrapper -->

<?php include('includes/footer.php'); ?>