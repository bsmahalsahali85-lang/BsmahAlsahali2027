<div class="page-header">
    <div>
        <a href="<?= e(url('books')) ?>" class="back-link">&larr; Back to Catalog</a>
        <h1>Edit Book</h1>
    </div>
</div>

<div class="card">
    <form action="<?= e(url('books/' . $book['id'] . '/update')) ?>" method="POST" class="form">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="<?= e(old('title', $book['title'])) ?>" required>
            <?php if (!empty($errors['title'])): ?><span class="field-error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" id="author" name="author" value="<?= e(old('author', $book['author'])) ?>" required>
            <?php if (!empty($errors['author'])): ?><span class="field-error"><?= e($errors['author']) ?></span><?php endif; ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" id="isbn" name="isbn" value="<?= e(old('isbn', $book['isbn'])) ?>" required>
                <?php if (!empty($errors['isbn'])): ?><span class="field-error"><?= e($errors['isbn']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="published_year">Published Year *</label>
                <input type="number" id="published_year" name="published_year" value="<?= e(old('published_year', (string) $book['published_year'])) ?>" required>
                <?php if (!empty($errors['published_year'])): ?><span class="field-error"><?= e($errors['published_year']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="copies_available">Copies Available *</label>
                <input type="number" id="copies_available" name="copies_available" value="<?= e(old('copies_available', (string) $book['copies_available'])) ?>" min="0" required>
                <?php if (!empty($errors['copies_available'])): ?><span class="field-error"><?= e($errors['copies_available']) ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= e(old('description', (string) ($book['description'] ?? ''))) ?></textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="<?= e(url('books')) ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
