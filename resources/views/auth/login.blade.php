<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - GlowAnalytics</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#f8dce4,#fceef2,#eebdcb);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}
.login-card{
    width:100%;
    max-width:420px;
    background:white;
    padding:40px 32px;
    border-radius:20px;
    box-shadow:0 10px 35px #9e627522;
}
.logo{text-align:center;margin-bottom:30px}
.logo h1{color:#ad657a;margin-bottom:8px}
.logo p{color:#987b84;font-size:14px}
label{display:block;font-weight:bold;margin:18px 0 8px;color:#563640}
input{
    width:100%;
    padding:13px;
    border:1px solid #e8bdca;
    border-radius:9px;
    outline:none;
}
input:focus{border-color:#be7890}
button{
    width:100%;
    padding:14px;
    margin-top:25px;
    border:0;
    border-radius:9px;
    background:#d98fa4;
    color:white;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
}
button:hover{background:#bd718b}
.error{
    background:#ffe2e2;
    color:#a52b3a;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:13px;
}
.success{
    background:#e4f5e8;
    color:#27643b;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}
.remember{
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:15px;
    font-size:13px;
}
.remember input{width:auto}
.footer{text-align:center;margin-top:25px;color:#987b84;font-size:12px}
</style>
</head>

<body>

<div class="login-card">

<div class="logo">
    <h1>🌸 GlowAnalytics</h1>
    <p>Skincare Data Analytics Dashboard</p>
    <p>Silakan login untuk melanjutkan</p>
</div>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="error">
    @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form action="{{ url('/login') }}" method="POST">
    @csrf

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        placeholder="Masukkan email"
        required
        autofocus
    >

    <label>Password</label>
    <input
        type="password"
        name="password"
        placeholder="Masukkan password"
        required
    >

    <label class="remember">
        <input type="checkbox" name="remember" value="1">
        Ingat saya
    </label>

    <button type="submit">Login</button>
</form>

<div class="footer">
    GlowAnalytics © 2026 🌷
</div>

</div>
</body>
</html>