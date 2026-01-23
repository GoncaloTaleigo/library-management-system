<header>
    <img src="{{ asset('img/logo.png') }}" alt="Library Management System Logo">

    @auth
        <form action="/logout" method="post">

            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">User Login</a></li>
            <li><a href="">User Signup</a></li>
            <li><a href="">Admin Login</a></li>
        </ul>
    @endguest


    @auth
        <ul>
            <li><a href="{{ route('dashboard') }}">Dahsboard</a></li>
            <li><a href="{{ route('issuedBooks')}}">Issued Books</a></li>
            <li>Account</li>
            <ul>
                <li><a href="{{ route('profile') }}">Profile</a></li>
                <li><a href="">Chane Password</a></li>
            </ul>
        </ul>

    @endauth
</header>
