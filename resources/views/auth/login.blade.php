<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legal Ease - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a3a5f;
            --light: #f8f9fa;
            --radius: 8px
        }

        * {
            box-sizing: border-box
        }

        body {
            font-family: Segoe UI, Arial, sans-serif;
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column
        }

        .logo-header {
            text-align: center;
            padding: 40px 16px
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px
        }

        .logo i {
            font-size: 2.2rem;
            color: var(--primary)
        }

        .logo-text {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.6rem
        }

        .tagline {
            color: #6c757d;
            margin-top: 6px
        }

        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px
        }

        .card {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            max-width: 440px;
            width: 100%;
            padding: 32px
        }

        h1 {
            color: var(--primary);
            margin: 0 0 6px;
            font-size: 1.4rem
        }

        p.lead {
            color: #6c757d;
            margin: 0 0 18px
        }

        .form-group {
            margin-bottom: 14px
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem
        }

        input.form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e6e6e6;
            border-radius: 6px
        }

        .password-toggle {
            position: relative
        }

        .password-toggle .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: 0;
            color: #6c757d
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 0;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            cursor: pointer
        }

        .small {
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
            margin-top: 12px
        }

        .alert {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
            background: #fdecea;
            color: #92201a
        }

        @media(max-width:480px) {
            .card {
                padding: 20px
            }
        }
    </style>
</head>

<body>
    <div class="logo-header">
        <div class="logo"><i class="fas fa-balance-scale"></i>
            <div class="logo-text">Legal Ease</div>
        </div>
        <div class="tagline">Professional Notary Services Made Easy</div>
    </div>

    <div class="auth-container">
        <div class="card">
            <h1>Welcome Back</h1>
            <p class="lead">Sign in to your account to continue</p>

            @if($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required
                        autofocus>
                </div>

                <div class="form-group password-toggle">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                    <button type="button" class="toggle-password" aria-label="Toggle password visibility"><i
                            class="fas fa-eye"></i></button>
                </div>

                <div class="form-group">
                    <label style="font-weight:500"><input type="checkbox" name="remember"> Remember me</label>
                </div>

                <button type="submit" class="btn">Sign In</button>
            </form>

            <div class="small">Don't have an account? <a href="/register">Sign up</a></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const toggle = document.querySelector('.toggle-password');
            const input = document.getElementById('password');
if(toggle && input){
                toggle.addEventListener('click', function(){
                    if(input.type === 'password'){ input.type = 'text'; this.innerHTML = '<i class="fas fa-eye-slash"></i>'; }
                    else{ input.type = 'password'; this.innerHTML = '<i class="fas fa-eye"></i>'; }
                });
            }
        });
    </script>
</body>

</html>