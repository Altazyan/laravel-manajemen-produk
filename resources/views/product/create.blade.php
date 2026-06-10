<x-layout>
    <div class="container mt-5"> 
    <form action="{{ route('produk.store') }}" method="post">
  <div class="form-group">
    @csrf
    <label for="name">nama produk</label>
    <input type="text" class="form-control" id="name" name="name" placeholder="sepatu">
  </div>
  <div class="form-group">
    <label for="price">harga produk</label>
    <input type="number" class="form-control" id="price" name="price" placeholder="berapa harga produk mu">
  </div>
  <div class="form-group">
    <label for="description">Example textarea</label>
    <textarea class="form-control" id="description" name="description" placeholder="Deskripsikan produk mu" rows="3"></textarea>
  </div>
  <button type="submit">submit</button>
</form></div>
</x-layout>
