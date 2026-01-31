<div class="border-end min-vh-100 position-sticky flex-shrink-0"
     style="width: 250px; background: linear-gradient(135deg, #3463a1 0%, #2d5a7b 100%);">

    <div class="p-3 border-bottom">
        <img src="{{ asset('images/65bg.png') }}" alt="logo" class="img-fluid mb-2"
            style="width: 50px; height: 50px;">
    </div>

    <div class="p-3">
        <h6 class="sidebar-text text-uppercase text-light opacity-50 mb-3 small">Menu Utama</h6>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex align-items-center"
                    href="{{ route('admin.index') }}">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    <span class="sidebar-text ms-3">Dashboard</span>
                </a>
            </li>
            {{-- Pendaftaran cihuy --}}
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex align-items-center" href="#">
                    <i class="bi bi-person-plus fs-5"></i>
                    <span class="sidebar-text ms-3">Pendaftaran</span>
                </a>
            </li>


        {{-- Bank soalnyah --}}
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex align-items-center"
                    href="{{ route('exam.index') }}">
                    <i class="bi bi-journal-text fs-5"></i>
                    <span class="sidebar-text ms-3">Bank Soal</span>
                </a>
            </li>
            {{-- Status --}}
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex align-items-center" href="#">
                    <i class="bi bi-info-circle fs-5"></i>
                    <span class="sidebar-text ms-3">Status</span>
                </a>
            </li>
        </ul>


        <div class="mt-5">
            <h6 class="text-uppercase text-light opacity-50 mb-3 small">Navigasi</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link text-white" href="#">
                        <i class="bi bi-file-earmark me-2"></i> File & Assets
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
