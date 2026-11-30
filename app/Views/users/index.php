<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management | VedicInsight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f7f5f1; font-family:Arial,sans-serif; }
        .main { padding:30px; }
        .panel { background:#fff; border-radius:12px; padding:24px; box-shadow:0 3px 15px #00000008; }
        .brand { color:#9a5b16; font-weight:700; }
        .btn-primary { background:#9a5b16; border-color:#9a5b16; }
        .btn-primary:hover { background:#78440f; border-color:#78440f; }
        .table th { color:#666; font-size:13px; white-space:nowrap; }
        @media(max-width:767px) { .main { padding:15px; } }
    </style>
</head>
<body>

<main class="main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="brand fs-4">VedicInsight</div>
            <h3 class="mt-2 mb-1">User Management</h3>
            <p class="text-muted mb-0">Manage platform users and their access.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
            <a href="<?= site_url('users/create') ?>" class="btn btn-primary">+ Add User</a>
        </div>
    </div>

    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc($message) ?></div>
    <?php endif; ?>

    <?php if ($message = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc($message) ?></div>
    <?php endif; ?>

    <section class="panel">
        <form method="get" action="<?= site_url('users') ?>" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="search" name="q" class="form-control"
                       placeholder="Search name, email, phone or role..."
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Search</button>
                <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>USER</th>
                        <th>EMAIL / PHONE</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                        <th>CREATED</th>
                        <th class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $item): ?>
                        <tr>
                            <td><?= esc($item['id']) ?></td>
                            <td class="fw-semibold"><?= esc($item['name']) ?></td>
                            <td>
                                <div><?= esc($item['email']) ?></div>
                                <small class="text-muted"><?= esc($item['phone'] ?? '') ?></small>
                            </td>
                            <td><?= esc($item['role_name'] ?? 'Unassigned') ?></td>
                            <td>
                                <?php if ($item['status'] === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><small><?= esc($item['created_at'] ?? '-') ?></small></td>
                            <td>
                                <div class="d-flex justify-content-end flex-wrap gap-1">
                                    <a href="<?= site_url('users/edit/' . $item['id']) ?>"
                                       class="btn btn-sm btn-outline-primary">Edit</a>

                                    <form method="post"
                                          action="<?= site_url('users/toggle-status/' . $item['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-warning">
                                            <?= $item['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>

                                    <?php if ((int) $item['id'] !== (int) session()->get('user_id')): ?>
                                        <form method="post"
                                              action="<?= site_url('users/delete/' . $item['id']) ?>"
                                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            No users found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?= $pager->links() ?>
        </div>
    </section>

    <div class="text-center text-muted small mt-4">
        &copy; <?= date('Y') ?> VedicInsight
    </div>
</main>

</body>
</html>