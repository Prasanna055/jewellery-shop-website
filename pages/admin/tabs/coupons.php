<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_coupons) ?> codes</span>
    <span class="au-desk-chip"><?= count(array_filter($all_coupons, static fn ($coupon) => (int) $coupon['active'] === 1)) ?> running</span>
  </div>

  <div class="au-admin-panel" data-reveal>
    <div class="au-admin-panel__head"><div><span class="au-eyebrow">Offers</span><h3>Create or edit a coupon</h3></div></div>
    <form class="au-admin-form" method="post" action="<?= e(page_url('admin', ['tab' => 'coupons'])) ?>">
      <?= csrf_field() ?><input type="hidden" name="action" value="admin-save-coupon">
      <label>Code<input name="code" required maxlength="40"></label>
      <label>Type<select name="type"><option value="percent">Percent</option><option value="fixed">Fixed amount</option></select></label>
      <label>Value<input name="value" type="number" min="0.01" step="0.01" required></label>
      <label>Minimum spend<input name="min_spend" type="number" min="0" step="1" value="0"></label>
      <label>Expires on<input name="expires_at" type="date"></label>
      <label class="is-check"><input name="active" type="checkbox" checked><span>Active</span></label>
      <div class="au-admin-form__actions"><button class="au-button" type="submit">Save coupon</button></div>
    </form>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Minimum</th><th>Expires</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($all_coupons as $coupon): ?>
      <tr><td><?= e($coupon['code']) ?></td><td><?= e(ucfirst($coupon['type'])) ?></td><td><?= e($coupon['value']) ?><?= $coupon['type'] === 'percent' ? '%' : '' ?></td><td><?= e(money($coupon['min_spend'])) ?></td><td><?= e($coupon['expires_at'] ?: 'Never') ?></td><td><span class="au-admin-status is-<?= $coupon['active'] ? 'active' : 'draft' ?>"><?= $coupon['active'] ? 'Active' : 'Inactive' ?></span></td></tr>
    <?php endforeach; ?>
    <?php if (!$all_coupons): ?><tr><td colspan="6" class="au-admin-empty">No coupon codes yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
