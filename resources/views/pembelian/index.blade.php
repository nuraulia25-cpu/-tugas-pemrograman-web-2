<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('pembelian.create') }}" class="btn btn-primary">
            Tambah Pembelian
        </a>
    </div>

    <table id="example" class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Supplier</th>
                <th scope="col">Nomor Faktur</th>
                <th scope="col">Tanggal Pembelian</th>
                <th scope="col">Nama Obat</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Harga Beli</th>
                <th scope="col">Total</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pembelians as $pembelian)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $pembelian->supplier->nama_supplier }}</td>
                    <td>{{ $pembelian->nomor_faktur }}</td>
                    <td>{{ $pembelian->tanggal_pembelian }}</td>
                    <td>{{ $pembelian->nama_obat }}</td>
                    <td>{{ $pembelian->jumlah }}</td>
                    <td>{{ $pembelian->harga_beli }}</td>
                    <td>{{ $pembelian->total }}</td>
                    <td>
                        <a href="{{ route('pembelian.edit', $pembelian->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <a href="{{ route('pembelian.show', $pembelian->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>
                            <form action="{{ route('pembelian.destroy', $pembelian->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data pembelian ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>
