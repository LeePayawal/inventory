<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-container {
            max-width: 500px;
            margin: 0 auto;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .register-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 28px;
        }
        .register-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e1e8ed;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }
        .role-selection {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        .role-card {
            flex: 1;
            border: 3px solid #e1e8ed;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .role-card input[type="radio"] {
            display: none;
        }
        .role-card:hover {
            border-color: #667eea;
            transform: translateY(-3px);
        }
        .role-card input[type="radio"]:checked + label {
            color: white;
        }
        .role-card input[type="radio"]:checked ~ * {
            color: white;
        }
        .role-card.supplier input[type="radio"]:checked ~ .role-card-inner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .role-card.buyer input[type="radio"]:checked ~ .role-card-inner {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .role-card-inner {
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            transition: transform 0.2s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .input-group-text {
            background: transparent;
            border: 2px solid #e1e8ed;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="register-card">
                <div class="register-header">
                    <i class="fas fa-user-plus fa-3x mb-3"></i>
                    <h2>Create Account</h2>
                    <p>Join our inventory platform</p>
                </div>
                <div class="register-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> Please check the following:<br><br>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">I am a:</label>
                            <div class="role-selection">
                                <div class="role-card supplier">
                                    <input type="radio" name="role" value="supplier" id="supplier" {{ old('role') == 'supplier' ? 'checked' : '' }} required>
                                    <div class="role-card-inner">
                                        <label for="supplier" class="d-block mb-0" style="cursor: pointer;">
                                            <i class="fas fa-store fa-2x mb-2"></i>
                                            <h5 class="mb-1">Supplier</h5>
                                            <small>Sell products</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="role-card buyer">
                                    <input type="radio" name="role" value="buyer" id="buyer" {{ old('role') == 'buyer' ? 'checked' : '' }} required>
                                    <div class="role-card-inner">
                                        <label for="buyer" class="d-block mb-0" style="cursor: pointer;">
                                            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                            <h5 class="mb-1">Buyer</h5>
                                            <small>Buy products</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register w-100">
                            <i class="fas fa-user-check me-2"></i>Create Account
                        </button>

                        <div class="login-link">
                            Already have an account? <a href="{{ route('login') }}">Sign in here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>