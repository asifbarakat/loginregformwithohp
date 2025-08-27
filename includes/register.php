<?php
session_start();
$page_title = "Registration Form";
include('navbar.php');
include('header.php');
?>

<div class="py-5">
    <div class="container">
        <?php if(isset($_SESSION['status']) && $_SESSION['status'] !== ''): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_SESSION['status']); unset($_SESSION['status']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card-shadow">
                    <div class="card-header">
                        <h5>Registration Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="code.php" method="POST" autocomplete="off">
                            <div class="form-group mb-3">
                                <label for="username">Username</label>
                                <input type="text" name="username" id="username" class="form-control" required>
                            </div>
                             <div class="form-group mb-3">
                                <label for="phone">Phone Number</label>
                                <input type="tel" name="phone" id="phone" class="form-control" required pattern="[0-9\-\+\s\(\)]{7,20}" placeholder="e.g. +1 555 123 4567">
                                <div class="form-text">7–15 digits; you can include +, spaces, or dashes.</div>
                            </div>
                             <div class="form-group mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password" minlength="8">
                                <div class="form-text">Min 8 chars with upper, lower, and a number.</div>
                            </div>
                             <div class="form-group mb-3">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" name="confirm" id="confirm_password" class="form-control" required autocomplete="new-password">
                            </div>
                            <div class="form-group">
                                <button type="submit" name="register_btn" class="btn btn-primary">Register Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include('footer.php');