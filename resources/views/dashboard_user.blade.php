<h1>Welcome User, {{ $user->name }}</h1>
<a href="{{ url('/logout') }}"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>
<form id="logout-form" method="POST" action="{{ url('/logout') }}">
    @csrf
</form>
<p>This is your user dashboard.</p>