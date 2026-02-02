<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radgroupreply Management</title>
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
            <a class="navbar-brand" href="#">Radgroupreply Management</a>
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
        <h1>Radgroupreply Management</h1>
        <a href="<?= site_url('radgroupreply/create') ?>" class="btn btn-primary mb-3">Add New Radgroupreply</a>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Group Name</th>
                    <th>Attribute</th>
                    <th>Operator</th>
                    <th>Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($radgroupreply as $rgr): ?>
                    <tr>
                        <td><?= $rgr['id'] ?></td>
                        <td><?= $rgr['groupname'] ?></td>
                        <td><?= $rgr['attribute'] ?></td>
                        <td><?= $rgr['op'] ?></td>
                        <td><?= $rgr['value'] ?></td>
                        <td>
                            <a href="<?= site_url('radgroupreply/edit/' . $rgr['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= site_url('radgroupreply/delete/' . $rgr['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>