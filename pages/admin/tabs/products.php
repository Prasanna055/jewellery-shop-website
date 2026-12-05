<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_products) ?> records</span>
    <span class="au-desk-chip"><?= $stats['products'] ?> active</span>
    <span class="au-desk-chip"><?= max(0, $stats['catalogue'] - $stats['products']) ?> draft</span>
  </div>

  <div class="au-admin-panel" data-reveal>
    <div class="au-admin-panel__head"><div><span class="au-eyebrow">Catalogue</span><h3>Add or edit a piece</h3></div><a class="au-text-link" href="<?= e(page_url('shop')) ?>">View shop ↗</a></div>
    <form class="au-admin-form" method="post" action="<?= e(page_url('admin', ['tab' => 'products'])) ?>">
      <?= csrf_field() ?><input type="hidden" name="action" value="admin-save-product">
      <label>SKU<input name="sku" required maxlength="80" placeholder="p-new-piece"></label>
      <label>Name<input name="name" required maxlength="180"></label>
      <label>Category<input name="category" required maxlength="80" placeholder="Rings"></label>
      <label>Collection<input name="collection_name"></label>
      <label>Price (₹)<input type="number" min="0" step="1" name="price" required></label>
      <label>MRP (₹)<input type="number" min="0" step="1" name="mrp"></label>
      <label>Stock<input type="number" min="0" step="1" name="stock" required value="1"></label>
      <label>Badge<input name="badge" placeholder="New"></label>
      <label>Image filename<input name="image" placeholder="diamond-halo-engagement-ring.jpg"></label>
      <label class="is-wide">Materials<input name="meta"></label>
      <label class="is-wide">Description<textarea name="description" rows="3"></textarea></label>
      <div class="au-admin-form__actions"><button class="au-button" type="submit">Save product</button></div>
    </form>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>SKU</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Visibility</th></tr></thead><tbody>
    <?php foreach ($all_products as $item): ?>
      <tr>
        <td><?= e($item['sku']) ?></td><td><?= e($item['name']) ?></td><td><?= e($item['category']) ?></td><td><?= e(money($item['price'])) ?></td><td><span class="au-desk-pill<?= (int) $item['stock'] === 0 ? ' is-out' : ((int) $item['stock'] < 2 ? ' is-low' : '') ?>"><?= (int) $item['stock'] ?></span></td>
        <td><form method="post" action="<?= e(page_url('admin', ['tab' => 'products'])) ?>" class="au-admin-inline"><?= csrf_field() ?><input type="hidden" name="action" value="admin-product-status"><input type="hidden" name="sku" value="<?= e($item['sku']) ?>"><select name="status"><option value="active" <?= $item['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="draft" <?= $item['status'] === 'draft' ? 'selected' : '' ?>>Draft</option></select><button class="au-button au-button--small" type="submit">Save</button></form></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$all_products): ?><tr><td colspan="6" class="au-admin-empty">No pieces recorded yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
