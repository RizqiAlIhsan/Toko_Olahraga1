@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Buat Kode Promo</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Kode Promo</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title"><i class="fas fa-gift mr-2"></i>Tambah Kode Promo Baru</h3>
                            <button type="button" class="btn btn-sm btn-outline-light" id="btn-generate-code">
                                <i class="fas fa-magic"></i> Generate Otomatis
                            </button>
                        </div>
                        <form action="{{ route('promo.store') }}" method="POST" id="promo-form">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="code">Kode Promo</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                        </div>
                                        <input type="text" name="code" id="code" class="form-control text-uppercase"
                                               value="{{ old('code') }}" maxlength="50" required
                                               placeholder="CONTOH: DISKON50">
                                    </div>
                                    <small class="text-muted">Kode akan otomatis diubah menjadi huruf besar.</small>
                                </div>

                                <div class="form-group">
                                    <label for="discount_percent">Persentase Diskon</label>
                                    <div class="d-flex align-items-center mb-2">
                                        <strong id="discount-label" class="mr-2" style="min-width: 40px;">{{ old('discount_percent', 10) }}%</strong>
                                        <input type="range" name="discount_percent" id="discount_percent"
                                               class="custom-range" min="1" max="100"
                                               value="{{ old('discount_percent', 10) }}">
                                    </div>
                                    <input type="number" class="form-control" id="discount_percent_input"
                                           min="1" max="100"
                                           value="{{ old('discount_percent', 10) }}">
                                    <small class="text-muted">Atur bebas dari 1% sampai 100%.</small>
                                </div>

                                <div class="form-group">
                                    <label>Periode Berlaku (Opsional)</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="starts_at" class="small mb-1">Mulai</label>
                                            <input type="datetime-local" name="starts_at" id="starts_at"
                                                   class="form-control" value="{{ old('starts_at') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ends_at" class="small mb-1">Berakhir</label>
                                            <input type="datetime-local" name="ends_at" id="ends_at"
                                                   class="form-control" value="{{ old('ends_at') }}">
                                        </div>
                                    </div>
                                    <small class="text-muted">Biarkan kosong jika promo berlaku tanpa batas waktu.</small>
                                </div>

                                <div class="form-group form-check">
                                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                                           value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Aktifkan kode promo ini sekarang</label>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan Kode Promo
                                </button>
                                <span class="text-muted small" id="promo-summary"></span>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-eye mr-2"></i>Preview & Simulasi Diskon</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="simulated_total">Contoh Total Belanja</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" id="simulated_total" class="form-control"
                                           value="100000" min="1000" step="500">
                                </div>
                            </div>

                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Total Awal</span>
                                    <strong id="preview-total-awal">Rp100.000</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1 text-success">
                                    <span>Potongan (<span id="preview-percent">10</span>%)</span>
                                    <strong id="preview-potongan">-Rp10.000</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Total Setelah Diskon</span>
                                    <strong id="preview-total-akhir">Rp90.000</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-history mr-2"></i>10 Kode Promo Terbaru</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Diskon</th>
                                        <th>Status</th>
                                        <th>Berlaku</th>
                                        <th style="width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($promoCodes as $promo)
                                        <tr>
                                            <td><strong>{{ $promo->code }}</strong></td>
                                            <td>{{ $promo->discount_percent }}%</td>
                                            <td>
                                                @if($promo->isValidNow())
                                                    <span class="badge badge-success">Aktif</span>
                                                @elseif($promo->is_active)
                                                    <span class="badge badge-warning">Belum / Sudah Berakhir</span>
                                                @else
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($promo->starts_at || $promo->ends_at)
                                                    <small>
                                                        {{ $promo->starts_at ? $promo->starts_at->format('d M Y H:i') : '–' }}
                                                        s/d
                                                        {{ $promo->ends_at ? $promo->ends_at->format('d M Y H:i') : '–' }}
                                                    </small>
                                                @else
                                                    <small class="text-muted">Tanpa batas waktu</small>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('promo.destroy', $promo) }}" method="POST"
                                                      class="d-inline"
                                                      onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus kode promo ini?'); return false;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted p-3">
                                                Belum ada kode promo yang dibuat.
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
    </section>
</div>

@push('scripts')
<script>
    function formatRupiah(number) {
        return 'Rp' + (number || 0).toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const discountRange = document.getElementById('discount_percent');
        const discountInput = document.getElementById('discount_percent_input');
        const discountLabel = document.getElementById('discount-label');
        const simulatedTotalInput = document.getElementById('simulated_total');
        const previewTotalAwal = document.getElementById('preview-total-awal');
        const previewPercent = document.getElementById('preview-percent');
        const previewPotongan = document.getElementById('preview-potongan');
        const previewTotalAkhir = document.getElementById('preview-total-akhir');
        const btnGenerateCode = document.getElementById('btn-generate-code');
        const codeInput = document.getElementById('code');
        const promoSummary = document.getElementById('promo-summary');

        function syncDiscount(fromRange = true) {
            let value = fromRange ? parseInt(discountRange.value || 0) : parseInt(discountInput.value || 0);
            if (isNaN(value) || value < 1) value = 1;
            if (value > 100) value = 100;

            discountRange.value = value;
            discountInput.value = value;
            discountLabel.textContent = value + '%';
            previewPercent.textContent = value;

            updatePreview();
            updateSummary();
        }

        function updatePreview() {
            const total = parseInt(simulatedTotalInput.value || 0);
            const percent = parseInt(discountRange.value || 0);
            const discount = Math.floor(total * (percent / 100));
            const finalTotal = Math.max(total - discount, 0);

            previewTotalAwal.textContent = formatRupiah(total);
            previewPotongan.textContent = '-' + formatRupiah(discount);
            previewTotalAkhir.textContent = formatRupiah(finalTotal);
        }

        function updateSummary() {
            const code = (codeInput.value || '').toUpperCase();
            const percent = parseInt(discountRange.value || 0);
            if (!code || !percent) {
                promoSummary.textContent = '';
                return;
            }
            promoSummary.textContent = `Kode ${code} akan memberikan diskon ${percent}% untuk pelanggan Anda.`;
        }

        function generateCode() {
            const prefixes = ['GYM', 'FIT', 'HEALTH', 'SPORT', 'SALE'];
            const prefix = prefixes[Math.floor(Math.random() * prefixes.length)];
            const number = Math.floor(100 + Math.random() * 900);
            const percent = parseInt(discountRange.value || 10);
            const code = `${prefix}${percent}${number}`;
            codeInput.value = code;
            codeInput.dispatchEvent(new Event('input'));
        }

        discountRange.addEventListener('input', function () {
            syncDiscount(true);
        });

        discountInput.addEventListener('input', function () {
            syncDiscount(false);
        });

        simulatedTotalInput.addEventListener('input', function () {
            updatePreview();
        });

        codeInput.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
            updateSummary();
        });

        if (btnGenerateCode) {
            btnGenerateCode.addEventListener('click', function (e) {
                e.preventDefault();
                generateCode();
            });
        }

        // Inisialisasi awal
        syncDiscount(true);
    });
</script>
@endpush
@endsection


