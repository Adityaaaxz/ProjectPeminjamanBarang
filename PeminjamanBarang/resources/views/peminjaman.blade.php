@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">

  {{-- Alert Messages --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <span class="alert-text"><strong>Sukses!</strong> {{ session('success') }}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <span class="alert-text"><strong>Error!</strong> {{ session('error') }}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Peminjaman Barang</h5>
      <button class="btn bg-gradient-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPinjam">
        + Pinjam Barang
      </button>
    </div>
  </div>

  {{-- STATISTIK CARD --}}
  <div class="row mb-4">
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Sedang Dipinjam</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalPinjam ?? 0 }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                <i class="ni ni-box-2 text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Terlambat</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalTelat ?? 0 }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-watch-time text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Selesai</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalSelesai ?? 0 }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- TABLE PEMINJAMAN --}}
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <div class="d-flex justify-content-between align-items-center">
            <h6>Data Peminjaman</h6>
            <span class="text-muted text-sm">Total: {{ count($peminjaman ?? []) }} data</span>
          </div>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kode</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Peminjam</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Barang</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Pinjam</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Harus Kembali</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($peminjaman ?? [] as $p)
                <tr>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">{{ $p->kode_peminjaman ?? 'PJM' . str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</p>
                  </td>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">{{ $p->user->name ?? 'N/A' }}</p>
                    <p class="text-xs text-secondary mb-0">{{ $p->user->role ?? 'N/A' }}</p>
                  </td>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">{{ $p->barang->nama_barang ?? 'N/A' }}</p>
                    <p class="text-xs text-secondary mb-0">{{ $p->barang->type_barang ?? 'N/A' }}</p>
                  </td>
                  <td class="text-center">
                    <span class="text-xs font-weight-bold">{{ $p->jumlah }}</span>
                  </td>
                  <td class="text-center">
                    <span class="text-xs">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</span>
                  </td>
                  <td class="text-center">
                    <span class="text-xs {{ $p->status == 'telat' ? 'text-danger' : 'text-warning' }}">
                      {{ \Carbon\Carbon::parse($p->tanggal_harus_kembali)->format('d/m/Y') }}
                    </span>
                  </td>
                  <td class="text-center">
                    @if($p->status == 'dipinjam')
                      <span class="badge badge-sm bg-gradient-warning">Dipinjam</span>
                    @elseif($p->status == 'telat')
                      <span class="badge badge-sm bg-gradient-danger">Terlambat</span>
                    @else
                      <span class="badge badge-sm bg-gradient-success">Dikembalikan</span>
                    @endif
                  </td>
                  <td class="text-center">
                    {{-- HAPUS TOMBOL KEMBALIKAN, HANYA DELETE --}}
                    <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                        <i class="fas fa-trash"></i> Hapus
                      </button>
                    </form>
                  </td>
                </tr>
                @empty
                {{-- Tampilkan pesan jika tidak ada data --}}
                <tr>
                  <td colspan="8" class="text-center py-4">
                    <div class="d-flex flex-column align-items-center">
                      <i class="fas fa-inbox fa-3x text-secondary mb-2"></i>
                      <h6 class="text-secondary">Belum ada data peminjaman</h6>
                      <p class="text-sm text-secondary">Klik tombol "Pinjam Barang" untuk menambah peminjaman</p>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- MODAL PINJAM BARANG --}}
<div class="modal fade" id="modalPinjam" tabindex="-1" aria-labelledby="modalPinjamLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPinjamLabel">Form Peminjaman Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="user_id" class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
              <select class="form-control @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                <option value="">-- Pilih User --</option>
                @forelse($users ?? [] as $user)
                  <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->role }})
                  </option>
                @empty
                  <option value="" disabled>Tidak ada user tersedia</option>
                @endforelse
              </select>
              @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              
              @if(count($users ?? []) == 0)
                <small class="text-danger d-block mt-1">
                  <i class="fas fa-exclamation-circle"></i> 
                  Belum ada user. Silakan tambah user di menu 
                  <a href="{{ route('user-management') }}" class="text-primary">User Management</a>
                </small>
              @endif
            </div>

            <div class="col-md-6 mb-3">
              <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
              <select class="form-control @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                <option value="">-- Pilih Barang --</option>
                @forelse($barangs ?? [] as $barang)
                  <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan ?? 'unit' }})
                  </option>
                @empty
                  <option value="" disabled>Tidak ada barang tersedia</option>
                @endforelse
              </select>
              @error('barang_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="text-muted" id="stokInfo"></small>
            </div>

            <div class="col-md-4 mb-3">
              <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
              <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" 
                     value="{{ old('jumlah') }}" min="1" required placeholder="Masukkan jumlah">
              @error('jumlah')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-4 mb-3">
              <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" id="tanggal_pinjam" name="tanggal_pinjam" 
                     value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
              @error('tanggal_pinjam')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-4 mb-3">
              <label for="tanggal_harus_kembali" class="form-label">Tanggal Harus Kembali <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('tanggal_harus_kembali') is-invalid @enderror" id="tanggal_harus_kembali" name="tanggal_harus_kembali" 
                     value="{{ old('tanggal_harus_kembali', date('Y-m-d', strtotime('+3 days'))) }}" required>
              <small class="text-muted">Batas waktu pengembalian</small>
              @error('tanggal_harus_kembali')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 mb-3">
              <label for="keterangan" class="form-label">Keterangan</label>
              <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="2" placeholder="Masukkan keterangan (opsional)">{{ old('keterangan') }}</textarea>
              @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn bg-gradient-primary">Simpan Peminjaman</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var select = document.getElementById('barang_id');
    var info = document.getElementById('stokInfo');
    
    if (select) {
        select.addEventListener('change', function() {
            var selected = this.options[this.selectedIndex];
            var stok = selected ? selected.getAttribute('data-stok') : '0';
            
            if (info) {
                if (stok && parseInt(stok) > 0) {
                    info.textContent = 'Stok tersedia: ' + stok + ' unit';
                    info.style.color = '#28a745';
                } else {
                    info.textContent = 'Stok tidak tersedia';
                    info.style.color = '#dc3545';
                }
            }
        });
        
        @if(old('barang_id'))
        setTimeout(function() {
            var event = new Event('change');
            select.dispatchEvent(event);
        }, 100);
        @endif
    }
});
</script>
@endpush