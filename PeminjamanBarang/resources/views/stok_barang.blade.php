@extends('layouts.user_type.auth')

@section('content')

<div class="container-fluid py-4">

  {{-- NOTIF --}}
  @if(session('success'))
  <div id="success-alert" class="alert alert-success">
    {{ session('success') }}
  </div>

  <script>
    setTimeout(() => {
      const el = document.getElementById('success-alert');
      if (el) el.remove();
    }, 3000);
  </script>
  @endif

  {{-- STOK BARANG --}}
  <div class="card mb-4">
    <div class="card-header pb-0 d-flex justify-content-between">
      <h6>Stok Barang</h6>
      <button class="btn bg-gradient-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBarangModal">
        + New Barang
      </button>
    </div>

    <div class="card-body px-0 pt-0 pb-2">
      <div class="table-responsive p-0">
        <table class="table align-items-center mb-0">
          <thead>
            <tr>
              <th>Barang</th>
              <th class="text-center">Type</th>
              <th class="text-center">Stok</th>
              <th class="text-center">Status</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>

          <tbody>
            @foreach($stok as $item)
            <tr>
              <td>
                <div class="d-flex px-2 py-1">
                  <img src="{{ $item->foto ? asset('storage/'.$item->foto) : asset('assets/img/default.png') }}"
                    class="avatar avatar-sm me-3">
                  <div>
                    <h6 class="mb-0 text-sm">{{ $item->nama_barang }}</h6>
                    <p class="text-xs text-secondary mb-0">{{ $item->type_barang }}</p>
                  </div>
                </div>
              </td>

              <td class="text-center">{{ $item->type_barang }}</td>

              <td class="text-center">{{ $item->stok }}</td>

              <td class="text-center">
                @if($item->stok > 0)
                <span class="badge bg-gradient-success">Tersedia</span>
                @else
                <span class="badge bg-gradient-danger">Habis</span>
                @endif
              </td>

              <td class="text-center">

                {{-- EDIT (logic nyusul / modal) --}}
                <button class="btn btn-sm bg-gradient-info me-1">
                  <i class="fas fa-edit text-white"></i>
                  <span class="text-white text-xs">Edit</span>
                </button>

                {{-- DELETE --}}
                <form action="{{ route('stok.destroy', $item->id) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Hapus barang ini?')">
                  @csrf
                  @method('DELETE')

                  <button class="btn btn-sm bg-gradient-danger">
                    <i class="fas fa-trash text-white"></i>
                    <span class="text-white text-xs">Delete</span>
                  </button>
                </form>

              </td>
            </tr>
            @endforeach
          </tbody>

        </table>
      </div>
    </div>
  </div>
</div>

{{-- MODAL TAMBAH BARANG --}}
<div class="modal fade" id="addBarangModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <form action="{{ route('stok.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title">Tambah Barang</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Barang</label>
              <input type="text" name="nama_barang" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Type Barang</label>
              <input type="text" name="type_barang" class="form-control" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah Stok</label>
              <input type="number" name="stok" class="form-control" min="0" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Foto Barang</label>
              <input type="file" name="foto" class="form-control">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn bg-gradient-primary">Simpan</button>
        </div>
      </form>

    </div>
  </div>
</div>

@endsection