<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_orders) ?> orders</span>
    <span class="au-desk-chip"><?= e(money($stats['revenue'])) ?> recorded</span>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>Order</th><th>Client</th><th>Total</th><th>Placed</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($all_orders as $order): ?>
      <tr>
        <td><?= e($order['order_number']) ?></td><td><?= e($order['customer_name']) ?></td><td><?= e(money($order['total'])) ?></td><td><?= e(date('d M Y', strtotime($order['created_at']))) ?></td>
        <td><form method="post" action="<?= e(page_url('admin', ['tab' => 'orders'])) ?>" class="au-admin-inline"><?= csrf_field() ?><input type="hidden" name="action" value="admin-order-status"><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><select name="status"><?php foreach (['placed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'] as $status): ?><option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select><button class="au-button au-button--small" type="submit">Save</button></form></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$all_orders): ?><tr><td colspan="5" class="au-admin-empty">No orders recorded yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
