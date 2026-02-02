<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Radgroupreply</title>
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
            <a class="navbar-brand" href="#">Edit Radgroupreply</a>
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
        <h1>Edit Radgroupreply</h1>
        <a href="<?= site_url('radgroupreply') ?>" class="btn btn-secondary mb-3">Back to Radgroupreply</a>
        <?php if (isset($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('radgroupreply/update/' . $radgroupreply['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="groupname" class="form-label">Group Name</label>
                <input type="text" class="form-control" id="groupname" name="groupname" value="<?= old('groupname', $radgroupreply['groupname']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="attribute" class="form-label">Attribute</label>
                <select class="form-control" id="attribute" name="attribute" required>
                    <option value="">-- Select Attribute --</option>
                    <option value="Tunnel-Type" <?= old('attribute', $radgroupreply['attribute']) == 'Tunnel-Type' ? 'selected' : '' ?>>Tunnel-Type</option>
                    <option value="Tunnel-Medium-Type" <?= old('attribute', $radgroupreply['attribute']) == 'Tunnel-Medium-Type' ? 'selected' : '' ?>>Tunnel-Medium-Type</option>
                    <option value="Tunnel-Private-Group-Id" <?= old('attribute', $radgroupreply['attribute']) == 'Tunnel-Private-Group-Id' ? 'selected' : '' ?>>Tunnel-Private-Group-Id</option>
                    <option value="Session-Timeout" <?= old('attribute', $radgroupreply['attribute']) == 'Session-Timeout' ? 'selected' : '' ?>>Session-Timeout</option>
                    <option value="Idle-Timeout" <?= old('attribute', $radgroupreply['attribute']) == 'Idle-Timeout' ? 'selected' : '' ?>>Idle-Timeout</option>
                    <option value="Service-Type" <?= old('attribute', $radgroupreply['attribute']) == 'Service-Type' ? 'selected' : '' ?>>Service-Type</option>
                    <option value="Framed-Protocol" <?= old('attribute', $radgroupreply['attribute']) == 'Framed-Protocol' ? 'selected' : '' ?>>Framed-Protocol</option>
                    <option value="Framed-Compression" <?= old('attribute', $radgroupreply['attribute']) == 'Framed-Compression' ? 'selected' : '' ?>>Framed-Compression</option>
                    <option value="Framed-IP-Address" <?= old('attribute', $radgroupreply['attribute']) == 'Framed-IP-Address' ? 'selected' : '' ?>>Framed-IP-Address</option>
                    <option value="Framed-IP-Netmask" <?= old('attribute', $radgroupreply['attribute']) == 'Framed-IP-Netmask' ? 'selected' : '' ?>>Framed-IP-Netmask</option>
                    <option value="Framed-MTU" <?= old('attribute', $radgroupreply['attribute']) == 'Framed-MTU' ? 'selected' : '' ?>>Framed-MTU</option>
                    <option value="Acct-Interim-Interval" <?= old('attribute', $radgroupreply['attribute']) == 'Acct-Interim-Interval' ? 'selected' : '' ?>>Acct-Interim-Interval</option>
                    <option value="Class" <?= old('attribute', $radgroupreply['attribute']) == 'Class' ? 'selected' : '' ?>>Class</option>
                    <option value="Filter-ID" <?= old('attribute', $radgroupreply['attribute']) == 'Filter-ID' ? 'selected' : '' ?>>Filter-ID</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="op" class="form-label">Operator</label>
                <select class="form-control" id="op" name="op" required>
                    <option value="=" <?= old('op', $radgroupreply['op']) == '=' ? 'selected' : '' ?>>=</option>
                    <option value="==" <?= old('op', $radgroupreply['op']) == '==' ? 'selected' : '' ?>>==</option>
                    <option value=":=" <?= old('op', $radgroupreply['op']) == ':=' ? 'selected' : '' ?>>:=</option>
                    <option value="+=" <?= old('op', $radgroupreply['op']) == '+=' ? 'selected' : '' ?>>+=</option>
                    <option value="!=" <?= old('op', $radgroupreply['op']) == '!=' ? 'selected' : '' ?>>!=</option>
                    <option value=">" <?= old('op', $radgroupreply['op']) == '>' ? 'selected' : '' ?>>>></option>
                    <option value="<" <?= old('op', $radgroupreply['op']) == '<' ? 'selected' : '' ?>>&lt;</option>
                    <option value="=~" <?= old('op', $radgroupreply['op']) == '=~' ? 'selected' : '' ?>>=~</option>
                    <option value="!~" <?= old('op', $radgroupreply['op']) == '!~' ? 'selected' : '' ?>>!~</option>
                    <option value="=*" <?= old('op', $radgroupreply['op']) == '=*' ? 'selected' : '' ?>>=*</option>
                    <option value="!*" <?= old('op', $radgroupreply['op']) == '!*' ? 'selected' : '' ?>>!*</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="value" class="form-label">Value</label>
                <input type="text" class="form-control" id="value" name="value" value="<?= old('value', $radgroupreply['value']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Radgroupreply</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>