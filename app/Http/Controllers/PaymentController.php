<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function order(Request $request)
    {
        // Cari code tour berdasarkan title
        $tour = DB::table('tour')->where('code', $request->code)->first();

        $total = $tour->price * $request->amount;

        // Insert ke order, ambil id-nya
        $orderId = DB::table('order')->insertGetId([
            'id_user' => Session::get('id'),   // FK ke user.id
            'id_tour' => $tour->code,           // FK ke tour.code
            'name'    => $request->name,
            'date'    => $request->date,
            'amount'  => $request->amount,
            'total'   => $total,
        ]);

        // Insert ke payment
        DB::table('payment')->insert([
            'id_order' => $orderId,            // FK ke order.id
            'method'   => $request->method,
            'confirm'  => 'no',
        ]);

        return redirect('/payment?pesan=berhasilorder');
    }

    public function index()
    {
        $bookings = DB::table('order')
            ->join('payment', 'order.id', '=', 'payment.id_order')
            ->join('tour', 'order.id_tour', '=', 'tour.code')
            ->where('order.id_user', Session::get('id'))
            ->select(
                'order.id',
                'order.name',
                'order.date',
                'order.amount',
                'order.total',
                'tour.title',
                'tour.price',
                'payment.num as payment_id',
                'payment.method',
                'payment.confirm as status'
            )
            ->get();

        return view('payment', compact('bookings'));
    }

    public function adminIndex()
    {
        $bookings = DB::table('order')
            ->join('payment', 'order.id', '=', 'payment.id_order')
            ->join('tour', 'order.id_tour', '=', 'tour.code')
            ->join('user', 'order.id_user', '=', 'user.id')
            ->select(
                'order.id',
                'order.name',
                'order.date',
                'order.amount',
                'order.total',
                'tour.title',
                'user.username',
                'payment.num as payment_id',
                'payment.method',
                'payment.confirm as status'
            )
            ->get();

        return view('payment-admin', compact('bookings'));
    }

    public function confirm(Request $request)
    {
        DB::table('payment')
            ->where('num', $request->payment_id)
            ->update(['confirm' => 'yes']);

        return redirect('/payment/admin?pesan=berhasilkonfirmasi');
    }
}
