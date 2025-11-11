 <!-- Sidebar Menu -->
 <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{ url('/') }}" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Menu Utama
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('barangs.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Data Barang</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('jenis.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Jenis (Kategori Produk)</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('jenisCrud.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Jenis</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('pelanggan.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Pelanggan</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ route('penjualan.index') }}" class="nav-link">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>
                Halaman Penjualan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-search"></i>
              <p>
                Setting
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('/profile') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Profil</p>
                </a>
              </li>
              <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="nav-link btn btn-link p-0 text-left" style="color: #c2c7d0;">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Logout</p>
                  </button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->