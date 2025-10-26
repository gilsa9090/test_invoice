<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="<?= base_url('assets') ?>/auth/login/assets/logo/operasisemut3.png" />
    <title><?= $title ?></title>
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
    <link rel="stylesheet" href="<?= base_url('assets') ?>/auth/login/styles.css" />
</head>

<body>
    <div class="row main">
        <div class="col-5 form-image">
            <img src="<?= base_url('assets') ?>/auth/login/assets/cover/personal cleaning.jpg" alt="" />
        </div>
        <div class="col-7 form-main">
            <div class="logo-img mb-4">
                <img src="<?= base_url('assets') ?>/auth/login/assets/logo/operasisemut1.png" class="logo" alt="" />
                <p>
                    Welcome to our platform, fill up your account and lets ride beyond
                    the time
                </p>
            </div>

            <div class="form-section">
                <form action="<?= base_url('login/proses') ?>" method="post">
                    <div class="form-input">
                        <label for="">Email</label>
                        <input type="email" name="email" />
                    </div>
                    <div class="form-input">
                        <label for="">Password</label>
                        <input type="password" name="password" id="password" />
                        <i id="toggle" class="fa-regular fa-eye"></i>
                    </div>
                    <div class="form-submit">
                        <button type="submit">Login</button>
                    </div>
                </form>
            </div>
            <p class="register">
                haven't account yet?. let's go to <a href="<?= base_url('login/register') ?>">Register</a> and make a
                new journey together
            </p>
            <div class="footer">
                <img src="<?= base_url('assets') ?>/auth/login/assets/logo/sinergimuda.png" alt="" />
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
    <script src="<?= base_url('assets') ?>/auth/login/scripts.js"></script>
</body>

</html>