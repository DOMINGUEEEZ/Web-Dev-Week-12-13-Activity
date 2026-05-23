<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; color: #333; margin: 40px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #007bff; }
        .btn { display: inline-block; padding: 10px 15px; color: white; background: #28a745; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .btn:hover { background: #218838; }
        .success-msg { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        .avatar-img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
        .pagination { display: flex; list-style: none; padding: 0; }
        .pagination li { margin-right: 5px; }
        .pagination a { padding: 8px 12px; border: 1px solid #007bff; color: #007bff; text-decoration: none; border-radius: 4px; }
        .pagination .active a { background: #007bff; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>User Directory</h2>
    
    <?php if (session()->has('success')): ?>
        <div class="success-msg"><?= session('success') ?></div>
    <?php endif ?>

    <a href="/users/create" class="btn">+ Add New User</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Avatar</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['id']) ?></td>
                    <td><img src="<?= base_url(esc($user['avatar'])) ?>" class="avatar-img" alt="Avatar"></td>
                    <td><strong><?= esc($user['name']) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" style="text-align: center;">No users found. Please add one!</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?= $pager->links() ?>
    </div>
</div>

</body>
</html>