<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="{{ route('admin.users') }}">Users</a></li>
      <li><a href="{{ route('admin.cars') }}">Mobil</a></li>
      <li><a href="{{ route('admin.rents') }}">Sewa</a></li>
      <li>
        <form action="{{ route('logout') }}" method="post">
          @csrf
          <button type="submit">Logout</button>
        </form>
      </li>
    </ul>
  </div>
  <div class="main-content">
    @yield('content')
  </div>
</body>

</html>
