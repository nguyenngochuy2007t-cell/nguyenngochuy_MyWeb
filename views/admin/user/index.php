<?php
/** @var User[] $users */
?>
<h2>Quản lý người dùng</h2>
<p>Số lượng người dùng: <?= count($users) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Username</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user->id ?></td>
            <td><?= htmlspecialchars($user->fullname) ?></td>
            <td><?= htmlspecialchars($user->username) ?></td>
            <td><?= htmlspecialchars($user->email) ?></td>
            <td><?= htmlspecialchars($user->role) ?></td>
            <td><?= $user->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
