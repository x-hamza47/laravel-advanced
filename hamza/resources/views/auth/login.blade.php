@extends('auth.main')

@section('title', 'Login')

@section('content')

<!-- Login Form -->
<div class="form-container bg-secondary-subtle p-3 rounded w-50 mx-auto">
    <h4 class="form-title">Login</h4>
    @if ($errors->has('invalid'))
      <div class="alert alert-danger">
          {{ $errors->first('invalid') }}
      </div>
    @endif
    <form action="{{ route('user.login') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="loginEmail" class="form-label">Email address</label>
        <input type="text" value="{{ old('email') }}" name="email" class="form-control @error('email') is-invalid @enderror" id="loginEmail" placeholder="Enter email">
        @error('email')
         <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="loginPassword" class="form-label">Password</label>
        <input type="password" value="{{ old('password') }}" name="password" class="form-control @error('password') is-invalid @enderror" id="loginPassword" placeholder="Password">
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
      <div class="mt-3 text-center">
        <p class="m-0">Don't have an account? <a href="{{ url('/register') }}" class="link-primary">Register</a></p>
      </div>
    </form>
</div>
    
@endsection
