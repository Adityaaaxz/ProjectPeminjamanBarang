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

  {{-- STATISTIK CARD --}}
  <div class="row mb-4">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Pengembalian</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalPengembalian ?? 0 }}</h5>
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

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Tepat Waktu</p>
                <h5 class="font-weight-bolder mb-0">{{ $tepatWaktu ?? 0 }}</h5>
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

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Terlambat</p>
                <h5 class="font-weight-bolder mb-0">{{ $terlambat ?? 0 }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">
                <i class="ni ni-watch-time text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Denda</p>
                <h5 class="font-weight-bolder mb-0">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Riwayat Pengembalian Barang</h5>
      <span class="text-muted text-sm">Total: {{ count($pengembalians ?? []) }} data</span>
    </div>
  </div>

  {{-- TABLE PENGEMBALIAN --}}
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Data Pengembalian</h6>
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
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Kembali</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Denda</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($pengembalians ?? [] as $p)
                <tr>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">{{ $p->kode_pengembalian }}</p>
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
                    <span class="text-xs">{{ $p->peminjaman ? \Carbon\Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d/m/Y') : 'N/A' }}</span>
                  </td>
                  <td class="text-center">
                    <span class="text-xs">{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d/m/Y') }}</span>
                  </td>
                  <td class="text-center">
                    @if($p->denda > 0)
                    <span class="text-xs font-weight-bold text-danger">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                    @else
                    <span class="text-xs text-success">-</span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if($p->status == 'tepat_waktu')
                    <span class="badge badge-sm bg-gradient-success">Tepat Waktu</span>
                    @else
                    <span class="badge badge-sm bg-gradient-danger">Terlambat</span>
                    @endif
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id }}">
                      <i class="fas fa-eye"></i>
                    </button>
                    <form action="{{ route('pengembalian.destroy', $p->id) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data pengembalian ini?')">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
                @empty
                {{-- Tampilkan pesan jika tidak ada data --}}
                <tr>
                  <td colspan="9" class="text-center py-4">
                    <div class="d-flex flex-column align-items-center">
                      <i class="fas fa-inbox fa-3x text-secondary mb-2"></i>
                      <h6 class="text-secondary">Belum ada data pengembalian</h6>
                      <p class="text-sm text-secondary">Silakan proses pengembalian dari tabel peminjaman aktif di bawah</p>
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

  {{-- PEMINJAMAN AKTIF --}}
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Peminjaman Aktif</h6>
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
                @forelse($peminjamanAktif ?? [] as $p)
                <tr>
                  <td>
                    <p class="text-xs font-weight-bold mb-0">{{ $p->kode_peminjaman }}</p>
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
                    <span class="text-xs {{ $p->status == 'telat' ? 'text-danger fw-bold' : 'text-warning' }}">
                      {{ \Carbon\Carbon::parse($p->tanggal_harus_kembali)->format('d/m/Y') }}
                      @if($p->status == 'telat')
                      <i class="fas fa-exclamation-circle text-danger ms-1"></i>
                      @endif
                    </span>
                  </td>
                  <td class="text-center">
                    @if($p->status == 'dipinjam')
                    <span class="badge badge-sm bg-gradient-warning">Dipinjam</span>
                    @elseif($p->status == 'telat')
                    <span class="badge badge-sm bg-gradient-danger">Terlambat</span>
                    @endif
                  </td>
                  <td class="text-center">
                    <button class="btn btn-success btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#modalKembali"
                      data-id="{{ $p->id }}">
                      <i class="fas fa-undo-alt"></i> Proses Kembali
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="8" class="text-center py-4">
                    <div class="d-flex flex-column align-items-center">
                      <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                      <h6 class="text-secondary">Tidak ada peminjaman aktif</h6>
                      <p class="text-sm text-secondary">Semua barang sudah dikembalikan</p>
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

{{{-- MODAL PENGEMBALIAN --}}
<div class="modal fade" id="modalKembali" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Form Pengembalian Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf
        <input type="hidden" name="peminjaman_id" id="peminjaman_id">

        <div class="modal-body">
          <div class="row">
            {{-- Kode Peminjaman --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Kode Peminjaman</label>
              <input type="text" class="form-control bg-light" id="kode_peminjaman" readonly placeholder="Otomatis terisi">
            </div>

            {{-- Nama Peminjam --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input type="text" class="form-control bg-light" id="nama_peminjam" readonly placeholder="Otomatis terisi">
            </div>

            {{-- Barang --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Barang</label>
              <input type="text" class="form-control bg-light" id="nama_barang" readonly placeholder="Otomatis terisi">
            </div>

            {{-- Jumlah --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input type="text" class="form-control bg-light" id="jumlah_barang" readonly placeholder="Otomatis terisi">
            </div>

            {{-- Tanggal Pinjam --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Pinjam</label>
              <input type="date" class="form-control bg-light" id="tanggal_pinjam" readonly>
            </div>

            {{-- Tanggal Harus Kembali --}}
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Harus Kembali</label>
              <input type="date" class="form-control bg-light" id="tanggal_harus_kembali" readonly>
            </div>

            {{-- Tanggal Kembali (input manual) --}}
            <div class="col-md-6 mb-3">
              <label for="tanggal_pengembalian" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                id="tanggal_pengembalian" name="tanggal_pengembalian"
                value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}" required>
              @error('tanggal_pengembalian')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Catatan --}}
            <div class="col-md-6 mb-3">
              <label for="keterangan" class="form-label">Catatan</label>
              <textarea class="form-control @error('keterangan') is-invalid @enderror"
                id="keterangan" name="keterangan" rows="2" placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
              @error('keterangan')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Info Denda --}}
            <div class="col-12 mb-3">
              <div class="alert alert-info" id="infoDenda" style="display: none;">
                <strong>Info Denda:</strong> <span id="dendaText"></span>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn bg-gradient-success">Konfirmasi Pengembalian</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- MODAL DETAIL PENGEMBALIAN --}}
@foreach($pengembalians ?? [] as $p)
<div class="modal fade" id="modalDetail{{ $p->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Pengembalian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr>
            <th width="40%">Kode Pengembalian</th>
            <td>{{ $p->kode_pengembalian }}</td>
          </tr>
          <tr>
            <th>Kode Peminjaman</th>
            <td>{{ $p->peminjaman->kode_peminjaman ?? 'N/A' }}</td>
          </tr>
          <tr>
            <th>Peminjam</th>
            <td>{{ $p->user->name ?? 'N/A' }} ({{ $p->user->role ?? 'N/A' }})</td>
          </tr>
          <tr>
            <th>Barang</th>
            <td>{{ $p->barang->nama_barang ?? 'N/A' }} - {{ $p->barang->type_barang ?? 'N/A' }}</td>
          </tr>
          <tr>
            <th>Jumlah</th>
            <td>{{ $p->jumlah }} unit</td>
          </tr>
          <tr>
            <th>Tanggal Pinjam</th>
            <td>{{ $p->peminjaman ? \Carbon\Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d/m/Y') : 'N/A' }}</td>
          </tr>
          <tr>
            <th>Tanggal Harus Kembali</th>
            <td>{{ $p->peminjaman ? \Carbon\Carbon::parse($p->peminjaman->tanggal_harus_kembali)->format('d/m/Y') : 'N/A' }}</td>
          </tr>
          <tr>
            <th>Tanggal Kembali</th>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d/m/Y') }}</td>
          </tr>
          <tr>
            <th>Denda</th>
            <td class="{{ $p->denda > 0 ? 'text-danger fw-bold' : '' }}">
              Rp {{ number_format($p->denda, 0, ',', '.') }}
            </td>
          </tr>
          <tr>
            <th>Status</th>
            <td>
              @if($p->status == 'tepat_waktu')
              <span class="badge bg-success">Tepat Waktu</span>
              @else
              <span class="badge bg-danger">Terlambat</span>
              @endif
            </td>
          </tr>
          @if($p->keterangan)
          <tr>
            <th>Catatan</th>
            <td>{{ $p->keterangan }}</td>
          </tr>
          @endif
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endforeach

@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal pengembalian - ambil data via AJAX
    var modalKembali = document.getElementById('modalKembali');
    
    if (modalKembali) {
        modalKembali.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var peminjamanId = button.getAttribute('data-id');
            
            // Reset form
            document.getElementById('peminjaman_id').value = '';
            document.getElementById('kode_peminjaman').value = '';
            document.getElementById('nama_peminjam').value = '';
            document.getElementById('nama_barang').value = '';
            document.getElementById('jumlah_barang').value = '';
            document.getElementById('tanggal_pinjam').value = '';
            document.getElementById('tanggal_harus_kembali').value = '';
            document.getElementById('infoDenda').style.display = 'none';
            
            // Tampilkan loading
            document.getElementById('kode_peminjaman').placeholder = 'Loading...';
            
            // Ambil detail peminjaman via AJAX
            fetch('{{ url("pengembalian/detail") }}/' + peminjamanId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        var p = data.data;
                        document.getElementById('peminjaman_id').value = p.id;
                        document.getElementById('kode_peminjaman').value = p.kode_peminjaman;
                        document.getElementById('nama_peminjam').value = p.user_name + ' (' + p.user_role + ')';
                        document.getElementById('nama_barang').value = p.barang_name + ' - ' + (p.barang_type || '');
                        document.getElementById('jumlah_barang').value = p.jumlah + ' unit';
                        document.getElementById('tanggal_pinjam').value = p.tanggal_pinjam;
                        document.getElementById('tanggal_harus_kembali').value = p.tanggal_harus_kembali;
                        
                        // Tampilkan info denda
                        var infoDenda = document.getElementById('infoDenda');
                        var dendaText = document.getElementById('dendaText');
                        
                        if (p.denda > 0) {
                            dendaText.innerHTML = 'Terlambat! Denda: Rp ' + 
                                new Intl.NumberFormat('id-ID').format(p.denda) + 
                                ' (Rp 5.000/hari)';
                            infoDenda.className = 'alert alert-danger';
                            infoDenda.style.display = 'block';
                        } else {
                            dendaText.innerHTML = 'Pengembalian tepat waktu, tidak ada denda';
                            infoDenda.className = 'alert alert-success';
                            infoDenda.style.display = 'block';
                        }
                    } else {
                        alert('Gagal mengambil data: ' + data.message);
                        var modal = bootstrap.Modal.getInstance(modalKembali);
                        modal.hide();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengambil data. Cek koneksi Anda.');
                    var modal = bootstrap.Modal.getInstance(modalKembali);
                    modal.hide();
                });
        });
    }
});
</script>
@endpush