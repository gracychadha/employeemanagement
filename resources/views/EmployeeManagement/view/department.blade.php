@extends('EmployeeManagement.layout.master')
@section('content')
    <h2 class="mb-2">Department Data</h2>
    <form action="{{ route('department.store') }}" method="POst">
        @csrf
        <select name="company_id" required>
            <option value="">Select Company</option>
            @foreach($companies as $comapany)
            <option value="{{ $comapany->id }}">{{ $comapany->name }}</option>
            @endforeach
        </select>
        <input type="text" name="name" placeholder="Enter name">
        <button type="submit">Submit</button>

    </form>



@endsection