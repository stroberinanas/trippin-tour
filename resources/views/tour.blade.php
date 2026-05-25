<x-layout title="Tour Package">
    <div class="container">
        <div class="row">
            <div class="col-sm-9">
                <center>
                    @if (request('pesan') == 'berhasiladd')
                        <h5 style="color:green">ADD PACKAGE SUCCESSFUL!</h5>
                    @elseif(request('pesan') == 'berhasiledit')
                        <h5 style="color:blue">EDIT PACKAGE SUCCESSFUL!</h5>
                    @elseif(request('pesan') == 'berhasildelete')
                        <h5 style="color:red">DELETE PACKAGE SUCCESSFUL!</h5>
                    @elseif(request('pesan') == 'berhasilorder')
                        <h5 style="color:blue">ORDER SUCCESSFUL! Cek status di Payment.</h5>
                    @endif
                    <div class="tour-title">
                        <h2>Our Product</h2>
                    </div>
                    <div class="dropdown-center d-grid gap-2 col-6 mx-auto">
                        <button class="btn btn-outline-dark dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">Choose Province</button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/tour">
                                    <center>ALL PROVINCE</center>
                                </a></li>
                            @foreach ($provinces as $prov)
                                <li>
                                    <a class="dropdown-item" href="/tour?prov={{ $prov }}">
                                        <center>{{ $prov }}</center>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </center>
            </div>
            @if (session('role') == 'admin')
                <div class="col-sm-3">
                    <center>
                        <div class="addbutton">
                            <a href="/tour/add" class="btn btn-outline-warning mr-3">Add Data</a>
                        </div>
                    </center>
                </div>
            @endif
        </div>
    </div>
    <br>

    <div style="margin:3%;">
        <div class="container">
            <div class="row">
                @foreach ($tours as $data)
                    <div class="col-md-3">
                        <div class="card" style="width: 16rem;">
                            <img src="{{ $data->image }}" class="card-img-top" alt="..."
                                style="aspect-ratio:1/1; object-fit: cover;">
                            <div class="card-body">
                                <center>
                                    <h5 class="card-title">{{ $data->title }}</h5>
                                    <p class="card-text" style="color:#0766AD">
                                        {{ $data->prov }}
                                    </p>
                                    <a href="{{ route('detail', ['title' => $data->title]) }}"
                                        class="btn btn-outline-dark" style="color:#87C4FF">
                                        VIEW DETAIL >
                                    </a>
                                    @if (session('role') == 'admin')
                                        <br><br>
                                        <a href="/tour/edit?code={{ $data->code }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('tour.delete') }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="code" value="{{ $data->code }}">
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus?')">Delete</button>
                                        </form>
                                    @endif
                                </center>
                            </div>
                        </div>
                        <br>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
