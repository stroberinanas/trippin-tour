<x-layout title="Add Tour Package">
    <center>
        <form action="{{ route('tour.add') }}" method="POST">
            @csrf
            <div class="containeredit">
                <div class="edit">
                    <div class="title">ADD PACKAGE</div>
                    <div class="form">
                        <p class="card-text">Package Title</p>
                        <input type="text" class="form-control" placeholder="ex. LEMBANG" name="title">
                        <br>
                        <p class="card-text">Package Province</p>
                        <input type="text" class="form-control" placeholder="ex. WEST JAVA" name="prov">
                        <br>
                        <p class="card-text">Package Price</p>
                        <input type="text" class="form-control" placeholder="ex. 1000000" name="price">
                        <br>
                        <p class="card-text">Package Days</p>
                        <input type="text" class="form-control" placeholder="ex. 2" name="day">
                        <br>
                        <p class="card-text">Package Image<br>with img/....</p>
                        <input type="text" class="form-control" placeholder="ex. img/lembang.jpg" name="image">
                        <br>
                        <p class="card-text">Package Details</p>
                        <textarea class="form-control" rows="3" placeholder="ex. - Tangkuban Perahu" name="detail"></textarea>
                        <br>

                        <button type="submit" class="btn btn-warning">Add Package</button>
                        <a href="/tour" class="btn btn-secondary">Cancel</a>

                        <br>
                    </div>
                </div>
            </div>
        </form>
    </center>
</x-layout>
