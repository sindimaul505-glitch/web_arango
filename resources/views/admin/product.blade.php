
<x-app-layout>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">🍢 Data Produk</h3>

        <a href="{{ route('product.create') }}" class="btn btn-warning">
            + Tambah Produk
        </a>
    </div>

    {{-- Alert sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card card-custom">
        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle mb-0">

                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stock</th>
                        <th>Deskripsi</th>
                        <th>Image</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>{{ $product->name }}</td>

                        <td>
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="text-center">
                            {{ $product->stock }}
                        </td>

                        <td>{{ $product->description }}</td>

                        <td class="text-center">
                            @if ($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     width="80"
                                     class="rounded shadow">
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $product->category->category_name ?? '-' }}
                        </td>

                        <td class="text-center">

                            {{-- EDIT --}}
                            <a href="{{ route('product.edit', $product->id) }}"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            {{-- DELETE --}}
                            <form action="{{ route('product.destroy', $product->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus produk ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary">
                            Data produk belum ada
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

</x-app-layout>
