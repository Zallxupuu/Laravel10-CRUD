@extends('layout/aplikasi')
@section('konten')

    <a href="/siswa/create" class="btn btn-secondary">Tambah data siswa</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nomor Induk</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->nomor_induk }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->alamat}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ url('/siswa/'.$item->nomor_induk) }}">Detail</a>
                    <a class="btn btn-warning btn-sm" href="{{ url('/siswa/'.$item->nomor_induk.'/edit') }}">Edit</a>

                <form action="{{ '/siswa/'.$item->nomor_induk }}" method='post' class="d-inline" onsubmit="return confirm('Yakin mau hapus data?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit" >Hapus</button>
                    </form></td>


                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $data->links() }}
@endsection
