@extends('layouts.master')
@extends('partials.navbar')

@section('page_info')
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="home">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" aria-current="page" href="about-us">About Us</a>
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

@section('konten_utama')
    <div class="box">
        <p class="text-header">PT ECOAS Employee Management Page</p>
        <p class="text-desc" style="text-align: center;">A website to manage company employment</p>
    </div>
@endsection