<div class="au-desk-stack">
  <div class="au-desk-toolbar" data-reveal>
    <span class="au-desk-chip"><?= count($all_reviews) ?> notes</span>
    <span class="au-desk-chip"><?= count(array_filter($all_reviews, static fn ($review) => $review['status'] === 'approved')) ?> approved</span>
  </div>

  <div class="au-admin-table-wrap" data-reveal><table class="au-admin-table"><thead><tr><th>Client</th><th>Piece</th><th>Rating</th><th>Note</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($all_reviews as $review): ?>
      <tr>
        <td><?= e($review['name']) ?></td><td><?= e($review['product_name']) ?></td><td><span class="au-desk-rating"><?= str_repeat('★', (int) $review['rating']) ?><i><?= str_repeat('★', 5 - (int) $review['rating']) ?></i></span></td><td><?= e($review['body']) ?></td>
        <td><span class="au-admin-status is-<?= $review['status'] === 'approved' ? 'active' : 'draft' ?>"><?= e(ucfirst($review['status'])) ?></span></td>
        <td><form method="post" action="<?= e(page_url('admin', ['tab' => 'reviews'])) ?>" class="au-admin-inline"><?= csrf_field() ?><input type="hidden" name="action" value="admin-review-status"><input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>"><select name="status"><option value="approved" <?= $review['status'] === 'approved' ? 'selected' : '' ?>>Approved</option><option value="hidden" <?= $review['status'] === 'hidden' ? 'selected' : '' ?>>Hidden</option></select><button class="au-button au-button--small" type="submit">Save</button></form></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$all_reviews): ?><tr><td colspan="6" class="au-admin-empty">No client notes yet.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
