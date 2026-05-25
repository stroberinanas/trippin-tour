<x-layout-auth title="Login">
    <div class="container">
        <div class="section">
            <div class="right">
                @if (request('pesan') == 'gagal')
                    <h3 class="notice">
                        <center>Login Failed!</center>
                    </h3>
                @elseif(request('pesan') == 'berhasil_logout')
                    <h3 class="notice">
                        <center>Logout Successful!</center>
                    </h3>
                @elseif(request('pesan') == 'register_berhasil')
                    <h3 class="notice">
                        <center>Register Successful! Please login.</center>
                    </h3>
                @endif

                <div class="login">
                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf
                        <h2>Login</h2>
                        <p>Please fill in the requirements below:</p>
                        <input name="username" type="text" placeholder="Username" required>
                        <input name="password" type="password" placeholder="Password" required>
                        <button type="submit">Login</button>
                        <p>Don't have an account? <a href="/register">Register here</a></p>
                    </form>
                </div>
            </div>
            <div class="left">
                <img src="{{ asset('img/login.png') }}" alt="">
            </div>
        </div>
    </div>
</x-layout-auth>
