
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SMKN 4</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #898e89;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 10px;
        }

        .login-box p {
            color: #777;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #24e1df;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #16c5c3;
        }

        .error {
            color: red !important;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>SMKN 4 TASIKMALAYA</h2>

    <p>Silakan login terlebih dahulu</p>

    <?php if($errors->any()): ?>
        <p class="error">
            <?php echo e($errors->first()); ?>

        </p>
    <?php endif; ?>

    <form action="<?php echo e(route('login.process')); ?>" method="POST">

        <?php echo csrf_field(); ?>

        <input
            type="email"
            name="email"
            placeholder="Masukkan Email"
            value="<?php echo e(old('email')); ?>"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required
        >

        <button type="submit">LOGIN</button>

    </form>

</div>

</body>
</html>
<?php /**PATH C:\Users\Admin\projek-syifa-Laravel13\resources\views/login.blade.php ENDPATH**/ ?>