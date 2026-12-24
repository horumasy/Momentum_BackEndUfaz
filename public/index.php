<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$filters = [
    'search' => trim($_GET['search'] ?? ''),
    'categoryID' => $_GET['categoryID'] ?? '',
    'priorityID' => $_GET['priorityID'] ?? '',
    'statusID' => $_GET['statusID'] ?? '',
    'tagID' => $_GET['tagID'] ?? '',
    'dateFrom' => $_GET['dateFrom'] ?? '',
    'dateTo' => $_GET['dateTo'] ?? '',
    'sortBy' => $_GET['sortBy'] ?? 'dueDate',
    'sortDir' => $_GET['sortDir'] ?? 'ASC',
    'archived' => !empty($_GET['archived']) ? 1 : 0
];

$taskList = $tasks->findFiltered($filters);
$categories = $lookups->categories();
$priorities = $lookups->priorities();
$statuses = $lookups->statuses();
$tags = $lookups->tags();
$counts = $tasks->counts();
$metrics = $tasks->dashboardMetrics();
$streak = $tasks->streakStats();

$pageTitle = $filters['archived'] ? 'Archive' : 'Dashboard';

require __DIR__ . '/_header.php';
?>

<?php if ($filters['archived']): ?>
    <section class="archive-intro">
        <h1>Archive</h1>
        <p>Tasks you have put aside are kept here. Restore a task whenever you want to work on it again.</p>
    </section>
<?php endif; ?>

