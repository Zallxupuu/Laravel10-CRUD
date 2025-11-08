<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function index(){
        return view('halaman/index');
    }
    public function tentang(){
        return view('halaman/tentang');
    }
    public function kontak(){
        $data =[
            'judul'=> 'Halaman Kontak',
            'kontak'=> [
                'email'=>'rizal@gmail.com',
                'tiktok'=>'zallcihuy'
            ]
            ];
        return view('halaman/kontak')->with($data);
    }
}
