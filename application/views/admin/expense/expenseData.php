<div class="content-wrapper" style="margin-left: 230px; background-color: #f4f6f9; ">
    <section class="content">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                
                <div style="margin-bottom: 10px; background: #fff; padding: 10px; border: 1px solid #d2d6de; border-radius: 4px;">
                    <select id="categoryFilter" class="form-control input-sm" style="height: 28px; font-size: 11px; margin-bottom: 5px; border-radius: 3px;">
                        <option value="all">-- All Category --</option>
                        <?php foreach($category_totals as $ledger) { ?>
                            <option value="ledger-<?php echo $ledger['ledger_code']; ?>">
                                <?php echo $ledger['ledger_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    
                    <div class="input-group">
                        <span class="input-group-addon" style="padding: 0 8px; background: #eee;"><i class="fa fa-search" style="font-size: 10px;"></i></span>
                        <input type="text" id="ledgerSearch" class="form-control input-sm" placeholder="Search Category name..." style="height: 25px; font-size: 11px;">
                    </div>
                </div>

                <div class="category-list-container" id="categoryContainer">
                    <?php if (!empty($category_totals)) {
                        foreach ($category_totals as $cat) { 
                            $filterClass = 'ledger-' . $cat['ledger_code'];
                        ?>
                            <a href="<?php echo base_url('admin/expense/expenseDetails/' . $cat['ledger_code']); ?>" 
                               class="category-item-link filter-item <?php echo $filterClass; ?>" 
                               data-name="<?php echo strtolower($cat['ledger_name']); ?>">
                                <div class="category-row">
                                    <div class="category-icon">
                                        <i class="fa fa-user-secret"></i>
                                    </div>

                                    <div class="category-content">
                                        <div class="category-label"><?php echo $cat['ledger_name']; ?></div>
                                        <div class="category-amount">
                                            <?php echo $currency_symbol . number_format($cat['total_amount'], 2); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="category-arrow">
                                        <i class="fa fa-angle-right"></i>
                                    </div>
                                </div>
                            </a>

                        <?php } 
                    } else { ?>
                        <div class="alert alert-info" style="padding: 5px; font-size: 11px;">No records match ledger table.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Exact layout from your previous request */
    .category-list-container { display: flex; flex-direction: column; gap: 5px; }
    .category-item-link { text-decoration: none !important; display: block; }
    .category-row {
        background: #fff; display: flex; align-items: stretch;
        border-radius: 2px; border: 1px solid #d2d6de;
        transition: all 0.2s ease; min-height: 65px; 
    }
    .category-row:hover { border-color: #ff9800; background-color: #f9f9f9; transform: translateX(2px); }
    .category-icon {
        background: #ff9800; color: #fff; width: 30px; 
        display: flex; align-items: center; justify-content: center; font-size: 14px;
    }
    .category-content { padding: 5px 10px; flex-grow: 1; display: flex; flex-direction: column; justify-content: center; }
    .category-label { font-size: 13px; color: #777; margin-bottom: 0px; font-weight: 500; }
    .category-amount { font-size: 13px; font-weight: bold; color: #333; }
    .category-arrow { display: flex; align-items: center; padding-right: 8px; color: #eee; font-size: 12px; }
</style>

<script>
    const filterSelect = document.getElementById('categoryFilter');
    const searchInput = document.getElementById('ledgerSearch');
    const items = document.querySelectorAll('.filter-item');

    function applyFilters() {
        const selectedLedger = filterSelect.value;
        const searchText = searchInput.value.toLowerCase();

        items.forEach(item => {
            const matchesSelect = (selectedLedger === "all" || item.classList.contains(selectedLedger));
            const matchesSearch = item.getAttribute('data-name').includes(searchText);

            if (matchesSelect && matchesSearch) {
                item.style.display = "block";
            } else {
                item.style.display = "none";
            }
        });
    }

    // Listen for changes on both filters
    filterSelect.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
</script>