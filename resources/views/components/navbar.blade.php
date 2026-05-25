<div class="container">
    <header>
        <div class="title">
            <a href="/home">
                <p>trippin.</p>
            </a>
        </div>
        <nav>
            <ul class="pages">
                <li><a class="item" href="/home">Home</a></li>
                <li><a class="item" href="/tour">Tour</a></li>
                @if (session('username'))
                    @if (session('role') == 'admin')
                        <li><a class="item" href="/payment/admin">Payment</a></li>
                    @else
                        <li><a class="item" href="/payment">Payment</a></li>
                    @endif
                @endif
                <li><a class="item" href="/about">About</a></li>
            </ul>
        </nav>
        <div class="button">
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasBottom">Contact Us</button>

            @if (session('username'))
                <a href="{{ route('logout.process') }}"><button>Logout</button></a>
            @else
                <a href="{{ route('login') }}"><button>Login</button></a>
            @endif
        </div>
    </header>
</div>
