<?php
session_start();
require_once 'config.php';

if (isset($_GET['view_notice'])) {
    $notice_id = (int)$_GET['view_notice'];
    $update_views = "UPDATE notices SET views = views + 1 WHERE id = $notice_id";
    mysqli_query($conn, $update_views);
}

$notices_sql = "SELECT n.*, u.first_name, u.last_name, u.admin_con as department 
                FROM notices n 
                LEFT JOIN users u ON n.admin_id = u.id 
                WHERE n.status = 'active' 
                ORDER BY n.priority = 'high' DESC, n.created_at DESC";

$notices_result = mysqli_query($conn, $notices_sql);
$notices = [];
while ($row = mysqli_fetch_assoc($notices_result)) {
    $notices[] = $row;
}

// Get unique categories for filter
$categories_sql = "SELECT DISTINCT category FROM notices WHERE status = 'active'";
$categories_result = mysqli_query($conn, $categories_sql);
$categories = [];
while ($row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $row['category'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - Aawaz आवाज</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f0f0 0%, #e8e8e8 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(200, 200, 200, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(240, 240, 240, 0.4) 0%, transparent 50%);
            pointer-events: none;
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .floating-shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.03), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .shape-1 { width: 120px; height: 120px; border-radius: 50%; top: 10%; left: 10%; animation: float1 12s ease-in-out infinite; }
        .shape-2 { width: 80px; height: 80px; border-radius: 20px; top: 20%; right: 15%; animation: float2 8s ease-in-out infinite; }
        .shape-3 { width: 150px; height: 150px; border-radius: 30px; bottom: 15%; left: 15%; animation: float3 15s ease-in-out infinite; }
        .shape-4 { width: 60px; height: 60px; border-radius: 50%; bottom: 25%; right: 20%; animation: float4 10s ease-in-out infinite; }
        .shape-5 { width: 100px; height: 100px; border-radius: 15px; top: 50%; left: 5%; animation: float5 14s ease-in-out infinite; }
        .shape-6 { width: 90px; height: 90px; border-radius: 50%; top: 60%; right: 10%; animation: float6 11s ease-in-out infinite; }
        .shape-7 { width: 70px; height: 70px; border-radius: 25px; top: 80%; left: 50%; animation: float7 9s ease-in-out infinite; }

        @keyframes float1 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 25% { transform: translate(20px, -30px) rotate(90deg); } 50% { transform: translate(-10px, -20px) rotate(180deg); } 75% { transform: translate(-25px, 15px) rotate(270deg); } }
        @keyframes float2 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(-30px, 20px) rotate(120deg); } 66% { transform: translate(25px, -15px) rotate(240deg); } }
        @keyframes float3 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 20% { transform: translate(15px, -25px) rotate(72deg); } 40% { transform: translate(-20px, -10px) rotate(144deg); } 60% { transform: translate(-15px, 20px) rotate(216deg); } 80% { transform: translate(30px, 10px) rotate(288deg); } }
        @keyframes float4 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 50% { transform: translate(-20px, -30px) rotate(180deg); } }
        @keyframes float5 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 25% { transform: translate(-15px, 25px) rotate(90deg); } 50% { transform: translate(20px, 15px) rotate(180deg); } 75% { transform: translate(10px, -20px) rotate(270deg); } }
        @keyframes float6 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 30% { transform: translate(25px, -20px) rotate(108deg); } 60% { transform: translate(-15px, 25px) rotate(216deg); } }
        @keyframes float7 { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 40% { transform: translate(-25px, -15px) rotate(144deg); } 80% { transform: translate(20px, -25px) rotate(288deg); } }

        .navbar {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            border-radius: 28px;
            margin-bottom: 1.5rem;
            z-index: 2;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #374151;
            text-shadow: 0 2px 15px rgba(55, 65, 81, 0.1);
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: #6b7280;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-link:hover {
            color: #374151;
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }

        .nav-link.active {
            color: #374151;
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            z-index: 1;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            color: #374151;
            padding: 40px 30px;
            border-radius: 28px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.08), 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .page-header h1 {
            margin-bottom: 10px;
            font-size: 2.5rem;
            text-shadow: 0 2px 15px rgba(55, 65, 81, 0.1);
        }

        .page-header p {
            font-size: 1.1rem;
            color: #6b7280;
            opacity: 0.9;
        }

        .stats-bar {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 20px 30px;
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #3b82f6;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filters {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 25px;
            border-radius: 28px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.08), 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #4b5563;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 18px;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #374151;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 0 0 4px rgba(107, 114, 128, 0.1);
            transform: translateY(-2px);
        }

        .clear-filters {
            width: 100%;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            color: #374151;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1rem;
            border-radius: 18px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .clear-filters:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .notices-grid {
            display: grid;
            gap: 25px;
        }

        .notice-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 28px;
            padding: 25px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.08), 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.4);
            animation: slideInRight 0.8s ease-out;
        }

        .notice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 100px rgba(0, 0, 0, 0.1), 0 15px 40px rgba(0, 0, 0, 0.07);
        }

        .notice-card.high { border-left-color: #ff6b6b; }
        .notice-card.medium { border-left-color: #feca57; }
        .notice-card.low { border-left-color: #48dbfb; }

        .notice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .notice-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 10px;
            text-shadow: 0 2px 15px rgba(55, 65, 81, 0.1);
        }

        .notice-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .category-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .category-badge.water { color: #1d4ed8; }
        .category-badge.infrastructure { color: #166534; }
        .category-badge.safety { color: #dc2626; }
        .category-badge.environmental { color: #d97706; }
        .category-badge.general_admin { color: #7c3aed; }
        .category-badge.other { color: #475569; }

        .priority-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .priority-badge.high { color: #c62828; }
        .priority-badge.medium { color: #f57f17; }
        .priority-badge.low { color: #0277bd; }

        .notice-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 1rem;
        }

        .notice-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            flex-wrap: wrap;
            gap: 15px;
        }

        .notice-dates {
            display: flex;
            gap: 20px;
            font-size: 0.85rem;
            color: #6b7280;
            flex-wrap: wrap;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: #6b7280;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .empty-state {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            text-align: center;
            padding: 60px 20px;
            border-radius: 28px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.08), 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .empty-state i {
            font-size: 4rem;
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #6b7280;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #9ca3af;
        }

        .loading {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            text-align: center;
            padding: 40px;
            color: #6b7280;
            border-radius: 28px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.08), 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        /* New styles for side-by-side layout */
        .filters-notices-wrapper {
            /* display: grid; */
            grid-template-columns: 300px 1fr; /* Filters fixed at 300px, notices take remaining space */
            gap: 25px;
        }

        .filters {
            /* Preserve all existing styles, no additional changes */
        }

        #noticesContainer {
            /* Preserve all existing styles, no additional changes */
        }

        @media (max-width: 768px) {
            .filters-notices-wrapper {
                grid-template-columns: 1fr; /* Stack vertically on mobile */
            }

            .navbar-nav {
                display: none;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .filter-row {
                grid-template-columns: 1fr;
            }

            .stats-bar {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 15px;
            }

            .notice-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .notice-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .notice-dates {
                gap: 15px;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="floating-shape shape-4"></div>
        <div class="floating-shape shape-5"></div>
        <div class="floating-shape shape-6"></div>
        <div class="floating-shape shape-7"></div>
    </div>
    
    <nav class="navbar">
        <div class="navbar-brand"> 📢आवाज</div>
        <ul class="navbar-nav">
            <li><a href="index.php" class="nav-link">🏠 Home</a></li>
            <li><a href="map.php" class="nav-link">📈 Map</a></li>
            <li><a href="notice.php" class="nav-link active">🔔 Notices</a></li>
            <li><a href="admin.php" class="nav-link">⚙️ Admin</a></li>
            <li><a href="campaign.php" class="nav-link">📢 Campaigns</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-bell"></i> Official Notices</h1>
            <p>Stay updated with the latest announcements and important information from various departments</p>
        </div>

        <?php if (count($notices) > 0): ?>
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-number"><?php echo count($notices); ?></div>
                <div class="stat-label">Active Notices</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count(array_filter($notices, function($n) { return $n['priority'] === 'high'; })); ?></div>
                <div class="stat-label">High Priority</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count(array_unique(array_column($notices, 'category'))); ?></div>
                <div class="stat-label">Departments</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Wrapper for side-by-side layout -->
        <div class="filters-notices-wrapper">
            <div class="filters">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="categoryFilter">Department</label>
                        <select id="categoryFilter">
                            <option value="">All Departments</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $category))); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="priorityFilter">Priority</label>
                        <select id="priorityFilter">
                            <option value="">All Priorities</option>
                            <option value="high">High Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sortFilter">Sort By</label>
                        <select id="sortFilter">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="priority">Priority</option>
                            <option value="views">Most Viewed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="searchFilter">Search</label>
                        <input type="text" id="searchFilter" placeholder="Search notices...">
                    </div>
                    <div class="filter-group">
                        <button class="clear-filters" onclick="clearAllFilters()">
                            <i class="fas fa-times"></i> Clear Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notices Container -->
            <div id="noticesContainer" class="notices-grid">
                <!-- Loading state -->
                <div class="loading pulse">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Loading notices...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // PHP data to JavaScript
        let allNotices = <?php echo json_encode($notices); ?>;
        let filteredNotices = [...allNotices];

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
            displayNotices();
        });

        function setupEventListeners() {
            const categoryFilter = document.getElementById('categoryFilter');
            const priorityFilter = document.getElementById('priorityFilter');
            const sortFilter = document.getElementById('sortFilter');
            const searchFilter = document.getElementById('searchFilter');

            categoryFilter.addEventListener('change', applyFilters);
            priorityFilter.addEventListener('change', applyFilters);
            sortFilter.addEventListener('change', applyFilters);
            searchFilter.addEventListener('input', debounce(applyFilters, 300));
        }

        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Apply filters and sorting
        function applyFilters() {
            const categoryFilter = document.getElementById('categoryFilter').value;
            const priorityFilter = document.getElementById('priorityFilter').value;
            const sortFilter = document.getElementById('sortFilter').value;
            const searchFilter = document.getElementById('searchFilter').value.toLowerCase();

            // Filter notices
            filteredNotices = allNotices.filter(notice => {
                const matchesCategory = !categoryFilter || notice.category === categoryFilter;
                const matchesPriority = !priorityFilter || notice.priority === priorityFilter;
                const matchesSearch = !searchFilter || 
                    notice.title.toLowerCase().includes(searchFilter) ||
                    notice.content.toLowerCase().includes(searchFilter);

                return matchesCategory && matchesPriority && matchesSearch;
            });

            // Sort notices
            switch(sortFilter) {
                case 'oldest':
                    filteredNotices.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
                    break;
                case 'priority':
                    const priorityOrder = { 'high': 3, 'medium': 2, 'low': 1 };
                    filteredNotices.sort((a, b) => priorityOrder[b.priority] - priorityOrder[a.priority]);
                    break;
                case 'views':
                    filteredNotices.sort((a, b) => b.views - a.views);
                    break;
                case 'newest':
                default:
                    filteredNotices.sort((a, b) => new Date(b.created_at) - new Date(b.created_at));
                    break;
            }

            displayNotices();
        }

        // Clear all filters
        function clearAllFilters() {
            document.getElementById('categoryFilter').value = '';
            document.getElementById('priorityFilter').value = '';
            document.getElementById('sortFilter').value = 'newest';
            document.getElementById('searchFilter').value = '';
            
            filteredNotices = [...allNotices];
            applyFilters(); // This will re-sort with default sorting
        }

        // Display notices
        function displayNotices() {
            const container = document.getElementById('noticesContainer');
            
            if (filteredNotices.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>No notices found</h3>
                        <p>Try adjusting your filters or check back later for new notices.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = filteredNotices.map(notice => `
                <div class="notice-card ${notice.priority}" onclick="incrementView(${notice.id})">
                    <div class="notice-header">
                        <div style="flex: 1;">
                            <h3 class="notice-title">${escapeHtml(notice.title)}</h3>
                            <div class="notice-meta">
                                <div class="meta-item">
                                    <i class="fas fa-building"></i>
                                    <span class="category-badge ${notice.category}">${formatCategory(notice.category)}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span class="priority-badge ${notice.priority}">${notice.priority}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="notice-content">
                        ${escapeHtml(notice.content)}
                    </div>
                    
                    <div class="notice-footer">
                        <div class="notice-dates">
                            <div class="meta-item">
                                <i class="fas fa-calendar-plus"></i>
                                <strong>Posted:</strong> ${formatDate(notice.created_at)}
                            </div>
                            ${notice.updated_at !== notice.created_at ? `
                                <div class="meta-item">
                                    <i class="fas fa-calendar-edit"></i>
                                    <strong>Updated:</strong> ${formatDate(notice.updated_at)}
                                </div>
                            ` : ''}
                        </div>
                        <div class="admin-info">
                            <i class="fas fa-user-tie"></i>
                            <span><strong>By:</strong> ${escapeHtml(notice.first_name || '')} ${escapeHtml(notice.last_name || '')}</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Utility functions
        function escapeHtml(text) {
            if (!text) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffTime = Math.abs(now - date);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 1) {
                return 'Yesterday';
            } else if (diffDays < 7) {
                return `${diffDays} days ago`;
            } else {
                return date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }

        function formatCategory(category) {
            return category.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }

        // Auto-refresh notices every 5 minutes
        setInterval(() => {
            location.reload();
        }, 5 * 60 * 1000);
    </script>
</body>
</html>