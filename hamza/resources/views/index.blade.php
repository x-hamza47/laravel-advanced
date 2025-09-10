@extends('dashboard')


{{-- ! Alert Box --}}
@section('alert')
    {{-- @php
    $message = 'This is php method';
@endphp
    <x-alert type="success" role="flash" message="{{ $message }}"/>
    <x-alert type="danger" dismissible=false id="firstId" class="m-4" role="alert" :$message/>
    <x-alert/> --}}

    {{-- @foreach (['success', 'danger'] as $type)
        @if (session($type))
            <x-alert :$type :message="session($type)" dismissible class="mt-4"/>
        @endif
    @endforeach --}}

    {{-- ! Slot Component --}}

    <x-alert type='danger'>
        <x-slot:title class="text-primary">
            This is HEading
        </x-slot>
        <p class="mb-0">Whenever you need to.
            {{ $component->link('This is Testing',route('employee.create')) }}
        </p>
    </x-alert>
@endsection
{{-- ! Alert End --}}

@section('content')
    <div class="container-fluid w-75 bg-dark  px-3 py-4 rounded text-light">
        <table
            class="table table-secondary table-striped table-hover align-middle text-center border  border-dark-subtle table-bordered">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="p-3">ID</th>
                    <th scope="col" class="p-3">Employee Name</th>
                    <th scope="col" class="p-3">Email</th>
                    <th scope="col" class="p-3">Department</th>
                    <th scope="col" class="p-3">Salary</th>
                    <th scope="col" class="p-3">City</th>
                    <th scope="col" class="p-3">View</th>
                    <th scope="col" class="p-3">Update</th>
                    <th scope="col" class="p-3">Delete</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach ($emps as $emp)
                    <tr>
                        <td scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $emp->employee_name }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->department }}</td>
                        <td>{{ $emp->salary }}</td>
                        <td>{{ $emp->city }}</td>
                        <td> <a href="{{ route('employee.show', $emp->employee_id) }}"
                                class="btn btn-primary btn-sm">View</a></td>
                        <td> <a href="{{ route('employee.edit', $emp->employee_id) }}"
                                class="btn btn-warning btn-sm">Update</a></td>
                        <td>
                            <form action="{{ route('employee.destroy', $emp->employee_id) }}" method="POST"
                                onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        {{-- <div class="mt-5">
        {{ $emps->links() }}
    </div> --}}
    </div>
@endsection
