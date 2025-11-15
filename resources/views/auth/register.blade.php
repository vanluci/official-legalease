<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Legal Ease</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f4c81;
            --muted: #6c757d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(2, 6, 23, .06);
            max-width: 660px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
        }

        .panel-left {
            background: linear-gradient(135deg, var(--primary), #1a76c2);
            color: #fff;
            padding: 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .panel-left h2 {
            margin: 0 0 8px;
            font-size: 24px
        }

        .panel-left p {
            margin: 0;
            color: rgba(255, 255, 255, .9);
        }

        .panel-right {
            padding: 32px
        }

        .brand {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 20px
        }

        .brand-text {
            font-weight: 600;
            color: var(--primary)
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px
        }

        .form-group {
            margin-bottom: 12px
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #e6eef6;
            border-radius: 6px
        }

        .alert {
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 6px
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b
        }

        .btn {
            width: 100%;
            padding: 12px 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px
        }

        @media (max-width:768px) {
            .container {
                grid-template-columns: 1fr
            }

            .form-grid {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="panel-left">
            <h2>Create an account</h2>
            <p>Register to access Professional Notary services, manage appointments, and more.</p>
        </div>
        <div class="panel-right">
            <div class="brand"><i class="fas fa-balance-scale"></i><span class="brand-text">Legal Ease</span></div>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input id="first_name" name="first_name" type="text"
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input id="last_name" name="last_name" type="text"
                            class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}"
                            required>
                        @error('last_name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email"
                        class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" type="tel" class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control"
                        required>
                </div>

                <button type="submit" class="btn">Create Account</button>

                <div style="margin-top:12px; text-align:center; font-size:13px; color:#666">By signing up you agree to
                    our Terms & Privacy.</div>

                <div style="margin-top:12px; text-align:center; font-size:14px; color:#666">Already have an account? <a
                        href="{{ route('login') }}">Sign in</a></div>
            </form>
        </div>
    </div>
</body>

</html>