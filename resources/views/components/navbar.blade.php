<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Recipe Management System</a>

    <div>
        
    @auth

        <span>Welcome {{ auth()->user()->name }}</span>

        <form action="{{ route('users.logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Login</a>
        
        <a href="{{ route('users.register') }}">Register</a>
    @endguest
    
    </div>
</nav>