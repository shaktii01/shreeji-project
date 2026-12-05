<div class="page-heading">
    <div><h1>Products</h1><p>Manage the products and photos displayed on your website.</p></div>
    <div class="page-actions">
        <a class="btn secondary" href="/admin.php?section=import"><?= dash_icon('upload') ?> Bulk import</a>
        <?php if($remainingSlots): ?><a class="btn primary" href="/admin.php?new=1"><?= dash_icon('plus') ?> Add product</a><?php endif ?>
    </div>
</div>
<section class="stats-grid" aria-label="Catalog overview">
    <article class="stat-card capacity-card">
        <div><span>Catalog capacity</span><strong><?= count($products) ?> <small>/ <?= PRODUCT_LIMIT ?></small></strong><small><?= $remainingSlots ? $remainingSlots.' slots available' : 'Catalog full' ?></small></div>
        <span class="stat-icon"><?= dash_icon('box') ?></span>
        <progress value="<?= min(count($products),PRODUCT_LIMIT) ?>" max="<?= PRODUCT_LIMIT ?>" aria-label="Catalog capacity"></progress>
    </article>
    <article class="stat-card"><div><span>Categories</span><strong><?= count($categories) ?></strong></div><span class="stat-icon"><?= dash_icon('tag') ?></span></article>
    <article class="stat-card"><div><span>Product photos</span><strong><?= $photoCount ?></strong><small>1–<?= PRODUCT_IMAGE_LIMIT ?> per product</small></div><span class="stat-icon"><?= dash_icon('image') ?></span></article>
</section>
<section class="panel category-manager" aria-labelledby="category-manager-title">
    <div class="category-manager-head"><div><h2 id="category-manager-title">Product categories</h2><p>Create categories for the product editor. Categories in use must be reassigned before they can be removed.</p></div>
        <form method="post" class="category-create-form"><?php csrf_input() ?><input type="hidden" name="action" value="add_category"><input type="hidden" name="category_version" value="<?= e($categoryVersion) ?>"><label class="sr-only" for="new-category-name">New category name</label><input id="new-category-name" name="category_name" maxlength="60" placeholder="New category name" required><button class="btn primary" type="submit"><?= dash_icon('plus') ?> Add category</button></form>
    </div>
    <div class="category-chip-list">
        <?php if(!$categories): ?><p class="category-empty">No categories yet. Add one above.</p><?php endif ?>
        <?php foreach($categories as $categoryIndex=>$category): $usage=count(array_filter($products,static fn(array $product): bool=>mb_strtolower(trim((string)$product['type']))===mb_strtolower($category))); ?>
            <div class="category-chip"><span class="category-chip-name"><?= e($category) ?><small><?= $usage ?> <?= $usage===1?'product':'products' ?></small></span>
                <details class="category-edit"><summary aria-label="Edit <?= e($category) ?> category" title="Edit category"><?= dash_icon('edit') ?></summary><form method="post"><?php csrf_input() ?><input type="hidden" name="action" value="rename_category"><input type="hidden" name="category_version" value="<?= e($categoryVersion) ?>"><input type="hidden" name="category_name" value="<?= e($category) ?>"><label class="sr-only" for="rename-category-<?= $categoryIndex ?>">New category name</label><input id="rename-category-<?= $categoryIndex ?>" name="new_category_name" maxlength="60" value="<?= e($category) ?>" required><button class="btn primary small" type="submit">Save</button></form></details>
                <?php if($usage===0): ?><form method="post" onsubmit="return confirm('Delete this category?')"><?php csrf_input() ?><input type="hidden" name="action" value="delete_category"><input type="hidden" name="category_version" value="<?= e($categoryVersion) ?>"><input type="hidden" name="category_name" value="<?= e($category) ?>"><button class="category-delete" type="submit" aria-label="Delete <?= e($category) ?> category" title="Delete category"><?= dash_icon('trash') ?></button></form><?php else: ?><span class="category-protected" title="Reassign products before deleting this category"><?= dash_icon('lock') ?></span><?php endif ?>
            </div>
        <?php endforeach ?>
    </div>
