<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Profile</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 40px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 35px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #007bff; margin-top: 0; border-bottom: 2px solid #007bff; padding-bottom: 12px; font-size: 24px; margin-bottom: 25px; }
        .form-group { margin-bottom: 22px; }
        label { font-weight: 600; display: block; margin-bottom: 8px; color: #495057; }
        input[type="text"] { width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 5px; box-sizing: border-box; font-size: 14px; transition: border-color 0.15s; }
        input[type="text"]:focus { border-color: #80bdff; outline: 0; }
        input[type="file"] { width: 100%; padding: 10px; background: #f8f9fa; border: 1px dashed #ced4da; border-radius: 5px; box-sizing: border-box; cursor: pointer; }
        .btn-submit { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background 0.2s; }
        .btn-submit:hover { background: #0056b3; }
        .btn-back { display: inline-block; margin-top: 20px; color: #6c757d; text-decoration: none; font-size: 14px; font-weight: 500; }
        .btn-back:hover { color: #343a40; text-decoration: underline; }
        .error-list { background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 5px; list-style-type: square; margin-bottom: 25px; border-left: 5px solid #dc3545; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Create New Profile</h2>

    <?php if (session()->has('errors')): ?>
        <ul class="error-list">
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>

    <form action="/users/store" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?= set_value('name') ?>" placeholder="e.g. John Doe">
        </div>

        <div class="form-group">
            <label for="avatar">Profile Picture (PNG, JPG, JPEG)</label>
            <input type="file" id="avatar" name="avatar">
        </div>

        <button type="submit" class="btn-submit">Save Profile</button>
    </form>
    
    <a href="/users" class="btn-back">&larr; Return to User Directory</a>
</div>

</body>
</html>