<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Radusergroup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #f8f9fa; padding: 20px; position: fixed; height: 100%; top: 56px; left: 0; }
        .main-content { margin-left: 250px; margin-top: 56px; padding: 20px; flex: 1; }
        .sidebar a { display: block; padding: 10px; text-decoration: none; color: #333; border-bottom: 1px solid #ddd; }
        .sidebar a:hover { background-color: #e9ecef; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Edit Radusergroup</a>
            <div class="d-flex">
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>
    <div class="sidebar">
        <h5>Navigation</h5>
        <a href="<?= site_url('dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('users') ?>">Manage Users</a>
        <a href="<?= site_url('nas') ?>">Manage NAS</a>
        <a href="<?= site_url('radcheck') ?>">Manage Radcheck</a>
        <a href="<?= site_url('radgroupreply') ?>">Manage Radgroupreply</a>
        <a href="<?= site_url('radusergroup') ?>">Manage Radusergroup</a>
    </div>
    <div class="main-content">
        <h1>Edit Radusergroup</h1>
        <a href="<?= site_url('radusergroup') ?>" class="btn btn-secondary mb-3">Back to Radusergroup</a>
        <?php if (isset($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('radusergroup/update/' . $radusergroup['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" placeholder="AA:BB:CC:DD:EE:FF" value="<?= old('username', $radusergroup['username']) ?>" required>
                <small class="form-text text-muted">Please enter a valid MAC address (e.g., AA:BB:CC:DD:EE:FF or AA-BB-CC-DD-EE-FF)</small>
            </div>
            <div class="mb-3">
                <label for="groupname" class="form-label">Group Name</label>
                <input type="text" class="form-control" id="groupname" name="groupname" value="<?= old('groupname', $radusergroup['groupname']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="priority" class="form-label">Priority</label>
                <input type="number" class="form-control" id="priority" name="priority" value="<?= old('priority', $radusergroup['priority']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Radusergroup</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>