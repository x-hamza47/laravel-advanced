<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laravel</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<body>

    @if ($errors->has('invalid'))
      <div class="alert alert-danger">
          {{ $errors->first('invalid') }}
      </div>
    @endif

<h1 class="my-3">Welcome Guest User: @auth{{ auth()->user()->name }}@endauth</h1>
<a href="{{ route('auth.logout') }}" class="btn btn-danger">Logout</a >


</body>
</html>
