<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <title>Login Admin</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
 <style>
 * {
 margin: 0;
 padding: 0;
 box-sizing: border-box;
 }
 body {
 background: #1e1e2e;
 color: #cdd6f4;
 font-family: 'JetBrains Mono', monospace;
 display: flex;
 justify-content: center;
 align-items: center;
 height: 100vh;
 }
 .login-card {
 background: #181825;
 border-radius: 10px;
 padding: 30px;
 box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
 width: 100%;
 max-width: 400px;
 }
 .login-card h3 {
 color: #f38ba8;
 text-align: center;
 margin-bottom: 20px;
 font-weight: 700;
 }
 .form-label {
 color: #cdd6f4;
 font-weight: 500;
 }
 .form-control {
 background: #11111b;
 border: 1px solid #45475a;
 color: #cdd6f4;
 border-radius: 6px;
 padding: 10px;
 }
 .form-control:focus {
 border-color: #f38ba8;
 box-shadow: 0 0 0 0.2rem rgba(243, 139, 168, 0.25);
 }
 .form-check-label {
 color: #cdd6f4;
 }
 .form-check-input:checked {
 background-color: #f38ba8;
 border-color: #f38ba8;
 }
 .btn-primary {
 background: #f38ba8;
 border: none;
 border-radius: 6px;
 padding: 10px;
 font-weight: 600;
 transition: background 0.3s;
 }
 .btn-primary:hover {
 background: #eba0ac;
 }
 .alert-danger {
 background: rgba(243, 69, 69, 0.1);
 border: 1px solid #f35369;
 color: #f35369;
 border-radius: 6px;
 }
 </style>
</head>
<body>
 <div class="login-card">
 <h3><i class="fas fa-lock"></i> Login Admin</h3>
 @if ($errors->any())
 <div class="alert alert-danger text-center p-2">
 {{ $errors->first('email') }}
 </div>
 @endif
 <form action="{{ route('admin.login.submit') }}" method="POST">
 @csrf
 <div class="mb-3">
 <label for="email" class="form-label">Email</label>
 <input type="email" id="email" name="email" class="form-control" required>
 </div>
 <div class="mb-3">
 <label for="password" class="form-label">Password</label>
 <input type="password" id="password" name="password" class="form-control" required>
 </div>
 <div class="form-check mb-3">
 <input class="form-check-input" type="checkbox" name="remember" id="remember">
 <label class="form-check-label" for="remember">Remember Me</label>
 </div>
 <div class="d-grid">
 <button type="submit" class="btn btn-primary">Login</button>
 </div>
 </form>
 </div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>