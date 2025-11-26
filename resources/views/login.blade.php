<h2>LOGIN SISTEM MAGANG</h2>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" placeholder="Masukkan Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Masukkan Password" required>
    <br><br>

    <button type="submit">LOGIN</button>
</form>

<hr>

<p><b>ADMIN</b></p>
Email: admin@gmail.com <br>
Password: admin123

<p><b>GUEST</b></p>
Email: bebas <br>
Password: guest123
