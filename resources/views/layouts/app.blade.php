<!DOCTYPE html>
<html>
<head>
    <title>Menus</title>
    <style>
        .active {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a> |
    <a href="{{ route('photos') }}" class="{{ request()->routeIs('photos') ? 'active' : '' }}">Photos</a> |
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
</nav>

<hr>

<div>
    @yield('content')
</div>

<hr>

<footer>
    <p>Creado por el mismisimo Angel Beltran</p>
</footer>

</body>
</html>