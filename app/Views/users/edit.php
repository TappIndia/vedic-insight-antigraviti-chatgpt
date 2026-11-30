<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit User | VedicInsight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f7f5f1; font-family:Arial,sans-serif; }
        .panel { background:#fff; border-radius:12px; padding:30px; max-width:800px; margin:35px auto; box-shadow:0 3px 15px #00000008; }
        .brand { color:#9a5b16; font-weight:700; }
        .btn-primary { background:#9a5b16; border-color:#9a5b16; }
        .btn-primary:hover { background:#78440f; border-color:#78440f; }
    </style>
</head>
<body>

<div class="container">
    <section class="panel">
        <div class="brand fs-4">VedicInsight</div>
        <h3 class="mt-3">Edit User</h3>
        <p class="text-muted">Update account details and access.</p>

        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc($message) ?></div>
        <?php endif; ?>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('users/update/' . $user['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="<?= esc(old('name', $user['name'])) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= esc(old('email', $user['email'])) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= esc(old('phone', $user['phone'] ?? '')) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Role *</label>
                    <select name="role_id" class="form-select" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= esc($role['id']) ?>"
                                <?= old('role_id', $user['role_id']) == $role['id'] ? 'selected' : '' ?>>
                                <?= esc($role['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control"
                           minlength="8" autocomplete="new-password">
                    <small class="text-muted">Leave blank to keep the current password.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Account Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="active" <?= old('status', $user['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= old('status', $user['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
</div>

</body>
</html>