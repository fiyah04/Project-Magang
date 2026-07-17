<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Pro - Marketing Dashboard</title>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/input.css') }}">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Analytics Pro</h2>
            <p>MARKETING DASHBOARD</p>
        </div>
        
        <nav class="sidebar-nav">
            <a class="nav-item active" onclick="switchTab('ringkasan', this)">
                <i class="ph ph-squares-four"></i> Ringkasan
            </a>
            <a class="nav-item" onclick="switchTab('analitik', this)">
                <i class="ph ph-chart-line-up"></i> Analitik Konten
            </a>
            <a class="nav-item" onclick="switchTab('input', this)">
                <i class="ph ph-plus-square"></i> Input Data
            </a>
            <a class="nav-item" onclick="switchTab('laporan', this)">
                <i class="ph ph-file-text"></i> Laporan
            </a>
            <a class="nav-item" style="margin-top: 1rem;">
                <i class="ph ph-gear"></i> Pengaturan
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a class="nav-item" style="padding-left: 0;">
                <i class="ph ph-question"></i> Bantuan
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="search-bar">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" placeholder="Cari data atau laporan...">
            </div>
            
            <div class="topbar-actions">
                <button class="btn">Export</button>
                <button class="btn btn-primary"><i class="ph ph-plus"></i> Add Data</button>
                
                <div style="width: 1px; height: 24px; background: #e2e8f0; margin: 0 0.5rem;"></div>
                
                <button class="icon-btn"><i class="ph ph-bell"></i></button>
                <button class="icon-btn"><i class="ph ph-calendar-blank"></i></button>
                
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=Admin+Pro&background=random" alt="User">
                </div>
            </div>
        </header>

        <!-- Tab: Ringkasan -->
        @include('pages.Dashboard.ringkasan')

        <!-- Tab: Analitik Konten -->
        @include('pages.Dashboard.analitik')

        <!-- Tab: Input Data -->
        @include('pages.Input.input')

        <!-- Tab: Laporan -->
        @include('pages.Report.laporan')

    </main>

    <!-- JavaScript for Tab Switching -->
    <script>
        function switchTab(tabId, element) {
            // Remove active class from all tabs
            document.querySelectorAll('.dashboard-container').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });
            
            // Add active class to selected tab and nav item
            document.getElementById('tab-' + tabId).classList.add('active');
            if (element) element.classList.add('active');
        }

        // ---- Auto switch tab based on URL query param ----
        (function () {
            var urlParams = new URLSearchParams(window.location.search);
            var tab = urlParams.get('tab');
            if (tab) {
                var navEl = document.querySelector('.nav-item[onclick*="' + tab + '"]');
                switchTab(tab, navEl);
                // Scroll to top of content smoothly
                window.scrollTo({ top: 0 });
            }
        })();
    </script>
</body>
</html>
