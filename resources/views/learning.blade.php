@extends('layouts.master')

@section('konten_utama')
    <div class = "opening">
        <h1>Hello!</h1>
        <p>This is a Learning Page Hehe</p>
        <a href="https://github.com/nick-jason/">My Github</a>
        <br/><br/>
        <img class="image_meme1" src="https://img.freepik.com/free-vector/simple-vibing-cat-square-meme_742173-4493.jpg?semt=ais_hybrid&w=740&q=80" 
            alt="Meme Image" />
        <hr>
        
        <p>Page 2</p>

        <form action="">
            <input type="date" name="date">
            <br><br>
            <input type="email" name="" id="" placeholder="Enter your email">
            <button>Submit</button>
            <br><br>
            <button type="Submit">Submit</button>
        </form>

        <br>

        <table>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Email</th>
            </tr>
            <tr>
                <td>Budi</td>
                <td>20</td>
                <td>Budi1232gmail.com</td>
            </tr>
        </table>

        <p id="id-selector">Id Selector</p>
    </div>

    <div class="mt-5">
        <h5>Tuliskan email anda</h5>
        <form function="" method="POST">
            @csrf
            <input type="text" class="form-control mb-2" placeholder="Ketik Email">
            <button class="btn btn-dark">Submit</button>
        </form>
    </div>
@endsection