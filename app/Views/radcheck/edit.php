<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Radcheck</title>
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
            <a class="navbar-brand" href="#">Edit Radcheck</a>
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
        <h1>Edit Radcheck</h1>
        <a href="<?= site_url('radcheck') ?>" class="btn btn-secondary mb-3">Back to Radcheck</a>
        <?php if (isset($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('radcheck/update/' . $radcheck['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?= old('username', $radcheck['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="attribute" class="form-label">Attribute</label>
                <input type="text" class="form-control" id="attribute" name="attribute" value="<?= old('attribute', $radcheck['attribute']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="op" class="form-label">Operator</label>
                <select class="form-control" id="op" name="op" required>
                    <option value="==" <?= old('op', $radcheck['op']) == '==' ? 'selected' : '' ?>>== (Equal)</option>
                    <option value=":=" <?= old('op', $radcheck['op']) == ':=' ? 'selected' : '' ?>>:= (Assign)</option>
                    <option value="+=" <?= old('op', $radcheck['op']) == '+=' ? 'selected' : '' ?>>+= (Add)</option>
                    <option value="!=" <?= old('op', $radcheck['op']) == '!=' ? 'selected' : '' ?>>!= (Not Equal)</option>
                    <option value=">" <?= old('op', $radcheck['op']) == '>' ? 'selected' : '' ?>>> (Greater Than)</option>
                    <option value="<" <?= old('op', $radcheck['op']) == '<' ? 'selected' : '' ?>><< (Less Than)</option>
                    <option value="=~" <?= old('op', $radcheck['op']) == '=~' ? 'selected' : '' ?>>
=~ (Regex Match)</option>
                    <option value="!~" <?= old('op', $radcheck['op']) == '!~' ? 'selected' : '' ?>>!~ (Regex Not Match)</option>
                    <option value="=*" <?= old('op', $radcheck['op']) == '=*' ? 'selected' : '' ?>>
=* (Pattern Match)</option>
                    <option value="!*" <?= old('op', $radcheck['op']) == '!*' ? 'selected' : '' ?>>!* (Pattern Not Match)</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="value" class="form-label">Value</label>
                <input type="text" class="form-control" id="value" name="value" value="<?= old('value', $radcheck['value']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Radcheck</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>