</section>
<section class="panel catalog-panel">
    <div class="catalog-heading"><h2>Product catalog</h2></div>
    <?php if($products): ?>
        <div class="catalog-toolbar">
            <label class="search-field"><?= dash_icon('search') ?><input type="search" id="product-search" aria-label="Search products" placeholder="Search name, category or price"></label>
            <div class="filter-controls">
                <select id="category-filter" aria-label="Filter by category"><option value="">All categories</option><?php foreach($categories as $category): ?><option value="<?= e($category) ?>"><?= e($category) ?></option><?php endforeach ?></select>
                <select id="sort-products" aria-label="Sort products"><option value="default">Catalog order</option><option value="az">Name: A to Z</option><option value="za">Name: Z to A</option></select>
            </div>
        </div>
        <div class="catalog-bulk-actions" role="group" aria-label="Bulk product actions">
            <span class="bulk-selection-count"><strong id="selected-product-count">0</strong> selected</span>
            <div>
                <button class="btn secondary" type="button" id="delete-selected-products" disabled><?= dash_icon('trash') ?> Delete selected</button>
                <button class="btn bulk-delete-all" type="button" id="delete-all-products"><?= dash_icon('trash') ?> Delete all <?= count($products) ?></button>
            </div>
        </div>
        <div class="table-scroll">
            <table class="products-table">
                <thead><tr><th scope="col" class="select-column"><input type="checkbox" id="select-visible-products" aria-label="Select all products on this page"></th><th scope="col">Product</th><th scope="col">Category</th><th scope="col">Pricing</th><th scope="col">Status</th><th scope="col" class="actions-column">Actions</th></tr></thead>
                <tbody id="product-rows">
                    <?php foreach($products as $i=>$p): ?>
                        <tr data-product-row data-name="<?= e($p['name']) ?>" data-category="<?= e($p['type']) ?>" data-search="<?= e($p['name'].' '.$p['type'].' '.$p['price']) ?>">
                            <td class="select-cell"><input type="checkbox" name="product_indexes[]" value="<?= $i ?>" form="bulk-delete-form" data-product-select aria-label="Select <?= e($p['name']) ?>"></td>
                            <td><a class="table-product" href="/admin.php?edit=<?= $i ?>"><span class="product-thumb"><img src="<?= e(asset_image_url($p['image'])) ?>" alt="" loading="lazy"></span><span><strong><?= e($p['name']) ?></strong><?php if($p['capacity'] || $p['tag']): ?><small><?= e($p['capacity']?:$p['tag']) ?></small><?php endif ?></span></a></td>
                            <td><span class="category-text"><?= e($p['type']?:'Uncategorised') ?></span></td>
                            <td><span class="price-text">Price on request</span></td>
                            <td><span class="published-badge"><i></i> Published</span></td>
                            <td><div class="row-actions">
                                <a class="icon-button" href="/admin.php?edit=<?= $i ?>" aria-label="Edit <?= e($p['name']) ?>" title="Edit"><?= dash_icon('edit') ?></a>
                                <a class="icon-button" href="<?= e(product_url($p,$i)) ?>" target="_blank" rel="noopener" aria-label="View <?= e($p['name']) ?>" title="View on website"><?= dash_icon('arrow') ?></a>
                                <button class="icon-button delete-product" type="button" data-index="<?= $i ?>" data-name="<?= e($p['name']) ?>" aria-label="Delete <?= e($p['name']) ?>" title="Delete"><?= dash_icon('trash') ?></button>
                            </div></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="empty-state" id="no-results" hidden><h3>No matching products</h3><p>Try a different search or category.</p><button class="btn secondary" type="button" id="clear-filters">Clear filters</button></div>
        <div class="table-footer">
            <span id="results-count" aria-live="polite"></span>
            <div class="pagination"><button id="previous-page" type="button">Previous</button><span id="page-number"></span><button id="next-page" type="button">Next</button></div>
        </div>
    <?php else: ?>
        <div class="empty-state"><span class="empty-icon"><?= dash_icon('box') ?></span><h3>Add your first product</h3><p>Your catalog is empty.</p><a class="btn primary" href="/admin.php?new=1"><?= dash_icon('plus') ?> Add product</a></div>
    <?php endif ?>
</section>
<dialog id="delete-dialog" class="delete-dialog">
    <form method="post">
        <?php csrf_input() ?>
        <input type="hidden" name="action" value="delete_product">
        <input type="hidden" name="product_index" id="delete-index">
        <input type="hidden" name="version" value="<?= e($version) ?>">
        <span class="delete-symbol"><?= dash_icon('trash') ?></span>
        <h2>Delete this product?</h2><p><strong id="delete-name"></strong> will be removed from your website.</p>
        <div class="dialog-actions"><button type="button" class="btn secondary" id="cancel-delete">Keep product</button><button class="btn destructive">Delete product</button></div>
    </form>
</dialog>
<dialog id="bulk-delete-dialog" class="delete-dialog bulk-delete-dialog">
    <form id="bulk-delete-form" method="post" action="/admin.php">
        <?php csrf_input() ?>
        <input type="hidden" name="action" id="bulk-delete-action" value="delete_selected_products">
        <input type="hidden" name="version" value="<?= e($version) ?>">
        <span class="delete-symbol"><?= dash_icon('trash') ?></span>
        <h2 id="bulk-delete-title">Delete selected products?</h2>
        <p id="bulk-delete-message" class="bulk-delete-message"></p>
        <div class="dialog-actions"><button type="button" class="btn secondary" id="cancel-bulk-delete">Keep products</button><button class="btn destructive" id="confirm-bulk-delete">Delete products</button></div>
    </form>
</dialog>
