@extends('layout/aplikasi')
@section('konten')
    <div>
        <h1>{{ $judul }}</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptate labore in quasi veritatis vero fuga minima iusto debitis, id officia delectus atque numquam quae natus non placeat eius? Molestias sit inventore ipsa fugit distinctio cumque dolorum odio impedit eveniet aspernatur!</p>
        <p>
            <ul>
                <li>Email: {{ $kontak['email'] }}</li>
                <li>titok: {{ $kontak['tiktok'] }}</li>
            </ul>
        </p>
    </div>
@endsection
