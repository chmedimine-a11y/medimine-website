<h3>Migrate Charges → Pathology</h3>

<form method="get" style="margin-left:80%;">
    <input type="text" name="search" placeholder="Search"
           value="<?= html_escape($search) ?>">

    <select name="copied_filter">
        <option value="" <?= ($copied_filter === '' ? 'selected' : '') ?>>All</option>
        <option value="1" <?= ($copied_filter === '1' ? 'selected' : '') ?>>Copied</option>
        <option value="0" <?= ($copied_filter === '0' ? 'selected' : '') ?>>Not Copied</option>
    </select>

    <button type="submit">Search</button>
</form>

<table class="table table-bordered table-striped" style="margin-left:12%;">
    <thead>
        <tr>
            <th style="width:3%;">ID</th>
            <th style="width:5%;">Category</th>
            <th style="width:70%;">Name</th>
            <th style="width:70%;">Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($charges as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['charge_category_id'] ?></td>
            <td><?= html_escape($row['name']) ?></td>
            <td>
                <?php if ($row['copied'] > 0): ?>
                    <span class="label label-default">Already Copied</span>
                <?php else: ?>
                    <a class="btn btn-success btn-xs"
                       href="<?= site_url('admin/migrate_items?copy_id='.$row['id']) ?>"
                       onclick="return confirm('Copy to pathology?')">
                        Copy
                    </a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<style>
    table.table tbody tr:hover {
        background-color: #f0f8ff; /* Light blue highlight */
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
</style>

