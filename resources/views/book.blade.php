 <x-layout title="Book">
     <form action="{{ route('payment.order') }}" method="POST">
         @csrf
         <div class="containerbook">
             <div class="book">
                 <div class="title">BOOKING DETAILS</div>
                 <div class="form">
                     <p><strong>Full Name</strong></p>
                     <input type="text" class="border border-dark form-control" name="name">

                     <p><strong>Email Address</strong></p>
                     <input type="email" class="border border-dark form-control" placeholder="name@example.com"
                         name="email">

                     <p><strong>Phone Number</strong></p>
                     <input type="text" class="border border-dark form-control" name="phone">

                     @if ($tour)
                         <div class="bookpackage">
                             <p><strong>Tour Package</strong></p>
                             Name:
                             <input type="text" value="{{ $tour->title }}" class="border border-dark form-control"
                                 disabled>
                             <input type="hidden" name="code" value="{{ $tour->code }}">

                             Price:
                             <input type="text" value="RP {{ number_format($tour->price, 2, ',', '.') }}"
                                 class="border border-dark form-control" disabled>
                             <input type="hidden" name="price" value="{{ $tour->price }}">
                         </div>
                         <br>
                     @endif

                     <p><strong>Payment Method</strong></p>
                     <select class="border border-dark form-control" name="method" required>
                         <option value="">-- Pilih Metode --</option>
                         <option value="Transfer Bank">Transfer Bank</option>
                         <option value="Cash">Cash</option>
                         <option value="QRIS">QRIS</option>
                     </select>

                     <p><strong>Date</strong></p>
                     <input type="date" class="border border-dark form-control" name="date" required>

                     <p><strong>Amount (Pax)</strong></p>
                     <input type="number" class="border border-dark form-control" name="amount" min="1"
                         required>
                     <br>

                     <button class="submit" type="submit">Order</button>
                     <button class="reset" type="reset">Reset</button>
                 </div>
             </div>
         </div>
     </form>
 </x-layout>
