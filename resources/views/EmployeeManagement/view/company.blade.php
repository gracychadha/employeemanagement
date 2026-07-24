@extends('EmployeeManagement.layout.master')
@section('content')
    <h2 class="mb-2">Company Data</h2>
    <form action="{{ route('company.store') }}" method="POst">
        @csrf
        <input type="text" name="name" placeholder="Enter name">
        <input type="text" name="city" placeholder="Enter city">
        <button type="submit">Submit</button>

    </form>

    

@endsection