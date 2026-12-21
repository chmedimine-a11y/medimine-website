<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHIP Login | Medimine</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: slideIn 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        @keyframes slideIn {
            0% { transform: translateY(30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border-top: 6px solid #2ca1ff; /* Medimine Blue */
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #333;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
            margin-top: 8px;
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            transition: all 0.3s;
            font-size: 15px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2ca1ff;
            box-shadow: 0 0 8px rgba(44, 161, 255, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background-color: #2ca1ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #1a88e6;
            transform: translateY(-1px);
        }

        .login-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 13px;
            color: #888;
        }

        .login-footer a {
            color: #2ca1ff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
<link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"></head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Portal Login</h2>
                <p>Medimine Diagnostic & Consultation Center</p>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert-error">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('ship_auth/login_process') ?>">
                
                <div class="form-group">
                    <label>Medimine ID / Email</label>
                    <input type="text" name="id_email" placeholder="Enter your ID or Email" required autofocus>
                </div>

                <div class="form-group">
                    <label>Guardian Mobile / Password</label>
                    <input type="password" name="pass_mobile" placeholder="Enter Mobile or Password" required>
                </div>

                <button type="submit" class="login-btn">Login Now</button>
            </form>

            <div class="login-footer">
                <p>Having trouble? <a href="<?= base_url() ?>">Back To Home</a></p>
            </div>
        </div>
    </div>

</body>
</html>