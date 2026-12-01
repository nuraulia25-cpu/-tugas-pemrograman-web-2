<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (session("success"))
        <div class="alert alert-success" role="alert">
            {{ session("success") }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
            Tambah Data Supplier
        </a>
    </div>    

    <table id="example" class="table table-bordered border-dark table-hover">
        <thead>
            
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama Supplier</th>
                <th scope="col">Alamat</th>
                <th scope="col">Telepon</th>
                <th scope="col">Email</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($suppliers as $supplier)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $supplier->nama_supplier }}</td>
                    <td>{{ $supplier->alamat }}</td>
                    <td>{{ $supplier->telepon }}</td>
                    <td>{{ $supplier->email }}</td>
                    <td>
                        <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <a href="{{ route('supplier.show', $supplier->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>
                    <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data supplier ini?')">
                            Hapus
                        </button>
                    </form>
                    </td>
                </tr>
                @endforeach
        </tbody>
    </table>

</x-app>
