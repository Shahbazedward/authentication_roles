<h1>Welcome Admin, {{ $user->name }}</h1>
<a href="{{ url('/logout') }}"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>
<form id="logout-form" method="POST" action="{{ url('/logout') }}">
    @csrf
</form>
<p>You can manage users here.</p>