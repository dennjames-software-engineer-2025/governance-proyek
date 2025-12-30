@extends('smart-governance.admin.layouts.admin')

{{-- Kode pedas.blade.php --}}
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h1 class="card-title">Antrian Pengaduan Desa (PEDAS)</h1>

                        <!-- Statistik Singkat -->
                        <div class="row mt-3">

                            {{-- Total Pengaduan --}}
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card stat-card h-100">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div>
                                            <h3 class="mb-0">{{ $antrianPedas->count() }}</h3>
                                            <div>Total Pengaduan</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- End Total Pengaduan --}}

                            {{-- Dalam Proses --}}
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card stat-card h-100">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div>
                                            <h3>{{ $antrianPedas->where('status', 'Proses')->count() }}</h3>
                                            <div>Dalam Proses</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- End Dalam Proses --}}

                            {{-- Card Selesai  --}}
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card stat-card h-100">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div>
                                            <h3>{{ $antrianPedas->where('status', 'Selesai')->count() }}</h3>
                                            <div>Selesai</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- End Card Selesai  --}}

                            {{-- Card Menunggu --}}
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card stat-card h-100">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div>
                                            <h3>{{ $antrianPedas->where('status', 'Menunggu')->count() }}</h3>
                                            <div>Menunggu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- End Card Menunggu --}}

                        </div>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <!-- Filter Form -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Filter Data</h5>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('admin.pedas.index') }}">
                                    <div class="row">
                                        {{-- <div class="col-md-2">
                                            <label>User</label>
                                            <select name="user_id" class="form-control">
                                                <option value="">Semua User</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div> --}}
                                        <div class="col-md-2">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                <option value="Menunggu"
                                                    {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu
                                                </option>
                                                <option value="Proses"
                                                    {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                <option value="Selesai"
                                                    {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label>Dari Tanggal</label>
                                            <input type="date" name="date_from" class="form-control"
                                                value="{{ request('date_from') }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label>Sampai Tanggal</label>
                                            <input type="date" name="date_to" class="form-control"
                                                value="{{ request('date_to') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Cari Nama</label>
                                            <input type="text" name="search" class="form-control"
                                                placeholder="Nama pemohon..." value="{{ request('search') }}">
                                        </div>
                                        <div class="col-md-1">
                                            <label>&nbsp;</label>
                                            <div class="d-flex gap-1">
                                                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                                <a href="{{ route('admin.pedas.index') }}"
                                                    class="btn btn-secondary btn-sm">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="pedas-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>User</th>
                                        <th>Tanggal</th>
                                        <th>Nama Pemohon</th>
                                        <th>Judul Pengaduan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($antrianPedas as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $item->dataPemohon->user->name ?? 'N/A' }}</strong>
                                                @if ($item->dataPemohon->user)
                                                    <br><small
                                                        class="text-muted">{{ $item->dataPemohon->user->email }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                                            <td>{{ $item->nama_pemohon }}</td>
                                            <td>{{ $item->pengaduanDesa->judul_pengaduan ?? '-' }}</td>
                                            <td>
                                                @if ($item->status == 'Proses')
                                                    <span class="badge bg-warning">Proses</span>
                                                @elseif($item->status == 'Selesai')
                                                    <span class="badge bg-success">Selesai</span>
                                                @elseif($item->status == 'Menunggu')
                                                    <span class="badge bg-info">Menunggu</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.pedas.preview', $item->id) }}"
                                                        class="btn btn-primary btn-sm" title="Preview Pengaduan">
                                                        <i class="fas fa-file-alt"></i> Preview
                                                    </a>

                                                    <a href="{{ route('admin.pedas.show', $item->id) }}"
                                                        class="btn btn-info btn-sm" title="Detail">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>

                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="confirmDelete({{ $item->id }})" title="Hapus">
                                                        <i class="fas fa-trash">Hapus</i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Tidak ada data ditemukan</p>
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

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- End Modal Konfirmasi Hapus --}}
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#pedas-table').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": false, // Matikan search default karena sudah ada filter
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "pageLength": 25,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        });

        function confirmDelete(id) {
            $('#deleteForm').attr('action', '{{ route('admin.pedas.delete', ':id') }}'.replace(':id', id));
            $('#deleteModal').modal('show');
        }
    </script>
@endsection
