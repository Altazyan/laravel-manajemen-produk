<x-layout>
    <div class="container mt-5"> 
    <table class="table table-hover">
  <thead class="thead-dark">
    <tr>
      <th scope="col">id</th>
      <th scope="col">name</th>
      <th scope="col">price</th>
      <th scope="col">description</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($produk as $p)
    

    <tr>
      <th>{{ $p->id }}</th>
      <th>{{ $p->name }}</th>
      <th>{{ $p->price }}</th>
      <th>{{ $p->description }}</th>
    </tr>
    @endforeach
  </tbody>
</table>
</div>
</x-layout>