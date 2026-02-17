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

  {{-- Statistik Cards --}}
  <div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total User</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $totalUser ?? 0 }}
                  <span class="text-success text-sm font-weight-bolder">+{{ $userIncrease ?? 0 }}%</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                <i class="ni ni-single-02 text-lg opacity-10" aria-hidden="true"></i>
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
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Barang</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $totalBarang ?? 0 }}
                  <span class="text-success text-sm font-weight-bolder">{{ $barangTersedia ?? 0 }} tersedia</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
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
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Sedang Dipinjam</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $sedangDipinjam ?? 0 }}
                  <span class="text-warning text-sm font-weight-bolder">{{ $telat ?? 0 }} terlambat</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Selesai</p>
                <h5 class="font-weight-bolder mb-0">
                  {{ $selesai ?? 0 }}
                  <span class="text-success text-sm font-weight-bolder">dikembalikan</span>
                </h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Chart dan Info --}}
  <div class="row mt-4">
    <div class="col-lg-8 mb-lg-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-lg-8">
              <div class="d-flex flex-column h-100">
                <p class="mb-1 pt-2 text-bold">Statistik Peminjaman</p>
                <h5 class="font-weight-bolder">Grafik Peminjaman Bulanan</h5>
                <p class="mb-5">Data peminjaman barang dalam 6 bulan terakhir.</p>
              </div>
            </div>
            <div class="col-lg-4 ms-auto text-center mt-5 mt-lg-0">
              <div class="bg-gradient-primary border-radius-lg h-100 p-3">
                <div class="position-relative d-flex align-items-center justify-content-center h-100">
                  <div class="text-center text-white">
                    <h3 class="text-white mb-0">{{ $totalPeminjaman ?? 0 }}</h3>
                    <p class="text-white text-sm mb-0">Total Peminjaman</p>
                    <hr class="horizontal light mt-2 mb-2">
                    <div class="text-start">
                      <p class="text-white text-sm mb-1"><i class="ni ni-circle-08 me-2"></i>Dipinjam: {{ $sedangDipinjam ?? 0 }}</p>
                      <p class="text-white text-sm mb-1"><i class="ni ni-watch-time me-2"></i>Terlambat: {{ $telat ?? 0 }}</p>
                      <p class="text-white text-sm mb-0"><i class="ni ni-check-bold me-2"></i>Selesai: {{ $selesai ?? 0 }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row mt-4">
            <div class="col-12">
              <canvas id="chart-peminjaman" class="chart-canvas" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header pb-0">
          <h6>Stok Barang Menipis</h6>
          <p class="text-sm">
            <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
            <span class="font-weight-bold">{{ $stokMenipisCount ?? 0 }}</span> barang perlu restok
          </p>
        </div>
        <div class="card-body p-3">
          <div class="timeline timeline-one-side">
            @forelse($stokMenipis ?? [] as $barang)
            <div class="timeline-block mb-3">
              <span class="timeline-step">
                <i class="ni ni-box-2 text-warning text-gradient"></i>
              </span>
              <div class="timeline-content">
                <h6 class="text-dark text-sm font-weight-bold mb-0">{{ $barang->nama_barang }}</h6>
                <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">
                  Stok: {{ $barang->stok }} {{ $barang->satuan ?? 'unit' }}
                  (Min: {{ $barang->stok_minimum ?? 5 }})
                </p>
              </div>
            </div>
            @empty
            <div class="text-center py-3">
              <i class="ni ni-check-bold text-success mb-2" style="font-size: 2rem;"></i>
              <p class="text-sm text-secondary">Semua stok barang aman</p>
            </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Tabel Peminjaman Terbaru --}}
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-lg-6 col-7">
              <h6>Peminjaman Terbaru</h6>
              <p class="text-sm mb-0">
                <i class="fa fa-check text-info" aria-hidden="true"></i>
                <span class="font-weight-bold ms-1">{{ $peminjamanBulanIni ?? 0 }} peminjaman</span> bulan ini
              </p>
            </div>
            <div class="col-lg-6 col-5 my-auto text-end">
              <a href="{{ route('peminjaman.index') }}" class="btn btn-sm bg-gradient-primary mb-0">Lihat Semua</a>
            </div>
          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kode</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Peminjam</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Barang</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Pinjam</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Kembali</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($peminjamanTerbaru ?? [] as $p)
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
                    @if($p->tanggal_kembali)
                    <span class="text-xs">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</span>
                    @else
                    <span class="text-xs">{{ \Carbon\Carbon::parse($p->tanggal_harus_kembali)->format('d/m/Y') }}</span>
                    @endif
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
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center py-4">
                    <p class="text-secondary">Belum ada data peminjaman</p>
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

  {{-- Statistik Tambahan --}}
  <div class="row my-4">
    <div class="col-lg-6 col-md-6 mb-md-0 mb-4">
      <div class="card">
        <div class="card-header pb-0">
          <h6>Kategori Barang</h6>
        </div>
        <div class="card-body p-3">
          <div class="row">
            @foreach($kategoriBarang ?? [] as $kategori => $jumlah)
            <div class="col-6 mb-3">
              <div class="d-flex align-items-center">
                <div class="icon icon-shape icon-sm bg-gradient-info shadow text-center border-radius-md me-2">
                  <i class="ni ni-box-2 text-white text-sm opacity-10"></i>
                </div>
                <div>
                  <p class="text-sm mb-0 text-capitalize">{{ $kategori }}</p>
                  <h6 class="mb-0">{{ $jumlah }} barang</h6>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="card-header pb-0">
          <h6>Aktivitas Terbaru</h6>
        </div>
        <div class="card-body p-3">
          <div class="timeline timeline-one-side">
            @forelse($aktivitasTerbaru ?? [] as $aktivitas)
            <div class="timeline-block mb-3">
              <span class="timeline-step">
                <i class="ni ni-bell-55 text-{{ $aktivitas['color'] }} text-gradient"></i>
              </span>
              <div class="timeline-content">
                <h6 class="text-dark text-sm font-weight-bold mb-0">{{ $aktivitas['pesan'] }}</h6>
                <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{ $aktivitas['waktu'] }}</p>
              </div>
            </div>
            @empty
            <div class="text-center py-3">
              <p class="text-secondary">Belum ada aktivitas</p>
            </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard loaded');
  });
</script>
@endpush