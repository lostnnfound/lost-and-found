<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px;
        }

        .box {
            max-width: 360px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1877f2;
            color: #fff;
            border: 0;
            border-radius: 4px;
            font-weight: 600;
        }

        .msg {
            color: green;
        }

        .err {
            color: red;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2 style="text-align:center;">Login</h2>

        <?php if ($this->session->flashdata('msg')): ?>
            <div class="msg"><?= $this->session->flashdata('msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('errmsg')): ?>
            <div class="err"><?= $this->session->flashdata('errmsg') ?></div>
        <?php endif; ?>

        <?= form_open('auth/login') ?>
        <input type="text" name="username" placeholder="Username" value="<?= set_value('username') ?>">
        <?= form_error('username', '<div class="err">', '</div>') ?>

        <input type="password" name="password" placeholder="Password">
        <?= form_error('password', '<div class="err">', '</div>') ?>

        <button type="submit">Login</button>
        <?= form_close() ?>
    </div>
</body>

</html>