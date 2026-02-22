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
        <p class="text-header mt-3">Employees List</p>
        <div class="d-grid gap-2 justify-content-md-end">
            <a class="btn btn-outline1" href="add-employees" role="button">Add Employees</a>
        </div>
        <br>
        <table class="table-responsive">
            <table class="table align-middle table-bordered table-striped sticky-top">
                <thead class="table-success sticky-top">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Age</th>
                        <th scope="col">Address</th>
                        <th scope="col">Phone Number</th>
                        <th scope="col">Created at</th>
                        <th scope="col">Updated at</th>
                        <th scope="col">Id</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesList as $employees)
                        <tr>
                            <th scope="row" class="align-middle">{{ $loop->iteration }}</th>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->name }}</td>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->age }}</td>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->address }}</td>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->phone }}</td>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->created_at->format('M d, Y') }}</td>
                            <td class="align-middle" style="color: rgb(52, 52, 52);">{{ $employees->updated_at->format('M d, Y') }}</td>                        
                            <td class="align-middle" style="color: grey;">{{ $employees->id }}</td>
                            <td class="d-grid d-md-flex gap-2 justify-content-md-end">
                                <a class="btn btn-edit" href="{{ route('showUpdate', $employees->id) }}">Edit</a>
                                <!-- <form action="{{ route('delete', $employees->id) }}" method="post" style="margin-bottom: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-delete">Delete</button>
                                </form> -->
                                <a href='#myModal{{ $employees->id }}' class="btn btn-danger btn-delete trigger-btn" data-toggle="modal">Delete</a>
                            </td>
                        </tr>
                        <div id="myModal{{ $employees->id }}" class="modal fade">
                            <div class="modal-dialog modal-confirm">
                                <div class="modal-content">
                                    <div class="modal-header flex-column">
                                        <div class="icon-box">
                                            <i class="material-icons">&#xE5CD;</i>
                                        </div>						
                                        <h4 class="modal-title w-100">Are you sure? id: {{ $employees->id }}</h4>	
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Do you really want to delete these records? This process cannot be undone.</p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <form action="{{ route('delete', $employees->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </table>
    </div>
@endsection