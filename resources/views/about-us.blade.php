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
    <div class="align-middle">
        <p class="text-header">About Us</p>
        <p class="paragraph-mid">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptates, molestiae sapiente iure dolore beatae, quisquam nemo, natus itaque numquam necessitatibus aspernatur iste labore exercitationem voluptate rerum in? Quos, illo veniam.</p>
    </div>
@endsection