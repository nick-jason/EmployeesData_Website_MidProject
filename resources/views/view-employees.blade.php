@extends('layouts.master')
@extends('partials.navbar')

@section('page_info')
    <li class="nav-item">
        <a class="nav-link" aria-current="page" href="home">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" aria-current="page" href="about-us">About Us</a>
    </li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Employees
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item active text-bg-secondary" href="view-employees">View Employees</a></li>
            <li><a class="dropdown-item" href="add-employees">Add Employees</a></li>
        </ul>
    </li>
@endsection

@section('view_employees')
    <div class="mt-3 mx-5">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a class="btn btn-outline-primary" href="add-employees" role="button">Add Employees</a>
        </div>
        <br>
        <div class="list-group">
            @foreach ($employeesList as $employees)
                <a href="#" class="list-group-item list-group-item-action" aria-current="true">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ $employees->name }}</h5>
                        <small>3 days ago</small>
                    </div>
                    <p class="mb-1">{{$employees->position}}</p>
                    <small>{{$employees->description}}</small>
                </a>
            @endforeach

        <!-- <div class="list-group">
            <a href="#" class="list-group-item list-group-item-action" aria-current="true">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Andi</h5>
                    <small>3 days ago</small>
                </div>
                <p class="mb-1">Manager</p>
                <small>Lorem ipsum dolor sit amet.</small>
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Andi</h5>
                    <small class="text-body-secondary">3 days ago</small>
                </div>
                <p class="mb-1">Manager</p>
                <small class="text-body-secondary">Lorem ipsum dolor sit amet.</small>
            </a>
            <a href="#" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Andi</h5>
                    <small class="text-body-secondary">3 days ago</small>
                </div>
                <p class="mb-1">Manager</p>
                <small class="text-body-secondary">Lorem ipsum dolor sit amet.</small>
            </a> -->
        </div>
    </div>
@endsection