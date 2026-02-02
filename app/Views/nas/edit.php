<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit NAS</title>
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
            <a class="navbar-brand" href="#">Edit NAS</a>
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
        <h1>Edit NAS</h1>
        <a href="<?= site_url('nas') ?>" class="btn btn-secondary mb-3">Back to NAS</a>
        <?php if (isset($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('nas/update/' . $nas['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nasname" class="form-label">NAS Name (IP Address)</label>
                <input type="text" class="form-control" id="nasname" name="nasname" pattern="^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$" placeholder="192.168.1.1" value="<?= old('nasname', $nas['nasname']) ?>" required>
                <small class="form-text text-muted">Please enter a valid IPv4 address (e.g., 192.168.1.1)</small>
            </div>
            <div class="mb-3">
                <label for="shortname" class="form-label">Short Name</label>
                <input type="text" class="form-control" id="shortname" name="shortname" value="<?= old('shortname', $nas['shortname']) ?>">
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" class="form-control" id="type" name="type" value="<?= old('type', $nas['type']) ?>">
            </div>
            <div class="mb-3">
                <label for="ports" class="form-label">Ports</label>
                <input type="number" class="form-control" id="ports" name="ports" value="<?= old('ports', $nas['ports']) ?>">
            </div>
            <div class="mb-3">
                <label for="secret" class="form-label">Secret</label>
                <input type="text" class="form-control" id="secret" name="secret" value="<?= old('secret', $nas['secret']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="server" class="form-label">Server</label>
                <input type="text" class="form-control" id="server" name="server" value="<?= old('server', $nas['server']) ?>">
            </div>
            <div class="mb-3">
                <label for="community" class="form-label">Community</label>
                <input type="text" class="form-control" id="community" name="community" value="<?= old('community', $nas['community']) ?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" name="description" value="<?= old('description', $nas['description']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update NAS</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>