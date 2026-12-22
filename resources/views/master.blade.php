<!doctype html>

<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="{{ asset('sneat-template/assets/') }}/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/5.0.4/css/fixedColumns.dataTables.min.css">

    <meta name="description" content="" />
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/v/dt/dt-2.3.8/datatables.min.css" rel="stylesheet"
        integrity="sha384-1BvCnyKidMPIGQGjvMn+w+90hHBhYJtF+R7os4NX2Abe7tSxWQadHRTSH5qb559A" crossorigin="anonymous">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat-template/assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('sneat-template/assets/vendor/fonts/iconify-icons.css') }}" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->

    <link rel="stylesheet" href="{{ asset('sneat-template/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat-template/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->

    <link rel="stylesheet"
        href="{{ asset('sneat-template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- endbuild -->

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('sneat-template/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="{{ asset('sneat-template/assets/js/config.js') }}"></script>
    <style>
        /* Sidebar scrollable */
        #layout-menu {
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        #layout-menu .app-brand,
        #layout-menu .menu-divider {
            flex-shrink: 0;
        }

        #layout-menu #sidebar-menu {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            scrollbar-width: thin;
        }

        #layout-menu #sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        #layout-menu #sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(150, 150, 150, .4);
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <span class="text-primary">
                                <svg width="25" viewBox="0 0 25 42" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <defs>
                                        <path
                                            d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z"
                                            id="path-1"></path>
                                        <path
                                            d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z"
                                            id="path-3"></path>
                                        <path
                                            d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z"
                                            id="path-4"></path>
                                        <path
                                            d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z"
                                            id="path-5"></path>
                                    </defs>
                                    <g id="g-app-brand" stroke="none" stroke-width="1" fill="none"
                                        fill-rule="evenodd">
                                        <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                                            <g id="Icon" transform="translate(27.000000, 15.000000)">
                                                <g id="Mask" transform="translate(0.000000, 8.000000)">
                                                    <mask id="mask-2" fill="white">
                                                        <use xlink:href="#path-1"></use>
                                                    </mask>
                                                    <use fill="currentColor" xlink:href="#path-1"></use>
                                                    <g id="Path-3" mask="url(#mask-2)">
                                                        <use fill="currentColor" xlink:href="#path-3"></use>
                                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3">
                                                        </use>
                                                    </g>
                                                    <g id="Path-4" mask="url(#mask-2)">
                                                        <use fill="currentColor" xlink:href="#path-4"></use>
                                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4">
                                                        </use>
                                                    </g>
                                                </g>
                                                <g id="Triangle"
                                                    transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                                    <use fill="currentColor" xlink:href="#path-5"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                        </span>
                        <span class="app-brand-text demo menu-text fw-bold ms-2">Inventory</span>
                    </a>

                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
                    </a>
                </div>

                <div class="menu-divider mt-0"></div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1" id="sidebar-menu">

                    {{-- Dashboard --}}
                    <li class="menu-item {{ request()->is('/') ? 'active' : '' }}">
                        <a href="{{ url('/') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div class="text-truncate" data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Master Data</span>
                    </li>

                    {{-- Master Data --}}
                    <li class="menu-item {{ request()->is('location', 'item', 'vendor*', 'packing-materials*', 'packing-presets*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-file"></i>
                            <div class="text-truncate" data-i18n="Master Data">Master Data</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{ request()->is('location') ? 'active' : '' }}">
                                <a href="{{ url('/location') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-map-pin"></i>
                                    <div class="text-truncate" data-i18n="Lokasi Penyimpanan">Lokasi Penyimpanan</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('item') ? 'active' : '' }}">
                                <a href="{{ url('/item') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-package"></i>
                                    <div class="text-truncate" data-i18n="Barang">Barang</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('vendor*') ? 'active' : '' }}">
                                <a href="{{ url('/vendor') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-buildings"></i>
                                    <div class="text-truncate" data-i18n="Vendor">Vendor</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('packing-materials*') ? 'active' : '' }}">
                                <a href="{{ url('/packing-materials') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-buildings"></i>
                                    <div class="text-truncate" data-i18n="Packing Materials">Packing Materials</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('packing-presets*') ? 'active' : '' }}">
                                <a href="{{ url('/packing-presets') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-layer"></i>
                                    <div class="text-truncate" data-i18n="Paket Packing">Paket Packing</div>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Inventory</span></li>

                    {{-- Inventory --}}
                    <li
                        class="menu-item {{ request()->is('location-stock*', 'stock-mutation*', 'staging-in*', 'staging-out*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                            <div class="text-truncate" data-i18n="Inventory">Inventory</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{ request()->is('location-stock*') ? 'active' : '' }}">
                                <a href="{{ url('/location-stock') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-cube"></i>
                                    <div class="text-truncate" data-i18n="Stok">Stok</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('stock-mutation*') ? 'active' : '' }}">
                                <a href="{{ url('/stock-mutation') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-transfer-alt"></i>
                                    <div class="text-truncate" data-i18n="Mutasi">Mutasi</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('staging-in') ? 'active' : '' }}">
                                <a href="{{ url('/staging-in') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-log-in-circle"></i>
                                    <div class="text-truncate" data-i18n="Staging-in">Staging-in</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('staging-out') ? 'active' : '' }}">
                                <a href="{{ url('/staging-out') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-log-out-circle"></i>
                                    <div class="text-truncate" data-i18n="Staging-out">Staging-out</div>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">History</span></li>

                    {{-- History --}}
                    <li
                        class="menu-item {{ request()->is('stagings-in-history*', 'stagings-out-history*', 'item-history', 'packing-bills', 'packing-bills/*/rincian') ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-history"></i>
                            <div class="text-truncate" data-i18n="History">History</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{ request()->is('stagings-in-history*') ? 'active' : '' }}">
                                <a href="{{ url('/stagings-in-history') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-log-in"></i>
                                    <div class="text-truncate" data-i18n="Staging In History">Staging In History</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('stagings-out-history*') ? 'active' : '' }}">
                                <a href="{{ url('/stagings-out-history') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-log-out"></i>
                                    <div class="text-truncate" data-i18n="Staging Out History">Staging Out History
                                    </div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('packing-bills', 'packing-bills/*/rincian') ? 'active' : '' }}">
                                <a href="{{ url('/packing-bills') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-receipt"></i>
                                    <div class="text-truncate" data-i18n="Bill Packing History">Bill Packing History</div>
                                </a>
                            </li>
                            <li class="menu-item {{ request()->is('item-history*') ? 'active' : '' }}">
                                <a href="{{ url('/item-history') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-history"></i>
                                    <div class="text-truncate" data-i18n="Item History">Item History</div>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Tools</span></li>

                    {{-- Tools --}}
                    <li class="menu-item {{ request()->is('scan-location*') ? 'active' : '' }}">
                        <a href="{{ url('/scan-location') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-scan"></i>
                            <div class="text-truncate" data-i18n="Scan Barcode">Scan Barcode</div>
                        </a>
                    </li>

                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base bx bx-menu icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
                        <!-- Search -->
                        <div class="navbar-nav align-items-center me-auto">
                            <div class="nav-item">

                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">

                                        <li class="breadcrumb-item">
                                           Inventory
                                        </li>

                                        @hasSection('title')
                                            <li class="breadcrumb-item active">
                                                @yield('title')
                                            </li>
                                        @endif

                                    </ol>
                                </nav>

                            </div>
                        </div>
                        <!-- /Search -->
                    </div>
                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl">
                            <div
                                class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                                <div class="mb-2 mb-md-0">
                                    &#169;
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script>

                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->



    <!-- Core JS -->

    <script src="{{ asset('sneat-template/assets/vendor/libs/jquery/jquery.js') }}"></script>

    <script src="{{ asset('sneat-template/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat-template/assets/vendor/js/bootstrap.js') }}"></script>

    <script src="{{ asset('sneat-template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('sneat-template/assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->

    <script src="{{ asset('sneat-template/assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <!-- Page JS -->

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="https://cdn.datatables.net/v/dt/dt-2.3.8/datatables.min.js"
        integrity="sha384-kjkli48Tmhwhaghq0IIRm8gFmMdnihfu1ywAOyyGWYMsoZZi/6AX2fWzpsqahoFw" crossorigin="anonymous">
    </script>
    @stack('script')
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/5.0.4/js/dataTables.fixedColumns.min.js"></script>


</body>

</html>