<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text" class="form-control"
                    value="{{ $supplier->nama_supplier }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" readonly>{{ $supplier->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" class="form-control"
                    value="{{ $supplier->telepon }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control"
                    value="{{ $supplier->email }}" readonly>
            </div>

            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>

</x-app>
