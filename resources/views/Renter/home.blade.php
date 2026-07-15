<div>
    <h1>Selamat Datang Renter</h1>
    <form action="{{ route('logout') }}" method="GET">
        @csrf
        <button type="submit" class="dropdown-item custom-logout-item">Logout</button>
    </form>
</div>
