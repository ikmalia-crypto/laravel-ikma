<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Admin System</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
 <style>
 * {
 margin: 0;
 padding: 0;
 box-sizing: border-box;
 }
 body {
 background: #1e1e2e;
 color: #cdd6f4;
 font-family: 'JetBrains Mono', monospace;
 }

 .sidebar {
 width: 200px;
 height: 100vh;
 position: fixed;
 left: 0;
 top: 0;
 background: #11111b;
 padding: 20px;
 box-shadow: 2px 0 10px rgba(0, 0, 0, 0.5);
 }
 .sidebar h2 {
 font-size: 18px;
 font-weight: 600;
 margin-bottom: 20px;
 color: #f38ba8;
 text-align: center;
 }
 .sidebar a {
 display: flex;
 align-items: center;
 padding: 10px 15px;
 color: #cdd6f4;
 font-weight: 500;
 text-decoration: none;
 border-radius: 8px;
 margin-bottom: 5px;
 transition: all 0.3s ease;
 }
 .sidebar a i {
 margin-right: 10px;
 }
 .sidebar a:hover {
 color: #f38ba8;
 background: rgba(243, 139, 168, 0.1);
 }
 .sidebar a.active {
 background: rgba(243, 139, 168, 0.2);
 color: #f38ba8;
 }

 .main-content {
 margin-left: 200px;
 padding: 20px;
 }
 .header {
 background: #181825;
 padding: 15px 20px;
 border-radius: 10px;
 margin-bottom: 20px;
 display: flex;
 justify-content: space-between;
 align-items: center;
 box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
 }
 .header h1 {
 color: #cdd6f4;
 font-weight: 700;
 }
 .header .user-info {
 display: flex;
 align-items: center;
 gap: 10px;
 }
 .user-avatar {
 width: 40px;
 height: 40px;
 border-radius: 50%;
 background: linear-gradient(135deg, #89b4fa 0%, #f38ba8 100%);
 display: flex;
 align-items: center;
 justify-content: center;
 color: white;
 font-weight: 600;
 font-size: 16px;
 }
 .logout-btn {
 padding: 6px 12px;
 background: #f38ba8;
 color: #1e1e2e;
 border: none;
 border-radius: 6px;
 font-weight: 500;
 cursor: pointer;
 transition: background 0.3s;
 }
 .logout-btn:hover {
 background: #eba0ac;
 }

 .widgets {
 display: grid;
 grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
 gap: 20px;
 }
 .widget {
 background: #181825;
 border-radius: 10px;
 padding: 20px;
 box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
 }
 .widget h3 {
 color: #f38ba8;
 margin-bottom: 10px;
 }
 .widget p {
 color: #cdd6f4;
 }
 </style>
</head>
<body>
 <!-- Sidebar -->
 <div class="sidebar">
 <h2><i class="fas fa-cogs"></i> Admin</h2>
 <a href="{{ route('admin.dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
 <!-- Tambahkan link lain jika diperlukan -->
 </div>
 <!-- Main Content -->
 <div class="main-content">
 <div class="header">
 <h1>Dashboard</h1>
 <div class="user-info">
 <div class="text-end">
 <div class="fw-semibold">{{ Auth::user()->name }}</div>
 <small>{{ Auth::user()->email }}</small>
 </div>
 <div class="user-avatar">
 <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
 </div>
 <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
 @csrf
 <button type="submit" class="logout-btn">
 Logout
 </button>
 </form>
 </div>
 </div>

 <div class="widgets">
 <div class="widget">
 <h3><i class="fas fa-chart-line"></i> Analytics</h3>
 <p>View your site analytics here.</p>
 </div>
 <div class="widget">
 <h3><i class="fas fa-users"></i> Users</h3>
 <p>Manage user accounts.</p>
 </div>
 <div class="widget">
 <h3><i class="fas fa-cog"></i> Settings</h3>
 <p>Configure system settings.</p>
 </div>
 <div class="widget">
 <h3><i class="fas fa-bell"></i> Notifications</h3>
 <p>Check recent notifications.</p>
 </div>
 </div>
 </div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>