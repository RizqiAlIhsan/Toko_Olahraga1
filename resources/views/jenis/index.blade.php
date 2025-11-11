@extends('layouts.master')

@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Jenis Olahraga</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
              <li class="breadcrumb-item active">Jenis</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <div class="row mb-3 g-2 align-items-center">
              <div class="col-md-6">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                  </div>
                  <input id="searchInput" type="text" class="form-control" placeholder="Cari jenis (mis. Sepak bola, Badminton)">
                </div>
              </div>
              <div class="col-md-6 text-md-right mt-2 mt-md-0">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                  <label class="btn btn-outline-secondary active" id="btnAll" title="Tampilkan semua, urut A-Z">
                    <input type="radio" name="options" autocomplete="off" checked> Semua
                  </label>
                  <label class="btn btn-outline-secondary" id="btnPopular" title="Urut berdasarkan jumlah produk terbanyak">
                    <input type="radio" name="options" autocomplete="off"> Terpopuler
                  </label>
                  <label class="btn btn-outline-secondary" id="btnAtoZ" title="Urut A-Z">
                    <input type="radio" name="options" autocomplete="off"> A-Z
                  </label>
                </div>
              </div>
            </div>

            <div id="chipsContainer" class="mb-3">
              @foreach ($categories as $j)
                <a href="#" class="badge badge-pill badge-light border mr-2 mb-2 chip" data-name="{{ strtolower($j->nama) }}" data-count="{{ (int)($counts[$j->nama] ?? 0) }}" data-href="{{ route('jenis.show', $j->slug) }}" aria-label="Filter ke {{ $j->nama }}">
                  <span class="mr-2">
                    @if($j->ikon)
                      <i class="{{ $j->ikon }}" aria-hidden="true"></i>
                    @else
                      <i class="far fa-futbol" aria-hidden="true"></i>
                    @endif
                  </span>
                  <span class="chip-text">{{ $j->nama }}</span>
                  <span class="ml-2 badge badge-secondary" title="Jumlah produk">{{ (int)($counts[$j->nama] ?? 0) }}</span>
                </a>
              @endforeach
            </div>

            <div id="grid" class="row">
              @foreach ($categories as $j)
                @php $count = (int)($counts[$j->nama] ?? 0); @endphp
                <div class="col-sm-6 col-md-4 col-lg-3 category-card mb-3" data-name="{{ strtolower($j->nama) }}" data-count="{{ $count }}">
                  <a href="{{ route('jenis.show', $j->slug) }}" class="text-dark" style="text-decoration:none;">
                    <div class="card shadow-sm h-100 category-hover">
                      <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:140px; overflow:hidden;">
                        @if($j->ikon)
                          <i class="{{ $j->ikon }} text-muted" style="font-size:48px;" aria-hidden="true"></i>
                        @else
                          <i class="fas fa-basketball-ball text-muted" style="font-size:48px;" aria-hidden="true"></i>
                        @endif
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          <h5 class="card-title mb-0">{{ $j->nama }}</h5>
                          <span class="badge badge-primary" title="Jumlah produk">{{ $count }}</span>
                        </div>
                        <p class="card-text text-muted mt-2 mb-0">Jelajahi produk {{ $j->nama }}</p>
                      </div>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>

            @if (count($categories) === 0)
              <div class="text-center text-muted py-5">
                <i class="far fa-folder-open d-block mb-2" style="font-size:28px;"></i>
                Belum ada kategori yang tersedia.
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  </div>

  <style>
    .category-hover { transition: transform .15s ease, box-shadow .15s ease; }
    .category-hover:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; }
    .chip { transition: background-color .15s ease, color .15s ease; cursor: pointer; }
    .chip.active { background-color: #007bff !important; color: #fff !important; }
    .chip.active .badge { background-color: rgba(255,255,255,.25) !important; }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var searchInput = document.getElementById('searchInput');
      var cards = Array.prototype.slice.call(document.querySelectorAll('.category-card'));
      var chips = Array.prototype.slice.call(document.querySelectorAll('#chipsContainer .chip'));
      var btnAll = document.getElementById('btnAll');
      var btnPopular = document.getElementById('btnPopular');
      var btnAtoZ = document.getElementById('btnAtoZ');

      function filterAndSort() {
        var query = (searchInput.value || '').trim().toLowerCase();
        var activeChip = chips.find(function(c){ return c.classList.contains('active'); });
        var chipName = activeChip ? activeChip.getAttribute('data-name') : '';

        cards.forEach(function(card){
          var name = card.getAttribute('data-name');
          var matchSearch = !query || name.indexOf(query) !== -1;
          var matchChip = !chipName || name === chipName;
          card.style.display = (matchSearch && matchChip) ? '' : 'none';
        });

        var visible = cards.filter(function(card){ return card.style.display !== 'none'; });
        var grid = document.getElementById('grid');

        // Sorting
        if (btnPopular && btnPopular.classList.contains('active')) {
          visible.sort(function(a, b){ return (+b.getAttribute('data-count')) - (+a.getAttribute('data-count')); });
        } else if (btnAtoZ && btnAtoZ.classList.contains('active')) {
          visible.sort(function(a, b){ return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name')); });
        } else {
          visible.sort(function(a, b){ return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name')); });
        }

        visible.forEach(function(card){ grid.appendChild(card); });
      }

      if (searchInput) {
        searchInput.addEventListener('input', filterAndSort);
      }

      chips.forEach(function(chip){
        chip.addEventListener('click', function(e){
          // Jika klik pada chip ingin langsung ke halaman, gunakan Ctrl+Click untuk buka link
          if (e.ctrlKey || e.metaKey) {
            window.open(chip.getAttribute('data-href'), '_blank');
            return;
          }
          e.preventDefault();
          chips.forEach(function(c){ c.classList.remove('active'); });
          chip.classList.add('active');
          filterAndSort();
        });
      });

      if (btnAll) btnAll.addEventListener('click', function(){ chips.forEach(function(c){ c.classList.remove('active'); }); filterAndSort(); });
      if (btnPopular) btnPopular.addEventListener('click', function(){ btnPopular.classList.add('active'); btnAtoZ.classList.remove('active'); btnAll.classList.remove('active'); filterAndSort(); });
      if (btnAtoZ) btnAtoZ.addEventListener('click', function(){ btnAtoZ.classList.add('active'); btnPopular.classList.remove('active'); btnAll.classList.remove('active'); filterAndSort(); });

      // Set default: tombol "Semua" aktif (sorting A-Z default)
      if (btnAll) btnAll.classList.add('active');
      filterAndSort();
    });
  </script>
@endsection


