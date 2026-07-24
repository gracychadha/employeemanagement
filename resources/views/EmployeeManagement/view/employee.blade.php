@extends('EmployeeManagement.layout.master')

@section('content')

    <h2>Employee Data</h2>

    <form action="{{ route('employee.store') }}" method="POST">
        @csrf

        <select name="department_id" required>
            <option value="">Select Department</option>

            @foreach($departments as $department)
                <option value="{{ $department->id }}">
                    {{ $department->name }}
                </option>
            @endforeach
        </select>

        <input type="text" name="name" placeholder="Enter Name">
        <input type="email" name="email" placeholder="Enter Email">
        <input type="text" name="designation" placeholder="Enter Designation">

        <button type="submit">Submit</button>
    </form>

    <hr>

    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Designation</th>
            <th>Department</th>
            <th>Company</th>
            <th>City</th>
            <th>Actions</th>
        </tr>

        @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->designation }}</td>
                <td>{{ $employee->department->name }}</td>
                <td>{{ $employee->department->company->name }}</td>
                <td>{{ $employee->department->company->city }}</td>

                <td>
                    <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <select name="department_id">
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ $employee->department_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text" name="name" value="{{ $employee->name }}">
                        <input type="email" name="email" value="{{ $employee->email }}">
                        <input type="text" name="designation" value="{{ $employee->designation }}">

                        <button type="submit">Update</button>
                    </form>

                    <form action="{{ route('employee.delete', $employee->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" onclick="return confirm('Delete this employee?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>


    
@endsection