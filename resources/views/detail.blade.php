<x-layout title="Tour Details">
    @if ($tour)
        <div class="containerdetail">
            <div class="detail">
                <div class="overview">
                    <img src="{{ $tour->image }}">
                    <p class="title">{{ $tour->title }}</p>
                    <p class="price">
                        IDR {{ number_format($tour->price, 2, ',', '.') }}<span>/pax</span>
                    </p>
                    <div class="subtitle">
                        <p class="province">PROVINCE: {{ $tour->prov }}</p>
                        |
                        <p class="day">{{ $tour->day }} DAY(S)</p>
                    </div>
                </div>
                <div class="itinery">
                    <h4>Tour Details</h4>
                    <p>{{ $tour->detail }}</p>
                </div>
                <div class="facilities">
                    Facilities : <br>
                    Transportation during the tour <br>
                    Tour leader <br>
                    4 stars hotel with 1 room for 2 people <br>
                    Eat 3 times a day <br>
                    Mineral water 500ml / day <br>
                </div>
                <div class="buttondetail">
                    @if (session('role') == 'admin')
                        {{-- admin tidak bisa booking --}}
                    @elseif(session('username'))
                        <a href="/book?title={{ urlencode($tour->title) }}">
                            <button class="btn btn-primary">Book Now</button>
                        </a>
                    @else
                        <a href="/login">
                            <button class="btn btn-outline-primary">Login to Book</button>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</x-layout>
