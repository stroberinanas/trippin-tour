<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    public function home()
    {
        $tours = DB::table('tour')->limit(4)->get();
        return view('home', compact('tours'));
    }

    public function index(Request $request)
    {
        $provinces = DB::table('tour')->distinct()->orderBy('prov')->pluck('prov');

        if ($request->has('prov')) {
            $tours = DB::table('tour')->where('prov', $request->prov)->get();
        } else {
            $tours = DB::table('tour')->get();
        }

        return view('tour', compact('tours', 'provinces'));
    }

    public function detail(Request $request)
    {
        $tour = DB::table('tour')->where('title', $request->title)->first();
        return view('detail', compact('tour'));
    }

    public function book(Request $request)
    {
        $tour = DB::table('tour')->where('title', $request->title)->first();
        return view('book', compact('tour'));
    }

    public function addForm()
    {
        return view('tour-add');
    }

    public function add(Request $request)
    {
        DB::table('tour')->insert([
            'title'  => $request->title,
            'prov'   => $request->prov,
            'price'  => $request->price,
            'day'    => $request->day,
            'image'  => $request->image,
            'detail' => $request->detail,
        ]);

        return redirect('/tour?pesan=berhasil_tambah');
    }

    public function editForm(Request $request)
    {
        $tour = DB::table('tour')->where('code', $request->code)->first();
        return view('tour-edit', compact('tour'));
    }

    public function edit(Request $request)
    {
        DB::table('tour')->where('code', $request->code)->update([
            'title'  => $request->title,
            'prov'   => $request->prov,
            'price'  => $request->price,
            'day'    => $request->day,
            'image'  => $request->image,
            'detail' => $request->detail,
        ]);

        return redirect('/tour?pesan=berhasil_edit');
    }

    public function delete(Request $request)
    {
        DB::table('tour')->where('code', $request->code)->delete();
        return redirect('/tour?pesan=berhasil_hapus');
    }
}
