<x-layout title="Payemnt">

    <div class="container">
        <h4>Semua Payment</h4>

        @if (request('pesan') == 'berhasilkonfirmasi')
            <div class="alert alert-success">Payment berhasil dikonfirmasi!</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Tour</th>
                    <th>Nama Pemesan</th>
                    <th>Tanggal</th>
                    <th>Pax</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $b->username }}</td>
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
                        <td>
                            @if ($b->status != 'yes')
                                <form action="{{ route('payment.confirm') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="payment_id" value="{{ $b->payment_id }}">
                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                                </form>
                            @else
                                <span>✓</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <br>
</x-layout>