<?php if (!$filters['archived']): ?>
    <section class="streak-banner glass-panel">
        <div class="streak-flame">✦</div>

        <div class="streak-copy">
            <span class="eyebrow">YOUR DAILY RHYTHM</span>

            <h2>
                <?= (int) $streak['current'] ?>
                day<?= ((int) $streak['current'] === 1 ? '' : 's') ?>
                <span>in a row</span>
            </h2>

            <p>
                <?php if ($streak['completedToday']): ?>
                    You’ve completed a task today. Your streak is safe — keep it going!
                <?php else: ?>
                    Complete at least one task today to
                    <?= ((int) $streak['current'] > 0 ? 'keep your streak alive' : 'start your first streak') ?>.
                <?php endif; ?>
            </p>
        </div>

        <div class="streak-best">
            <small>BEST STREAK</small>
            <b><?= (int) $streak['best'] ?> <span>days</span></b>
        </div>
    </section>

    <section class="metric-grid">
        <article class="metric-card">
            <span>Total active tasks</span>
            <strong><?= (int) ($metrics['total'] ?? 0) ?></strong>
            <small>Across all categories</small>
        </article>

        <article class="metric-card">
            <span>Completed</span>
            <strong><?= (int) ($metrics['completed'] ?? 0) ?></strong>
            <small>Tasks finished</small>
        </article>

        <article class="metric-card warning-card">
            <span>Overdue</span>
            <strong><?= (int) ($metrics['overdue'] ?? 0) ?></strong>
            <small>Need your attention</small>
        </article>

        <article class="metric-card">
            <span>Due in 7 days</span>
            <strong><?= (int) ($metrics['upcoming'] ?? 0) ?></strong>
            <small>Coming up soon</small>
        </article>
    </section>

    <section class="panel status-panel">
        <div class="panel-heading">
            <h2>Tasks by status</h2>
            <a href="analytics.php" class="text-link">View analytics</a>
        </div>

        <div class="status-grid">
            <?php foreach ($counts as $count): ?>
                <div class="status-item">
                    <span><?= e($count['statusTitle']) ?></span>
                    <b><?= (int) $count['total'] ?></b>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2><?= $filters['archived'] ? 'Archived tasks' : 'All tasks' ?></h2>
            <p class="muted">
                <?= $filters['archived']
                    ? 'Restore tasks to return them to your active workspace.'
                    : 'Search, filter and update your tasks in one place.' ?>
            </p>
        </div>

        <span class="result-count"><?= count($taskList) ?> results</span>
    </div>

    <form class="filters" method="get">
        <input
            type="search"
            name="search"
            placeholder="Search tasks…"
            value="<?= e($filters['search']) ?>"
        >

        <select name="categoryID">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= $category->getId() ?>"
                    <?= $filters['categoryID'] == $category->getId() ? 'selected' : '' ?>
                >
                    <?= e($category->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="priorityID">
            <option value="">All priorities</option>
            <?php foreach ($priorities as $priority): ?>
                <option
                    value="<?= $priority->getId() ?>"
                    <?= $filters['priorityID'] == $priority->getId() ? 'selected' : '' ?>
                >
                    <?= e($priority->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="statusID">
            <option value="">All statuses</option>
            <?php foreach ($statuses as $status): ?>
                <option
                    value="<?= $status->getId() ?>"
                    <?= $filters['statusID'] == $status->getId() ? 'selected' : '' ?>
                >
                    <?= e($status->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="tagID">
            <option value="">All tags</option>
            <?php foreach ($tags as $tag): ?>
                <option
                    value="<?= $tag->getId() ?>"
                    <?= $filters['tagID'] == $tag->getId() ? 'selected' : '' ?>
                >
                    <?= e($tag->getTitle()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input
            type="date"
            name="dateFrom"
            aria-label="Due date from"
            value="<?= e($filters['dateFrom']) ?>"
        >

        <input
            type="date"
            name="dateTo"
            aria-label="Due date to"
            value="<?= e($filters['dateTo']) ?>"
        >

        <select name="sortBy">
            <option value="dueDate">Due date</option>
            <option value="taskTitle" <?= $filters['sortBy'] === 'taskTitle' ? 'selected' : '' ?>>Title</option>
            <option value="priority" <?= $filters['sortBy'] === 'priority' ? 'selected' : '' ?>>Priority</option>
            <option value="createdAt" <?= $filters['sortBy'] === 'createdAt' ? 'selected' : '' ?>>Created</option>
        </select>

        <select name="sortDir">
            <option value="ASC" <?= $filters['sortDir'] === 'ASC' ? 'selected' : '' ?>>Ascending</option>
            <option value="DESC" <?= $filters['sortDir'] === 'DESC' ? 'selected' : '' ?>>Descending</option>
        </select>

        <input type="hidden" name="archived" value="<?= $filters['archived'] ?>">

        <button class="button button-dark" type="submit">Apply filters</button>

        <a class="button button-light" href="index.php<?= $filters['archived'] ? '?archived=1' : '' ?>">
            Reset
        </a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due date</th>
                    <th>Progress</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$taskList): ?>
                    <tr>
                        <td colspan="8" class="empty-state">
                            <?= $filters['archived']
                                ? 'Your archive is empty.'
                                : 'No tasks found. Try changing your filters or create a new task.' ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($taskList as $task): ?>
                    <tr>
                        <td>
                            <div class="task-name"><?= e($task->getTitle()) ?></div>
                            <div class="task-description"><?= e($task->getDescription()) ?></div>
                        </td>

                        <td><?= e($task->getCategoryTitle()) ?></td>

                        <td>
                            <span class="priority-pill priority-<?= strtolower(str_replace(' ', '-', (string) $task->getPriorityTitle())) ?>">
                                <?= e($task->getPriorityTitle()) ?>
                            </span>
                        </td>

                        <td>
                            <?php if (!is_demo_user()): ?>
                                <form method="post" action="task-status.php" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="taskID" value="<?= $task->getId() ?>">

                                    <select
                                        name="statusID"
                                        aria-label="Update status"
                                        onchange="this.form.submit()"
                                        <?= $filters['archived'] ? 'disabled' : '' ?>
                                    >
                                        <?php foreach ($statuses as $status): ?>
                                            <option
                                                value="<?= $status->getId() ?>"
                                                <?= $status->getId() === $task->getStatusId() ? 'selected' : '' ?>
                                            >
                                                <?= e($status->getTitle()) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            <?php else: ?>
                                <?= e($task->getStatusTitle()) ?>
                            <?php endif; ?>
                        </td>

                        <td class="<?= $task->isOverdue() ? 'overdue' : '' ?>">
                            <?= $task->getDueDate()
                                ? e(date('M j, Y', strtotime($task->getDueDate())))
                                : '—' ?>
                            <?= $task->isOverdue() ? '<small class="overdue-label">Overdue</small>' : '' ?>
                        </td>

                        <td>
                            <div class="progress-line">
                                <span style="width: <?= $task->getProgress() ?>%"></span>
                            </div>
                            <small><?= $task->getProgress() ?>%</small>
                        </td>

                        <td>
                            <div class="tag-list">
                                <?php foreach ($task->getTagTitles() as $tagTitle): ?>
                                    <span><?= e($tagTitle) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>

                        <td>
                            <div class="action-links">
                                <?php if (!is_demo_user()): ?>
                                    <?php if (!$filters['archived']): ?>
                                        <a href="task-form.php?id=<?= $task->getId() ?>">Edit</a>
                                    <?php endif; ?>

                                    <form method="post" action="task-archive.php">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="taskID" value="<?= $task->getId() ?>">
                                        <input type="hidden" name="archived" value="<?= $filters['archived'] ? 0 : 1 ?>">
                                        <button type="submit">
                                            <?= $filters['archived'] ? 'Restore' : 'Archive' ?>
                                        </button>
                                    </form>

                                    <form
                                        method="post"
                                        action="task-delete.php"
                                        onsubmit="return confirm('Permanently delete this task?')"
                                    >
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="taskID" value="<?= $task->getId() ?>">
                                        <button class="danger-link" type="submit">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/_footer.php'; ?>
