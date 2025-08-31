<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video Artikel - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light">
    <div class="container-fluid vh-100">
        <!-- Mobile Navbar -->
        <nav class="navbar bg-info d-md-none">
            <button class="btn text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand text-white mb-0">Admin Panel</span>
        </nav>

        <!-- Sidebar Offcanvas for Mobile -->
        <div class="offcanvas offcanvas-start bg-info text-white" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="sidebarLabel">Menu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column justify-content-between">
                <nav class="d-flex flex-column gap-3">
                    <a href="{{ route('admin.home') }}" class="text-white text-decoration-none"><i class="fas fa-home me-2"></i>Home</a>
                    <a href="{{ route('admin.statistik') }}" class="text-white text-decoration-none"><i class="fas fa-chart-line me-2"></i>Statistik</a>
                    <a href="{{ route('admin.artikel') }}" class="text-white text-decoration-none"><i class="fas fa-newspaper me-2"></i>Artikel</a>
                </nav>
                <div><i class="fas fa-sign-out-alt me-2"></i>Logout</div>
            </div>
        </div>

        <div class="d-flex h-100">
            <!-- Desktop Sidebar -->
            <aside class="bg-info text-white d-none d-md-flex flex-column justify-content-between align-items-center py-3" style="width: 80px;">
                <div><i class="fas fa-user-shield"></i></div>
                <nav class="d-flex flex-column gap-3">
                    <a href="{{ route('admin.home') }}" class="text-white text-decoration-none text-center"><i class="fas fa-home"></i></a>
                    <a href="{{ route('admin.statistik') }}" class="text-white text-decoration-none text-center"><i class="fas fa-chart-line"></i></a>
                    <a href="{{ route('admin.artikel') }}" class="text-white text-decoration-none text-center"><i class="fas fa-newspaper"></i></a>
                </nav>
                <div><i class="fas fa-sign-out-alt"></i></div>
            </aside>

            <!-- Main Content -->
            <main class="flex-grow-1 p-3 overflow-auto">
                <div class="bg-info text-white p-3 rounded mb-3">
                    <h2 class="mb-1">Edit Video Artikel</h2>
                    <p class="mb-0">Ubah detail video artikel</p>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Edit Form -->
                <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" class="bg-white p-3 rounded shadow-sm">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="judul" class="form-label">Judul Video</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="url" class="form-label">YouTube URL</label>
                            <input type="url" class="form-control" id="url" name="url" value="{{ old('url', $artikel->url) }}" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-info text-white">Update Artikel</button>
                            <a href="{{ route('admin.artikel') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </form>

                <!-- Preview -->
                <div class="mt-4">
                    <h4>Preview</h4>
                    <div class="card">
                        <iframe class="card-img-top" style="height: 300px;" src="{{ $artikel->url }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        <div class="card-body">
                            <h5 class="card-title">{{ $artikel->judul }}</h5>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
