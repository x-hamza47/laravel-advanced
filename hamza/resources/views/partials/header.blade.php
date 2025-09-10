<nav class="navbar navbar-expand-lg navbar-dark bg-dark position-fixed w-100">
    <div class="container">
      <a class="navbar-brand" href="#">Laravel Advanced - Welcome @auth{{ auth()->user()->name }}@endauth</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item me-2"><a href="{{ route('auth.logout') }}" class="btn btn-outline-warning">Logout</a></li>
          <li class="nav-item"><a class="btn btn-primary" href="{{ route('employee.create') }}">Add User</a></li>
        </ul>
      </div>
    </div>
  </nav>
  