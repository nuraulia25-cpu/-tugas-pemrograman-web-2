<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->supplier->nama_supplier }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Faktur</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->nomor_faktur }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pembelian</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->tanggal_pembelian }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Obat</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->nama_obat }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->jumlah }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Beli</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->harga_beli }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Total</label>
                <input type="text" class="form-control"
                    value="{{ $pembelian->total }}" readonly>
            </div>

            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>

</x-app>