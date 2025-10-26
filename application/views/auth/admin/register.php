<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="<?= base_url('assets') ?>/auth/register/assets/logo/operasisemut3.png" />
    <title>Register Users</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets') ?>/auth/register/styles.css" />
</head>

<body>
    <div class="container-main">
        <div class="row main">
            <div class="col-7 form-main">
                <div class="logo-img mb-4">
                    <img src="<?= base_url('assets') ?>/auth/register/assets/logo/operasisemut1.png" class="logo" alt="" />
                    <p>
                        Hello there. ready to make a new journey and some fascinating
                        experience with us?. let's start with your identity
                    </p>
                </div>

                <div class="form-section">
                    <form action="<?= base_url('login_admin/register') ?>" method="post">
                        <div class="form-input">
                            <label for="">Full Name</label>
                            <input type="text" name="nama" />
                        </div>
                        <div class="form-input">
                            <label for="">Email</label>
                            <input type="email" name="email" />
                        </div>
                        <div class="form-input">
                            <label for="">Phone</label>
                            <input type="number" name="phone" />
                        </div>
                        <div class="form-input">
                            <label for="">Password</label>
                            <input type="password" id="password" name="password" />
                            <i id="toggle" class="fa-regular fa-eye"></i>
                        </div>
                        <!-- <div class="form-input">
                            <label for="">Repeat Password</label>
                            <input type="password" id="password" />
                            <i id="toggle" class="fa-regular fa-eye"></i>
                        </div> -->
                        <div class="form-submit">
                            <button>Register</button>
                        </div>
                    </form>
                </div>
                <p class="register">
                    You already had an account? let's <a href="<?= base_url('login') ?>">Login</a> and let's
                    ride
                </p>
                <div class="footer">
                    <img src="<?= base_url('assets') ?>/auth/register//assets/logo/sinergimuda.png" alt="" />
                </div>
            </div>
            <div class="col-5 form-image">
                <img
                    src="<?= base_url('assets') ?>/auth/register/assets/cover/pexels-tima-miroshnichenko-6197110.jpg"
                    alt="" />
            </div>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script
        src="https://kit.fontawesome.com/b7fa0052b4.js"
        crossorigin="anonymous"></script>
    <script src="<?= base_url('assets') ?>/auth/register/scripts.js"></script>
</body>

</html>