<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radusergroup Management</title>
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
            <a class="navbar-brand" href="#">Radusergroup Management</a>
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
        <h1>Radusergroup Management</h1>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="<?= site_url('radusergroup/create') ?>" class="btn btn-primary me-2">Add New Radusergroup</a>
                <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Back to Dashboard</a>
            </div>
            <div class="d-flex gap-2">
                <input type="text" id="username" class="form-control" placeholder="Search by Username" style="width: 200px;">
                <input type="text" id="groupname" class="form-control" placeholder="Search by Group Name" style="width: 200px;">
            </div>
        </div>
        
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
                    <th>Username</th>
                    <th>Group Name</th>
                    <th>Priority</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="radusergroupTable">
    <?php foreach ($radusergroup as $rug): ?>
        <tr>
            <td><?= $rug['id'] ?></td>
            <td><?= $rug['username'] ?></td>
            <td><?= $rug['groupname'] ?></td>
            <td><?= $rug['priority'] ?></td>
            <td>
                <a href="<?= site_url('radusergroup/edit/' . $rug['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="<?= site_url('radusergroup/delete/' . $rug['id']) ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const usernameInput  = document.getElementById('username');
    const groupnameInput = document.getElementById('groupname');
    const tableBody      = document.getElementById('radusergroupTable');

    function fetchResults() {
        const username  = usernameInput.value;
        const groupname = groupnameInput.value;

        fetch(`<?= site_url('radusergroup/search') ?>?username=${encodeURIComponent(username)}&groupname=${encodeURIComponent(groupname)}`)
            .then(res => res.json())
            .then(data => {
                tableBody.innerHTML = '';

                if (data.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center text-muted">No results found</td>
                        </tr>`;
                    return;
                }

                data.forEach(rug => {
                    tableBody.innerHTML += `
                        <tr>
                            <td>${rug.id}</td>
                            <td>${rug.username}</td>
                            <td>${rug.groupname}</td>
                            <td>${rug.priority}</td>
                            <td>
                                <a href="<?= site_url('radusergroup/edit/') ?>${rug.id}" class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= site_url('radusergroup/delete/') ?>${rug.id}" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>`;
                });
            });
    }

    usernameInput.addEventListener('keyup', fetchResults);
    groupnameInput.addEventListener('keyup', fetchResults);

});
</script>

</html>