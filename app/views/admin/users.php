<section class="users-list">
    <div class="users-header">
        <h2>All Users</h2>
        <a href="/admin/users/create" class="btn btn-primary">Add User</a>
    </div>
    
    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6" class="text-center">No users found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['id']) ?></td>
                        <td><?= e($user['name']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td>
                            <span class="badge badge-<?= e($user['role']) ?>">
                                <?= e(ucfirst($user['role'])) ?>
                            </span>
                        </td>
                        <td><?= e(date('M d, Y', strtotime($user['created_at']))) ?></td>
                        <td>
                            <a href="/admin/users/<?= e($user['id']) ?>/edit" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="/admin/users/<?= e($user['id']) ?>/delete" 
                               class="btn btn-sm btn-danger" 
                               data-confirm="Delete this user?">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<style>
.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.users-table {
    width: 100%;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.users-table th,
.users-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid var(--border);
}

.users-table th {
    background: var(--light);
    font-weight: 600;
    color: var(--secondary);
}

.users-table tr:hover {
    background: var(--light);
}

.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.badge-admin {
    background: #dbeafe;
    color: #1e40af;
}

.badge-user {
    background: #e0e7ff;
    color: #3730a3;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

.btn-danger {
    background: var(--danger);
    color: white;
}

.text-center {
    text-align: center;
}
</style>
