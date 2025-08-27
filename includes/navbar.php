<div class="bg-dark">
<div class="container">
    <div class="row">
        <div class="col-md-12">
                <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container-fluid">
                    <?php
                    $prefix = (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'includes') ? '../' : '';
                    ?>
                    <a class="navbar-brand" href="<?= $prefix ?>index.php">Verification and Validation test</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                        <a class="nav-link active" href="<?= $prefix ?>index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $prefix ?>includes/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $prefix ?>includes/users.php">Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $prefix ?>includes/register.php">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $prefix ?>includes/login.php">Login</a>
                        </li>
                    </ul>



                    </div>
                </div>
                </nav>
        </div>
    </div>
</div>
</div>
