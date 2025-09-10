@extends('auth.main')

@section('title', 'Register')

@section('content')
<!-- Register Form -->
<div class="form-container bg-secondary-subtle p-3 rounded w-50 mx-auto">
    <h4 class="form-title">Register</h4>
    <form action="{{ route('register.save') }}" method="POST">
      @csrf
      {{-- ?? Name --}}
      <div class="mb-3">
        <label for="regName" class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="regName" placeholder="Enter full name">
        @error('name')
         <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      {{-- ?? Email --}}
      <div class="mb-3">
        <label for="regEmail" class="form-label">Email address</label>
        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" id="regEmail" placeholder="Enter email">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      {{-- ?? Age --}}
      <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" id="age" placeholder="Enter your age">
        @error('age')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      {{-- ? Role --}}
      <div class="mb-3">
        <label for="Input3" class="form-label">Access Level</label>
        <select class="form-select @error('role') is-invalid @enderror" id="Input3" name="role">
            <option selected disabled>Select access level</option>
            <option value="admin">Admin</option>
            <option value="guest">Guest</option>
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      {{-- ?? Password --}}
      <div class="mb-3">
        <label for="regPassword" class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="regPassword" placeholder="Create password">
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- ? City --}}
      <div class="mb-3">
        <label for="Input4" class="form-label">City</label>
        <select class="form-select @error('city') is-invalid @enderror" id="Input4" name="city">
            <option selected disabled>Select City</option>
            <option value="Karachi">Karachi</option>
            <option value="Lahore">Lahore</option>
            <option value="Islamabad">Islamabad</option>
        </select>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      {{-- ? Status --}}
      <div class="mb-3">
        <label for="Input5" class="form-label">Status</label>
        <select class="form-select @error('status') is-invalid @enderror" id="Input5" name="status">
            <option selected disabled>Select Status</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-success w-100">Register</button>
      <div class="mt-3  text-center">
        <p class="m-0">Already have an account? <a href="{{ url('/') }}" class="link-primary">Login</a></p>
      </div>
    </form>
  </div>
    
@endsection