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
            <li><a class="dropdown-item" href="view-employees">View Employees</a></li>
            <li><a class="dropdown-item active text-bg-secondary" href="add-employees">Add Employees</a></li>
        </ul>
    </li>
@endsection

@section('add_employees')
    <p class="text-header align-middle mt-3">Add Employees</p>
    <div class="box-add-employees">
        <form action="/create" method="post">
            @csrf
            <div class="mb-3">
                <label for="inputName" class="form-label">Name</label><label style="color: rgb(230, 0, 0);">*</label>
                <input type="text" name="name" id="inputName" class="form-control" minlength="5" maxlength="20" placeholder="Enter name here" required>
            </div>
            <div class="mb-3">
                <label for="inputAge" class="form-label">Age</label><label style="color: rgb(230, 0, 0);">*</label>
                <input type="number" name="age" id="inputAge" class="form-control" min="21" placeholder="Enter age here" required>
            </div>
            <div class="mb-3">
                <label for="inputAddress" class="form-label">Address</label><label style="color: rgb(230, 0, 0);">*</label>
                <input type="text" class="form-control" id="inputAddress" minlength="10" maxlength="40" name="address" placeholder="Enter address here" required>
            </div>
            <div class="mb-3">
                <label for="inputPhone" class="form-label">Phone Number</label><label style="color: rgb(230, 0, 0);">*</label>
                <input type="tel" id="phone" name="phone" minlength="9" maxlength="12" pattern="08[0-9]{7,10}" class="form-control" placeholder="Enter phone number here (08...)" required>
            </div>
            <div class="d-grid d-md-flex gap-2 mt-4 justify-content-md-center">
                <button type="submit" class="btn btn-light btn-submit">Save</button>
                <a class="btn btn-light btn-submit-outline" href="/view-employees">Cancel</a>
            </div>
        </form>
    </div>
@endsection