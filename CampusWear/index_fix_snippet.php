<!-- COPY AND PASTE THIS SECTION TO REPLACE LINES 24-59 IN index.php -->

                <div class="filter-box border-start ps-3 ms-2">
                    <select onchange="applyCategory(this.value, null)" class="cat-select">
                        <option value="all">All Organizations</option>
                        <optgroup label="Academic">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'academic'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Non-Academic">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'non-academic'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="ISC">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'isc'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <div class="user-nav-pills">
                    <div onclick="applyCategory('all', this)" class="pill-btn active">All Items</div>
                    <div onclick="applyCategory('academic', this)" class="pill-btn">Academic</div>
                    <div onclick="applyCategory('non-academic', this)" class="pill-btn">Non-Academic</div>
                    <div onclick="applyCategory('isc', this)" class="pill-btn">ISC</div>
                    <div onclick="applyCategory('fav', this)" class="pill-btn pill-fav"><i class="fas fa-star me-1"></i> Favorites</div>
                </div>
            <?php endif; ?>
