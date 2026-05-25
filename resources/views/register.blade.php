<x-layout-auth title="Register">
    <div class="container">
        <div class="section">
            <div class="right">
                @if (request('pesan') == 'gagal')
                    <h3 class="notice">
                        <center>Username "admin" tidak bisa digunakan!</center>
                    </h3>
                @endif

                <div class="login">
                    <form method="POST" action="{{ route('register.process') }}">
                        @csrf
                        <h2>Register</h2>
                        <p>Please fill in the requirements below:</p>
                        <input name="username" type="text" placeholder="Username" required>
                        <input name="password" type="password" placeholder="Password" required>
                        <button type="submit">Register</button>
                        <p>Already have an account? <a href="/login">Login here</a></p>
                    </form>
                </div>
            </div>
            <div class="left">
                <img src="{{ asset('img/login.png') }}" alt="">
            </div>
        </div>
    </div>
</x-layout-auth>
