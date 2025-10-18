
<?php
// session_start();
// if(!$_SESSION['islogged_in']){
//     header("location: login.php");

// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Aawaz</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 600;
        }

        .header p {
            color: #7f8c8d;
            margin-top: 5px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(31, 38, 135, 0.5);
        }

        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .water { color: #3498db; }
        .roads { color: #e67e22; }
        .electricity { color: #f1c40f; }
        .infrastructure { color: #9b59b6; }
        .users { color: #9b59b6; }
        .total { color: #2ecc71; }

        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .category-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .category-btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .category-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .users-section {
            grid-column: span 2;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .users-table th,
        .users-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .users-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .problem-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .problem-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .problem-stats {
            display: flex;
            gap: 15px;
            font-size: 0.9rem;
            color: #7f8c8d;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .users-section {
                grid-column: span 1;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php
    include 'config.php';
    // Get problem counts by category
    $categoryStats = [];
    $categories = ['Water', 'Roads', 'Electricity', 'Infrastructure'];
    
    foreach ($categories as $category) {
        $sql = "SELECT COUNT(*) as count FROM problem_posts WHERE category = '$category'";
        $result = $conn->query($sql);
        $categoryStats[$category] = $result->fetch_assoc()['count'];
    }

    // Get total counts
    $totalProblems = array_sum($categoryStats);
    $totalUsersResult = $conn->query("SELECT COUNT(*) as count FROM users");
    $totalUsers = $totalUsersResult->fetch_assoc()['count'];

    // Get active and resolved problems
    $activeProblemsResult = $conn->query("SELECT COUNT(*) as count FROM problem_posts WHERE status = 'active'");
    $activeProblems = $activeProblemsResult->fetch_assoc()['count'];

    $resolvedProblemsResult = $conn->query("SELECT COUNT(*) as count FROM problem_posts WHERE status != 'active'");
    $resolvedProblems = $resolvedProblemsResult->fetch_assoc()['count'];

    // Get average likes
    $avgLikesResult = $conn->query("SELECT AVG(likes_count) as avg_likes FROM problem_posts WHERE likes_count > 0");
    $avgLikes = $avgLikesResult->fetch_assoc()['avg_likes'] ?: 0;

    // Get most active location
    $activeLocationResult = $conn->query("SELECT location_name, COUNT(*) as count FROM problem_posts GROUP BY location_name ORDER BY count DESC LIMIT 1");
    $activeLocation = $activeLocationResult->fetch_assoc()['location_name'] ?: 'N/A';

    // Get all users
    $usersResult = $conn->query("SELECT id, first_name, last_name, email, user_type, created_at, status FROM users WHERE user_type != 'admin' ORDER BY created_at DESC");
    $users = [];
    while ($row = $usersResult->fetch_assoc()) {
        $users[] = $row;
    }
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Aawaz - Statistical Overview</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3 class="water"><?php echo $categoryStats['Water']; ?></h3>
                <p>Water Problems</p>
            </div>
            <div class="stat-card">
                <h3 class="roads"><?php echo $categoryStats['Roads']; ?></h3>
                <p>Roads Problems</p>
            </div>
            <div class="stat-card">
                <h3 class="electricity"><?php echo $categoryStats['Electricity']; ?></h3>
                <p>Electricity Problems</p>
            </div>
            <div class="stat-card">
                <h3 class="infrastructure"><?php echo $categoryStats['Infrastructure']; ?></h3>
                <p>Infrastructure Problems</p>
            </div>
            <div class="stat-card">
                <h3 class="users"><?php echo $totalUsers; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <h3 class="total"><?php echo $totalProblems; ?></h3>
                <p>Total Problems</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Problem Categories Section -->
            <div class="section">
                <h2>Problem Categories</h2>
                <div class="category-buttons">
                    <button class="category-btn" onclick="openModal('Water')">
                        <span>💧 Water Department</span>
                        <span><?php echo $categoryStats['Water']; ?> Issues</span>
                    </button>
                    <button class="category-btn" onclick="openModal('Roads')">
                        <span>🛣️ Roads Department</span>
                        <span><?php echo $categoryStats['Roads']; ?> Issues</span>
                    </button>
                    <button class="category-btn" onclick="openModal('Electricity')">
                        <span>⚡ Electricity Department</span>
                        <span><?php echo $categoryStats['Electricity']; ?> Issues</span>
                    </button>
                    <button class="category-btn" onclick="openModal('Infrastructure')">
                        <span>🏗️ Infrastructure Department</span>
                        <span><?php echo $categoryStats['Infrastructure']; ?> Issues</span>
                    </button>
                </div>
            </div>

            <!-- Quick Stats Section -->
            <div class="section">
                <h2>Quick Statistics</h2>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                        <span>Active Problems:</span>
                        <strong><?php echo $activeProblems; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                        <span>Resolved Problems:</span>
                        <strong><?php echo $resolvedProblems; ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                        <span>Average Likes per Problem:</span>
                        <strong><?php echo number_format($avgLikes, 1); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                        <span>Most Active Location:</span>
                        <strong><?php echo $activeLocation; ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Management Section -->
        <div class="section users-section">
            <h2>User Management (<?php echo $totalUsers; ?> Users)</h2>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span style="background: <?php echo $user['user_type'] === 'admin' ? '#e74c3c' : '#3498db'; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.8rem;">
                                <?php echo $user['user_type']; ?>
                            </span>
                        </td>
                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                        <td>
                            <span style="background: <?php echo $user['status'] === 'active' ? '#2ecc71' : '#e74c3c'; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.8rem;">
                                <?php echo $user['status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php
                             $sqlC = "SELECT * FROM users WHERE id =".$user['id'];
                             $resC = mysqli_query($conn,$sqlC);
                             $fetch = mysqli_fetch_assoc($resC);
                             if($fetch['verified'] == 'no'){
                                echo '<a href="verify.php?id='.$user['id'].'"> <button class="delete-btn">Accept Kyc</button></a>';
                             }
                             
                            ?>
                            <button class="delete-btn" onclick="deleteUser(<?php echo $user['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Problem Details -->
    <div id="problemModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Department Problems</h2>
            <div id="modalContent">
                <!-- Problem details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        // Open modal for category problems
        function openModal(category) {
            const modal = document.getElementById('problemModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');

            modalTitle.textContent = `${category} Department Problems`;
            modalContent.innerHTML = '<p>Loading...</p>';
            modal.style.display = 'block';

            // Fetch problems for this category via AJAX
            fetch('get_problems.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'category=' + encodeURIComponent(category)
            })
            .then(response => response.json())
            .then(data => {
                let content = '';
                
                if (data.problems.length === 0) {
                    content = '<p>No problems reported in this category.</p>';
                } else {
                    data.problems.forEach(problem => {
                        content += `
                            <div class="problem-item">
                                <div class="problem-header">
                                    <h4>${problem.title}</h4>
                                    <span style="background: ${getPriorityColor(problem.priority)}; color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.8rem;">${problem.priority}</span>
                                </div>
                                <p>${problem.description}</p>
                                <div class="problem-stats">
                                    <span>📍 ${problem.location_name}</span>
                                    <span>👁️ ${problem.views_count} views</span>
                                    <span>👍 ${problem.likes_count} likes</span>
                                    <span>💬 ${problem.comments_count} comments</span>
                                    <span>📅 ${problem.created_at}</span>
                                    <span>👤 ${problem.user_name}</span>
                                    <span>🏷️ ${problem.status}</span>
                                </div>
                            </div>
                        `;
                    });
                }
                
                modalContent.innerHTML = content;
            })
            .catch(error => {
                modalContent.innerHTML = '<p>Error loading problems. Please try again.</p>';
                console.error('Error:', error);
            });
        }

        // Close modal
        function closeModal() {
            document.getElementById('problemModal').style.display = 'none';
        }

        // Delete user function
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch('delete_user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'user_id=' + userId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting user: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting user. Please try again.');
                    console.error('Error:', error);
                });
            }
        }

        // Helper function for priority colors
        function getPriorityColor(priority) {
            switch (priority.toLowerCase()) {
                case 'high': return '#e74c3c';
                case 'medium': return '#f39c12';
                case 'low': return '#27ae60';
                default: return '#95a5a6';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('problemModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>