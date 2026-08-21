<?php include('includes/header.php'); ?>


<?php include('includes/sidebar.php'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Client </span> Information</h4>

    <!-- Basic Layout & Basic with Icons -->
    <div class="row">

        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Please Update Client Details</h5>

                </div>
                <div class="card-body">
                    <form action="<?= base_url();?>Update-Client-information" method="post">
                        <div class="row mb-3">
                        <input type="hidden" name="id" value="<?= $clientdetails['id'] ?>" />
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Renew Date</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-time"></i></span>
                                    <input
                                        type="date"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        value="<?= $clientdetails['renewdate'] ?>"
                                        name="renewdate" readonly/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Live Date</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-time"></i></span>
                                    <input
                                        type="date"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        value="<?= $clientdetails['livedate'] ?>"
                                        name="livedate"   />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="renewperiod">Renewal Period</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="renewperiod" class="input-group-text"><i class="bx bx-time"></i></span>
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="renewperiod"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        value="<?= $clientdetails['renewperiod'] ?>" 
                                        name="renewperiod"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-fullname">Name</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-fullname2" class="input-group-text"><i class="bx bx-user"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        value="<?= $clientdetails['name'] ?>" 
                                        name="name"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-company">Company</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                        placeholder="ACME Inc."
                                        aria-label="ACME Inc."
                                        aria-describedby="basic-icon-default-company2"
                                        value="<?= $clientdetails['company'] ?>" 
                                        name="company"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                           
                            <label class="col-sm-2 form-label" for="basic-icon-default-email">Email</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-email"
                                        class="form-control"
                                        placeholder="john.doe"
                                        aria-label="john.doe"
                                        aria-describedby="basic-icon-default-email2"
                                        value="<?= $clientdetails['email'] ?>"
                                        name="email" />

                                </div>
                                <div class="form-text">You can use letters, numbers & periods</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-phone">Phone No</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-phone2" class="input-group-text"><i class="bx bx-phone"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-phone"
                                        class="form-control phone-mask"
                                        name="contact"
                                        value="<?= $clientdetails['contact'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="GSTIN">GSTIN</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="GSTIN" class="input-group-text"><i class="bx bx-user"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="GSTIN"
                                        aria-describedby="GSTIN"
                                        value="<?= $clientdetails['GSTIN'] ?>" 
                                        name="GSTIN"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Address</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-map"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-phone"
                                        class="form-control phone-mask"
                                        name="address"
                                        value="<?= $clientdetails['address'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Website URL</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-star"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-phone"
                                        class="form-control phone-mask"
                                        name="website"
                                        value="<?= $clientdetails['website'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Cpanel </label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-star"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-phone"
                                        class="form-control phone-mask"
                                        name="cpanel"
                                        value="<?= $clientdetails['cpanel'] ?>" />
                                </div>
                            </div>
                        </div>
                     
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">Country</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-map"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        name="country"
                                        value="<?= $clientdetails['country'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">State</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-map"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        name="state"
                                        value="<?= $clientdetails['state'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="basic-icon-default-message">City</label>
                            <div class="col-sm-10">
                               
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-map"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        aria-describedby="basic-icon-default-fullname2"
                                        name="city"
                                        value="<?= $clientdetails['city'] ?>" />
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Send</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
<?php include('includes/footer.php'); ?>