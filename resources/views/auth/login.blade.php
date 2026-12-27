<x-layouts.app title="User Login">

    <h1>User Login</h1>

    <form action="{{ route('users.login.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                required
            >

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('users.register') }}">Register here</a>
    </p>

</x-layouts.app>