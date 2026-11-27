<h1>Halo, {{ auth()->user()->name }}</h1>
<form method="POST" action="/keluar">
    @csrf
    <button type="submit">Keluar</button>
</form>