<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_categories) ?> categories</span>
    <span class="au-desk-chip"><?= count($category_mix) ?> live in the vitrine</span>
  </div>

  <div class="au-admin-panel" data-reveal>
    <div class="au-admin-panel__head"><div><span class="au-eyebrow">Vitrine</span><h3>Add or edit a category</h3></div></div>
    <form class="au-admin-form" method="post" action="<?= e(page_url('admin', ['tab' => 'categories'])) ?>">
      <?= csrf_field() ?><input type="hidden" name="action" value="admin-save-category">
      <label>Name<input name="name" required maxlength="80"></label>
      <label>Image filename<input name="image" placeholder="diamond-cat-rings.jpg"></label>
      <label>Sort order<input name="sort_order" type="number" min="0" value="0"></label>
      <div class="au-admin-form__actions"><button class="au-button" type="submit">Save category</button></div>
    </form>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>Name</th><th>Image</th><th>Sort</th><th>Products</th></tr></thead><tbody>
    <?php foreach ($all_categories as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['image']) ?></td><td><?= (int) $item['sort_order'] ?></td><td><span class="au-desk-pill<?= (int) $item['product_count'] === 0 ? ' is-out' : '' ?>"><?= (int) $item['product_count'] ?></span></td></tr><?php endforeach; ?>
    <?php if (!$all_categories): ?><tr><td colspan="4" class="au-admin-empty">No categories recorded yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
