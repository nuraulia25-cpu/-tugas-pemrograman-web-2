<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('pembelian.update', $pembelian->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id', $pembelian->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>

                    @error('supplier_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Faktur</label>
                    <input type="text" name="nomor_faktur" class="form-control"
                        value="{{ old('nomor_faktur', $pembelian->nomor_faktur) }}">

                    @error('nomor_faktur')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_pembelian" class="form-control"
                        value="{{ old('tanggal_pembelian', $pembelian->tanggal_pembelian) }}">

                    @error('tanggal_pembelian')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat" class="form-control"
                        value="{{ old('nama_obat', $pembelian->nama_obat) }}">

                    @error('nama_obat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1"
                        value="{{ old('jumlah', $pembelian->jumlah) }}">

                    @error('jumlah')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" min="0"
                        value="{{ old('harga_beli', $pembelian->harga_beli) }}">

                    @error('harga_beli')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <input type="number" name="total" class="form-control" min="0"
                        value="{{ old('total', $pembelian->total) }}">

                    @error('total')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Ubah</button>
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</x-app>
