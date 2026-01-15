<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login</title>
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .container {
      display: flex;
      max-width: 700px;
      width: 100%;
      background: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }
.left {
  flex: 1;
  background: url('{{ asset("slider/icon.png") }}') center/cover no-repeat;
  display: none;
  margin-top:20px;
  height:200px;  /* apni desired height yahan set karo */
}
    .right {
      flex: 1;
      padding: 20px 30px;
      box-sizing: border-box;
    }
    @media (min-width: 600px) {
      .left { display: block; }
    }
    h2 {
      margin: 0 0 20px;
      font-weight: 700;
      color: #333;
      text-align: center;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 8px 10px;
      margin: 8px 0;
      box-sizing: border-box;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    label {
      font-size: 14px;
      display: block;
      margin: 10px 0 15px;
      user-select: none;
    }
    button {
      width: 100%;
      padding: 10px 0;
      background-color: #007bff;
      border: none;
      border-radius: 4px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      font-size: 15px;
    }
    button:hover {
      background-color: #0056b3;
    }
    .error {
      color: #d9534f;
      font-size: 13px;
      margin-bottom: 10px;
    }
    ul.error-list {
      padding-left: 20px;
      margin: 0 0 10px;
      color: #d9534f;
      font-size: 13px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="left"></div>
  <div class="right">
    <h2>Admin Login</h2>

    @if (session('error'))
  <div class="error">{{ session('error') }}</div>
@endif

@if (session('success'))
  <div class="error" style="color: green;">{{ session('success') }}</div>
@endif

@if ($errors->any())
  <ul class="error-list">
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
      <input type="password" name="password" placeholder="Password" required>
      <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me</label>
      <button type="submit">Login</button>
    </form>
  </div>
</div>

</body>
</html>
