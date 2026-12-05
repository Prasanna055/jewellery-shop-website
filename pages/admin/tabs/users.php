<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_users) ?> clients</span>
    <span class="au-desk-chip"><?= count(array_filter($all_users, static fn ($client) => (int) $client['is_active'] === 1)) ?> active</span>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>Client</th><th>Email</th><th>Phone</th><th>Joined</th><th>Account</th><th></th></tr></thead><tbody>
    <?php foreach ($all_users as $client): ?>
      <tr>
        <td><?= e($client['name']) ?></td><td><?= e($client['email']) ?></td><td><?= e($client['phone']) ?></td><td><?= e(date('d M Y', strtotime($client['created_at']))) ?></td>
        <td><span class="au-admin-status is-<?= $client['is_active'] ? 'active' : 'draft' ?>"><?= $client['is_active'] ? 'Active' : 'Disabled' ?></span></td>
        <td><form method="post" action="<?= e(page_url('admin', ['tab' => 'users'])) ?>" class="au-admin-inline"><?= csrf_field() ?><input type="hidden" name="action" value="admin-toggle-user"><input type="hidden" name="user_id" value="<?= (int) $client['id'] ?>"><button class="au-button au-button--small" type="submit"><?= $client['is_active'] ? 'Disable' : 'Enable' ?></button></form></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$all_users): ?><tr><td colspan="6" class="au-admin-empty">No client accounts yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
