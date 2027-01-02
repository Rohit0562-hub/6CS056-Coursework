<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Recipe Management System</a>

    <div class="navbar-right">
        
    @auth

        <a href="{{ route('recipe.index') }}" class="nav-link">Recipes</a>

        <span class="welcome-text">Welcome {{ auth()->user()->name }}</span>

        <form action="{{ route('users.logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}" class="nav-link">Login</a>
        
        <a href="{{ route('users.register') }}" class="register-btn">Register</a>
    @endguest
    
    </div>
</nav>