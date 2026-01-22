<!DOCTYPE html>
<html lang="en">

<head>

    @php
        $routeName = request()->route()?->getName();
        $path = request()->path();

        // Prefer route name, fallback to path
        $page = $routeName ?: $path;

        // Normalize
        $page = strtolower(trim($page, '/'));
        $page = str_replace('.', '/', $page);

        // Fetch SEO metadata
        $seo = get_seo_meta($page);
    @endphp


	<meta charset="utf-8" />
    <title>{{ $seo['title'] ?? 'VN Constructions - Admin Panel' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Manage your VN Constructions content and settings.' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? 'admin, vn constructions' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="author" content="VN Constructions" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta property="og:title" content="{{ $seo['title'] ?? 'VN Constructions - Admin' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Manage your VN Constructions content.' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('default-og.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="shortcut icon" href="{{ get_favicon_icon() }}">

	<!-- FontAwesome JS-->
	<script defer src="{{ asset('assets/admin/js/fontawesome_6.6.0.js') }}"></script>

	<!-- App CSS -->
	<link id="theme-style" rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">


    <style>
        /* ensure toastr always appears above sidebar & modals */
        #toast-container {
            z-index: 999999 !important;
            position: fixed !important;
            bottom: 20px !important;
            right: 20px !important;
            pointer-events: none;
        }

        /* if sidebar overlaps, make sure it's lower */
        .app-wrapper,
        .app-content,
        .sidebar {
            z-index: 1 !important;
        }
    </style>


</head>

<body class="app">

    @include('partials.header')

    <div class="app-wrapper">

		<div class="app-content pt-3 p-md- p-lg-3 px-0">
			<div class="container-xl">

				@yield('content')

				</div>

            </div>

        </div>

        @include('partials.footer')

        @yield('modal')

    </div>

    <!-- JQuery-->
    <script src="{{ asset('assets/admin/js/jQuery.min.js') }}"></script>
    <!-- Javascript -->
    <script defer src="{{ asset('assets/admin/js/popper.min.js') }}"></script>
    <script defer src="{{ asset('assets/admin/js/bootstrap.min.js') }}"></script>

	<!-- Charts JS -->
    <script src="{{ asset('assets/admin/js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/index-charts.js') }}"></script>

	<!-- Page Specific JS -->
    <script src="{{ asset('assets/admin/js/app.js') }}"></script>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Datatables -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Dropzone -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

    <!-- Fontawsome icon cdn -->
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>


    @yield('script')

    <script>
        // Toastr setup
        $(function() {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-bottom-right",
                timeOut: 3000,
                showDuration: 300,
                hideDuration: 300,
                showMethod: "fadeIn",
                hideMethod: "fadeOut"
            };

            @if(session('success'))
                toastr.success(@json(session('success')));
            @endif

            @if(session('error'))
                toastr.error(@json(session('error')));
            @endif

            @if(session('info'))
                toastr.info(@json(session('info')));
            @endif

            @if(session('warning'))
                toastr.warning(@json(session('warning')));
            @endif
        });

        // Initialize CKEditors
        const editors = [
            'view_categoryDescription',
            'categoryDescription',
            'EditcategoryDescription',
            'view_productDescription'
        ];

        editors.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                ClassicEditor.create(el)
                    .then(editor => {
                        editor.ui.view.editable.element.style.minHeight = '150px';
                    })
                    .catch(error => console.error(error));
            }
        });
    </script>

</body>

</html>
