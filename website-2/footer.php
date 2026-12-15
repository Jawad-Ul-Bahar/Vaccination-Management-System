<!-- Footer Start -->
<footer class="container-fluid vax-footer text-light mt-5 pt-5">
    <div class="container py-4">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="vax-brand mb-3">
                    <span class="vax-brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5l8-3zm-1.2 5v3.8H7v2.4h3.8V17h2.4v-3.8H17v-2.4h-3.8V7h-2.4z"/></svg></span>
                    <span>
                        <span class="vax-brand-name" style="color:#fff">VaxiCare</span>
                        <span class="vax-brand-sub">Vaccination Management</span>
                    </span>
                </a>
                <p class="mb-0">One place for parents to find hospitals, check live vaccine availability, book appointments and track every vaccination record.</p>
            </div>
            <div class="col-lg-2 col-md-6">
                <h4 class="mb-4">Parents</h4>
                <div class="d-flex flex-column">
                    <a class="mb-2" href="signup.php">Create account</a>
                    <a class="mb-2" href="add_child.php">Register child</a>
                    <a class="mb-2" href="appointment.php">Book appointment</a>
                    <a class="mb-2" href="appointments.php">My appointments</a>
                    <a href="vaccine_report.php">Vaccination reports</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">Find Care</h4>
                <div class="d-flex flex-column">
                    <a class="mb-2" href="search-hospital.php">Search hospitals</a>
                    <a class="mb-2" href="search-vaccines.php">Search vaccines</a>
                    <a class="mb-2" href="about.php">About VaxiCare</a>
                    <a href="contact.php">Contact</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">Hospitals &amp; Admin</h4>
                <p>Hospitals manage vaccine stock and approve appointments from the panel. Administrators oversee hospitals, vaccines and parent requests.</p>
                <a class="btn btn-light rounded-pill px-4" href="../adminpanel/login.php">Hospital / Admin Login</a>
            </div>
        </div>
    </div>
    <div class="container border-top border-secondary py-4 d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> VaxiCare — Vaccination Management System.</span>
        <span>Built by Jawad Ul Bahar</span>
    </div>
</footer>
<!-- Footer End -->

<?php include __DIR__ . '/assistant-widget.php'; ?>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
