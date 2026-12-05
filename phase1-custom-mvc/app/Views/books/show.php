<div class="page-header">
    <div>
        <a href="<?= e(url('books')) ?>" class="back-link">&larr; Back to Catalog</a>
        <h1><?= e($book['title']) ?></h1>
        <p class="muted">by <?= e($book['author']) ?></p>
    </div>
    <?php if (is_logged_in()): ?>
        <div class="actions">
            <a href="<?= e(url('books/' . $book['id'] . '/edit')) ?>" class="btn btn-primary">Edit Book</a>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <dl class="details-grid">
        <div>
            <dt>ISBN</dt>
            <dd><code><?= e($book['isbn']) ?></code></dd>
        </div>
        <div>
            <dt>Published Year</dt>
            <dd><?= e((string) $book['published_year']) ?></dd>
        </div>
        <div>
            <dt>Copies Available</dt>
            <dd><?= e((string) $book['copies_available']) ?></dd>
        </div>
    </dl>
    <?php if (!empty($book['description'])): ?>
        <h3>Description</h3>
        <p><?= nl2br(e($book['description'])) ?></p>
    <?php endif; ?>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>Borrowing History</h2>
    <?php if (empty($borrowings)): ?>
        <p class="muted">No borrowing records for this book yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Borrower</th>
                    <th>Email</th>
                    <th>Borrowed At</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($borrowings as $borrowing): ?>
                    <tr>
                        <td><?= e($borrowing['borrower_name']) ?></td>
                        <td><?= e($borrowing['borrower_email']) ?></td>
                        <td><?= e($borrowing['borrowed_at']) ?></td>
                        <td><?= e($borrowing['due_date']) ?></td>
                        <td>
                            <span class="pill <?= $borrowing['status'] === 'returned' ? 'pill-green' : 'pill-amber' ?>">
                                <?= e(ucfirst($borrowing['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
