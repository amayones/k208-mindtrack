<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f4f8fb;
      color: #333;
    }

    .dashboard {
      display: flex;
      height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      background-color: #00a7b3;
      width: 80px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
      padding: 20px 0;
      color: #fff;
    }

    .logo {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 30px;
      align-items: center;
      flex-grow: 1;
      justify-content: center; /* 🔥 Menu di tengah */
    }

    .menu a {
      display: flex;
      flex-direction: column; /* 🔥 Icon di atas, text di bawah */
      align-items: center;
      gap: 8px;
      color: #fff;
      text-decoration: none;
      font-size: 12px;
      transition: 0.3s;
    }

    .menu a:hover {
      color: #ffe9e3;
    }

    .menu i {
      font-size: 20px;
    }

    /* Logout */
    .logout {
      margin-top: auto;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 5px;
      cursor: pointer;
      color: #fff;
    }

    .logout i {
      font-size: 20px;
    }

    .logout span {
      font-size: 12px;
    }

    /* Main Content */
    .main-content {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
    }

    .header {
      background: #00a7b3;
      color: #fff;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .header h2 {
      margin: 0;
      font-weight: 600;
    }

    /* Cards */
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }

    .stat-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .stat-card i {
      font-size: 28px;
      color: #00a7b3;
      margin-bottom: 10px;
    }

    .stat-card h3 {
      font-size: 15px;
      margin-bottom: 8px;
      font-weight: 500;
    }

    .stat-card .number {
      font-size: 22px;
      font-weight: bold;
      color: #1F2C4C;
    }

    /* Activity */
    .activity {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .activity h3 {
      margin-top: 0;
      margin-bottom: 15px;
    }

    .activity ul {
      list-style: none;
    }

    .activity li {
      padding: 12px 0;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }

    .activity li:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="logo"><i class="fas fa-user-shield"></i></div>
      
      <nav class="menu">
    <a href="{{ route('admin.home') }}"><i class="fas fa-home"></i><span>Home</span></a>
    <a href="{{ route('admin.statistik') }}"><i class="fas fa-chart-line"></i><span>Statistik</span></a>
    <a href="{{ route('admin.artikel') }}"><i class="fas fa-newspaper"></i><span>Artikel</span></a>
      </nav>

      <!-- 🔥 Logout di bawah -->
      <div class="logout">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="header">
        <h2>Selamat Datang, Admin!</h2>
        <p>Ringkasan data terbaru ditampilkan di bawah ini.</p>
      </div>

      <section class="stats">
        <div class="stat-card">
          <i class="fas fa-users"></i>
          <h3>Total Pengguna</h3>
          <p class="number">1,250</p>
        </div>
        <div class="stat-card">
          <i class="fas fa-chart-line"></i>
          <h3>Statistik</h3>
          <p class="number">98%</p>
        </div>
        <div class="stat-card">
          <i class="fas fa-newspaper"></i>
          <h3>Total Artikel</h3>
          <p class="number">45</p>
        </div>
      </section>

      <div class="activity">
        <h3>Aktivitas Terbaru</h3>
        <ul>
          <li>Admin menambahkan artikel baru: "Tips Menjaga Mood"</li>
          <li>User Budi melaporkan konten yang tidak pantas</li>
          <li>Admin mengedit artikel: "Meditasi 5 Menit"</li>
          <li>User Siti mendaftar akun baru</li>
          <li>Admin menghapus komentar spam</li>
        </ul>
      </div>
    </main>
  </div>
</body>
</html>
