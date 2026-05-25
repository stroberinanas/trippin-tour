<x-layout title="Edit Tour Package">
    <div class="container mt-4">
        <h4>Edit Tour Package</h4>
        <form action="{{ route('tour.edit') }}" method="POST">
            @csrf
            {{-- kirim code sebagai identifier --}}
            <input type="hidden" name="code" value="{{ $tour->code }}">

            <div class="mb-3">
                <label><strong>Title</strong></label>
                <input type="text" class="form-control" name="title" value="{{ $tour->title }}" required>
            </div>
            <div class="mb-3">
                <label><strong>Province</strong></label>
                <input type="text" class="form-control" name="prov" value="{{ $tour->prov }}" required>
            </div>
            <div class="mb-3">
                <label><strong>Price</strong></label>
                <input type="number" class="form-control" name="price" value="{{ $tour->price }}" required>
            </div>
            <div class="mb-3">
                <label><strong>Duration (days)</strong></label>
                <input type="number" class="form-control" name="day" value="{{ $tour->day }}" required>
            </div>
            <div class="mb-3">
                <label><strong>Image URL</strong></label>
                <input type="text" class="form-control" name="image" value="{{ $tour->image }}" required>
            </div>
            <div class="mb-3">
                <label><strong>Detail</strong></label>
                <textarea class="form-control" name="detail" rows="5" required>{{ $tour->detail }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/tour" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layout>
