
<ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-image">
                  <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile" />
                  <span class="login-status online"></span>
                  <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex flex-column">
                  <span class="font-weight-bold mb-2">David Grey. H</span>
                  <span class="text-secondary text-small">Project Manager</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="dashboard">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
                <a href="{{ route('dashboard') }}"></a>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="kasir">
                <span class="menu-title">Data Kasir</span>
                <i class="mdi mdi- menu-icon"></i>
                <a href="{{ route('kasir.index') }}"></a>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pelanggan">
                <span class="menu-title">Data Pelanggan</span>
                <i class="mdi mdi- menu-icon"></i>
                <a href="{{ route('pelanggan.index') }}"></a>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="produk">
                <span class="menu-title">Data Produk</span>
                <i class="mdi mdi-package-variant-closed menu-icon"></i>
                <a href="{{ route('produk.index') }}"></a>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="penjualan">
                <span class="menu-title">Data Penjualan</span>
                <i class="mdi mdi-package-variant menu-icon"></i>
                <a href="{{ route('penjualan.index') }}"></a>
              </a>
            </li>
          </ul>
