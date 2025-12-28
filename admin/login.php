<?php
session_start();
include("include/connection.php");

/* ===== ALREADY LOGIN CHECK ===== */
if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = mysqli_real_escape_string($conn, $_POST['password']);
    $promo_code = isset($_POST['pro_code']) ? mysqli_real_escape_string($conn, $_POST['pro_code']) : '';

    if (!empty($promo_code)) {
        $query = "SELECT * FROM admin 
                  WHERE username='$username' 
                  AND password='$password' 
                  AND promo_code='$promo_code'
                  LIMIT 1";
    } else {
        $query = "SELECT * FROM admin 
                  WHERE username='$username' 
                  AND password='$password'
                  LIMIT 1";
    }

    $sql = mysqli_query($conn, $query);

    if ($sql && mysqli_num_rows($sql) === 1) {

        $_SESSION['admin_login'] = true;
        $_SESSION['username']    = $username;

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exora Overseas - Login</title>

    <link rel="icon" type="image/png" href="assets/images/pnglogo.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/remixicon.css">
    <link rel="stylesheet" href="assets/css/lib/bootstrap.min.css">
</head>

<body>

<section class="auth bg-base d-flex flex-wrap">
    <div class="auth-left d-lg-block d-none">
        <div class="d-flex align-items-center flex-column h-100 justify-content-center">
            <img src="assets/images/login.jpg" alt="">
        </div>
    </div>

    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
        <div class="max-w-464-px mx-auto w-100">

            <div>
                <img src="assets/images/pnglogo.png" alt="" class="mb-24">
                <h4 class="mb-12">Sign In to your Account</h4>
                <p class="mb-32 text-secondary-light text-lg">
                    Welcome back! please enter your detail
                </p>
            </div>

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">

                <div class="icon-field mb-16">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mage:user"></iconify-icon>
                    </span>
                    <input type="text" name="username"
                        class="form-control h-56-px bg-neutral-50 radius-12"
                        placeholder="Username" required>
                </div>

                <div class="position-relative mb-20">
                    <div class="icon-field">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                        </span>
                        <input type="password" name="password"
                            class="form-control h-56-px bg-neutral-50 radius-12"
                            id="your-password" placeholder="Password" required>
                    </div>
                    <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16"
                        data-toggle="#your-password"></span>
                </div>

                <div class="icon-field mb-16">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mdi:key-variant"></iconify-icon>
                    </span>
                    <input type="text" name="pro_code"
                        class="form-control h-56-px bg-neutral-50 radius-12"
                        placeholder="Pro Code (optional)">
                </div>

                <button type="submit"
                    class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32">
                    Sign In
                </button>

            </form>
        </div>
    </div>
</section>

<script src="assets/js/lib/jquery-3.7.1.min.js"></script>
<script src="assets/js/lib/iconify-icon.min.js"></script>

<script>
$('.toggle-password').on('click', function () {
    const input = $($(this).data('toggle'));
    input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
});
</script>

</body>
</html>
