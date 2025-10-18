<?php
include 'config.php';

$user = null;
$posts = [];

if (isset($_GET['ID'])) {
    $id = $_GET['ID'];
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
        }
        $stmt->close();
    }

    $posts_sql = "SELECT content FROM posts WHERE user_id = ?";
    $posts_stmt = $conn->prepare($posts_sql);
    if ($posts_stmt) {
        $posts_stmt->bind_param("i", $id);
        $posts_stmt->execute();
        $posts_result = $posts_stmt->get_result();
        while ($post = $posts_result->fetch_assoc()) {
            $posts[] = $post['content'];
        }
        $posts_stmt->close();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssi", $first_name, $last_name, $email, $phone, $id);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: profile.php?id=" . $id);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: #f4f4f4;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px 0;
        }
        .profile-container {
            width: 100%;
            max-width: 900px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ccc;
            margin-bottom: 15px;
        }
        .profile-header h1 {
            font-size: 2em;
            color: #333;
            margin-bottom: 10px;
        }
        .profile-header p {
            font-size: 1em;
            color: #666;
            margin: 5px 0;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            border: none;
            border-radius: 50%;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        .posts-section {
            margin-top: 30px;
        }
        #postFilter {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 50%;
            outline: none;
            box-sizing: border-box;
        }
        #postsList {
            margin-top: 15px;
        }
        .post {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 50%;
            color: #333;
            border: 1px solid #ddd;
        }
        .edit-form {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            display: none;
            border: 1px solid #ddd;
        }
        .edit-form label {
            display: block;
            margin: 10px 0;
            color: #333;
        }
        .edit-form input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 50%;
            box-sizing: border-box;
            outline: none;
        }
        .edit-form button {
            margin-right: 10px;
            padding: 10px 20px;
            background: #007bff;
            border: none;
            border-radius: 50%;
            color: #fff;
            cursor: pointer;
        }
        .edit-form button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <?php if ($user): ?>
            <div class="profile-header">
                <img src="data:image/jpeg;base64,<?php echo htmlspecialchars($user['image']); ?>" alt="Profile Picture" class="profile-pic">
                <h1><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h1>
                <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
                <button onclick="showEditForm()">Edit</button>
            </div>
            <div class="posts-section">
                <input type="text" id="postFilter" placeholder="Filter posts..." onkeyup="filterPosts()">
                <div id="postsList">
                    <?php foreach ($posts as $post): ?>
                        <div class="post"><?php echo htmlspecialchars($post); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div id="editForm" class="edit-form">
                <h2>Edit Profile</h2>
                <form method="post" action="">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                    <label>First Name: <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>"></label>
                    <label>Last Name: <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>"></label>
                    <label>Email: <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"></label>
                    <label>Phone: <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>"></label>
                    <button type="submit">Save</button>
                    <button type="button" onclick="hideEditForm()">Cancel</button>
                </form>
            </div>
        <?php else: ?>
            <p>User not found. Please check the ID and try again.</p>
        <?php endif; ?>
    </div>
    <script>
        function showEditForm() {
            document.getElementById('editForm').style.display = 'block';
        }

        function hideEditForm() {
            document.getElementById('editForm').style.display = 'none';
        }

        function filterPosts() {
            let input = document.getElementById('postFilter').value.toLowerCase();
            let posts = document.getElementsByClassName('post');
            for (let i = 0; i < posts.length; i++) {
                let text = posts[i].textContent.toLowerCase();
                posts[i].style.display = text.includes(input) ? '' : 'none';
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>