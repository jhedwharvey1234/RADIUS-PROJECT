<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAS Management</title>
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
            <a class="navbar-brand" href="#">NAS Management</a>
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
        <h1>NAS Management</h1>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="<?= site_url('nas/create') ?>" class="btn btn-primary me-2">Add New NAS</a>
                <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Back to Dashboard</a>
            </div>
            <div class="d-flex gap-2">
                <input type="text" id="nasname" class="form-control" placeholder="Search by NAS Name" style="width: 150px;">
                <input type="text" id="shortname" class="form-control" placeholder="Search by Short Name" style="width: 150px;">
                <input type="text" id="ports" class="form-control" placeholder="Search by Ports" style="width: 120px;">
                <input type="text" id="secret" class="form-control" placeholder="Search by Secret" style="width: 150px;">
                <input type="text" id="description" class="form-control" placeholder="Search by Description" style="width: 180px;">
            </div>
        </div>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAS Name</th>
                    <th>Short Name</th>
                    <th>Type</th>
                    <th>Ports</th>
                    <th>Secret</th>
                    <th>Server</th>
                    <th>Community</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="nasTable">
                <?php foreach ($nas as $n): ?>
                    <tr>
                        <td><?= $n['id'] ?></td>
                        <td><?= $n['nasname'] ?></td>
                        <td><?= $n['shortname'] ?></td>
                        <td><?= $n['type'] ?></td>
                        <td><?= $n['ports'] ?></td>
                        <td><?= $n['secret'] ?></td>
                        <td><?= $n['server'] ?></td>
                        <td><?= $n['community'] ?></td>
                        <td><?= $n['description'] ?></td>
                        <td>
                            <a href="<?= site_url('nas/edit/' . $n['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= site_url('nas/delete/' . $n['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nasnameInput = document.getElementById('nasname');
            const shortnameInput = document.getElementById('shortname');
            const portsInput = document.getElementById('ports');
            const secretInput = document.getElementById('secret');
            const descriptionInput = document.getElementById('description');
            const tableBody = document.getElementById('nasTable');

            function fetchResults() {
                const nasname = nasnameInput.value;
                const shortname = shortnameInput.value;
                const ports = portsInput.value;
                const secret = secretInput.value;
                const description = descriptionInput.value;

                fetch(`<?= site_url('nas/search') ?>?nasname=${encodeURIComponent(nasname)}&shortname=${encodeURIComponent(shortname)}&ports=${encodeURIComponent(ports)}&secret=${encodeURIComponent(secret)}&description=${encodeURIComponent(description)}`)
                    .then(res => res.json())
                    .then(data => {
                        tableBody.innerHTML = '';

                        if (data.length === 0) {
                            tableBody.innerHTML = `
                                <tr>
                                    <td colspan="10" class="text-center text-muted">No results found</td>
                                </tr>`;
                            return;
                        }

                        data.forEach(n => {
                            tableBody.innerHTML += `
                                <tr>
                                    <td>${n.id}</td>
                                    <td>${n.nasname}</td>
                                    <td>${n.shortname}</td>
                                    <td>${n.type}</td>
                                    <td>${n.ports}</td>
                                    <td>${n.secret}</td>
                                    <td>${n.server}</td>
                                    <td>${n.community}</td>
                                    <td>${n.description}</td>
                                    <td>
                                        <a href="<?= site_url('nas/edit/') ?>${n.id}" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="<?= site_url('nas/delete/') ?>${n.id}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>`;
                        });
                    });
            }

            nasnameInput.addEventListener('keyup', fetchResults);
            shortnameInput.addEventListener('keyup', fetchResults);
            portsInput.addEventListener('keyup', fetchResults);
            secretInput.addEventListener('keyup', fetchResults);
            descriptionInput.addEventListener('keyup', fetchResults);
        });
    </script>
</body>
</html>