<?php include('includes/header.php'); ?>


<?php include('includes/sidebar.php'); ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span> Add Client Information</h4>

        <!-- Basic Layout -->
        <div class="row">

            <div class="col-xl">
                <div class="card mb-4">
                    <div class="card-body">
                        <form action="<?= base_url();?>Add-Client" method="POST">
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-fullname">Full Name</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-fullname2" class="input-group-text"><i class="bx bx-user"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="basic-icon-default-fullname"
                                        placeholder="John Doe"
                                        aria-label="John Doe"
                                        name="name"
                                        aria-describedby="basic-icon-default-fullname2" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Company</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                        placeholder="ACME Inc."
                                        aria-label="ACME Inc."
                                           name="company"
                                        aria-describedby="basic-icon-default-company2" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Website URL</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                       id="website"
                                        class="form-control"
                                        placeholder="www.example.com."
                                        aria-label="www.example.com."
                                           name="website"
                                        aria-describedby="basic-icon-default-company2" required/>
                                         
                                </div>
                                <small id="domain-error" class="text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Cpanel Link</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                           name="cpanel"
                                        aria-describedby="basic-icon-default-company2" required/>
                                </div>
                            </div>
                             <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Cpanel User-Name</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                           name="username"
                                        aria-describedby="basic-icon-default-company2" required/>
                                </div>
                            </div>
                             <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Cpanel Password</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                           name="password"
                                        aria-describedby="basic-icon-default-company2" required/>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Live Date</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="date"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                        placeholder="1/1/2025."
                                        aria-label="1/1/2025."
                                           name="livedate"
                                        aria-describedby="basic-icon-default-company2" required/>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Renewal Period</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="number"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                        name="renewperiod"
                                        aria-describedby="basic-icon-default-company2" required/>
                                </div>
                            </div>
                         
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-email">Email</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                    <input
                                        type="email"
                                        id="basic-icon-default-email"
                                        class="form-control"
                                        placeholder="john.doe"
                                        aria-label="john.doe"
                                           name="email"
                                        aria-describedby="basic-icon-default-email2" />
                                    <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
                                </div>
                                <div class="form-text">You can use letters, numbers & periods</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-phone">Phone No</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-phone2" class="input-group-text"><i class="bx bx-phone"></i></span>
                                     <input
                                        type="text"
                                        id="basic-icon-default-phone"
                                        class="form-control phone-mask"
                                        placeholder="658 799 8941"
                                        aria-label="658 799 8941"
                                           name="contact"
                                           />
                                    <!--<input-->
                                    <!--    type="text"-->
                                    <!--    id="basic-icon-default-phone"-->
                                    <!--    class="form-control phone-mask"-->
                                    <!--    placeholder="658 799 8941"-->
                                    <!--    aria-label="658 799 8941"-->
                                    <!--       name="contact"-->
                                    <!--        pattern="^[0-9]{3} [0-9]{3} [0-9]{4}$"-->
                                    <!--    aria-describedby="basic-icon-default-phone2" />-->
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-message">Address</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-comment"></i></span>
                                    <textarea
                                        id="basic-icon-default-message"
                                        class="form-control"
                                        placeholder="Please Add Address Sirsonite"
                                        aria-label="Please Add Address Sirsonite"
                                           name="address"
                                        aria-describedby="basic-icon-default-message2"></textarea>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="GSTIN">GSTIN</label>
                                <div class="input-group input-group-merge">
                                    <span id="GSTIN" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="GSTIN"
                                        class="form-control"
                                        name="GSTIN"
                                        aria-describedby="GSTIN" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">Country</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                          name="country"
                                        aria-describedby="basic-icon-default-company2" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">State</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                          name="state"
                                        aria-describedby="basic-icon-default-company2" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-icon-default-company">City</label>
                                <div class="input-group input-group-merge">
                                    <span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-buildings"></i></span>
                                    <input
                                        type="text"
                                        id="basic-icon-default-company"
                                        class="form-control"
                                          name="city"
                                        aria-describedby="basic-icon-default-company2" />
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->



    <div class="content-backdrop fade"></div>
</div>
<!-- Content wrapper -->
<script>
 $(document).ready(function () {
    $("#website").on("blur", function () {
        var domain = $(this).val().trim();

        if (domain !== "") {
            // Normalize input (remove https://, http://, www., and trailing slashes)
            var normalizedDomain = domain.replace(/^(https?:\/\/)?(www\.)?/, '').replace(/\/+$/, '');

            // Validate domain format
            var domainRegex = /^[A-Za-z0-9.-]+$/;
            if (!domainRegex.test(normalizedDomain)) {
                $("#domain-error").text("Invalid domain format.");
                return;
            }

            // Send AJAX request
            $.ajax({
                url: "check-domain",
                type: "POST",
                data: { website: normalizedDomain },
                dataType: "json",
                success: function (response) {
                    if (response.exists) {
                        $("#domain-error").text("This domain is already registered.");
                        $("#website").val(""); // Clear input if domain exists
                    } else {
                        $("#domain-error").text(""); // Clear error message
                    }
                },
                error: function () {
                    $("#domain-error").text("Error checking domain.");
                }
            });
        }
    });
});


</script>










<?php include('includes/footer.php'); ?>