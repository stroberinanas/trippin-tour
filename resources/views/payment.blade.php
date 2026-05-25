<x-layout title="Payment">
    <div class="container">
        <h4>Riwayat Booking Saya</h4>

        @if (request('pesan') == 'berhasilorder')
            <div class="alert alert-success">
                Order berhasil! Tunggu konfirmasi dari admin.
            </div>
        @endif

        @if ($bookings->isEmpty())
            <p>Belum ada booking.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tour</th>
                        <th>Nama Pemesan</th>
                        <th>Tanggal</th>
                        <th>Pax</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $b)
                        <tr>
                            <td>{{ $b->title }}</td>
                            <td>{{ $b->name }}</td>
                            <td>{{ $b->date }}</td>
                            <td>{{ $b->amount }}</td>
                            <td>RP {{ number_format($b->total, 2, ',', '.') }}</td>
                            <td>{{ $b->method }}</td>
                            <td>
                                @if ($b->status == 'yes')
                                    <span class="badge bg-success">Confirmed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</x-layout>
