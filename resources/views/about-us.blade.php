@extends('layouts.master')
@extends('partials.navbar')

@section('page_info')
    <li class="nav-item">
        <a class="nav-link" aria-current="page" href="home">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="about-us">About Us</a>
    </li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Employees
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="view-employees">View Employees</a></li>
            <li><a class="dropdown-item" href="add-employees">Add Employees</a></li>
        </ul>
    </li>
@endsection

@section('about_us')
    <p class="text-header" style="margin-top: 10%">About Us</p>
    <p class="text-desc">Welcome to the official employee management platform website of PT ECOAS, developed to support the company's internal operations efficiently. This website serves as a centralized system for displaying employee lists, adding new employee data, updating existing staff information, and managing the deletion of employee data who are no longer working at PT ECOAS, ensuring that our human resources data is always accurate and well-managed.</p>
@endsection