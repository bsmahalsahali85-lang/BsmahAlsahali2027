<div class="page-header">
    <div>
        <h1>Books Catalog</h1>
        <p class="muted">Browse and manage library books.</p>
    </div>
    <?php if (is_logged_in()): ?>
        <a href="<?= e(url('books/create')) ?>" class="btn btn-primary">+ Add New Book</a>
    <?php endif; ?>
</div>

<form action="<?= e(url('books')) ?>" method="GET" class="search-bar">
    <input type="text" name="q" value="<?= e($query ?? '') ?>" placeholder="Search by title, author, or ISBN...">
    <button type="submit" class="btn btn-primary">Search</button>
    <?php if (!empty($query)): ?>
        <a href="<?= e(url('books')) ?>" class="btn btn-outline">Reset</a>
    <?php endif; ?>
</form>

<?php if (empty($books)): ?>
    <div class="card empty-state">
        <p>No books found.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Year</th>
                    <th>Copies</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <a href="<?= e(url('books/' . $book['id'])) ?>" class="link-strong">
                                <?= e($book['title']) ?>
                            </a>
                        </td>
                        <td><?= e($book['author']) ?></td>
                        <td><code><?= e($book['isbn']) ?></code></td>
                        <td><?= e((string) $book['published_year']) ?></td>
                        <td>
                            <span class="pill <?= $book['copies_available'] > 0 ? 'pill-green' : 'pill-red' ?>">
                                <?= e((string) $book['copies_available']) ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="<?= e(url('books/' . $book['id'])) ?>" class="btn btn-outline btn-sm">View</a>
                            <?php if (is_logged_in()): ?>
                                <a href="<?= e(url('books/' . $book['id'] . '/edit')) ?>" class="btn btn-outline btn-sm">Edit</a>
                                <form action="<?= e(url('books/' . $book['id'] . '/delete')) ?>" method="POST" class="inline-form"
                                      onsubmit="return confirm('Delete this book?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
