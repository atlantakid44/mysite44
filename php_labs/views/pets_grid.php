<main id="mainContent" aria-live="polite">
    <div class="toolbar" style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <div class="muted small" style="font-size:12px">Показаны результаты</div>
            <div id="filterInfo" class="muted" style="font-size:13px">
                <?php 
                $filter = $filter ?? 'all';
                $search = $search ?? '';
                $filterText = $filter === 'all' ? 'Все питомцы' : ($TYPE_RU[$filter] ?? $filter);
                $searchText = $search ? " по запросу \"$search\"" : "";
                $totalPets = $totalPets ?? count($pets);
                echo $filterText . $searchText . " (" . $totalPets . " шт)";
                ?>
            </div>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
            <div id="loadNote" class="muted small" style="font-size:12px">
                <?php echo $this->pdo ? 'База данных подключена' : 'Тестовые данные'; ?>
            </div>
        </div>
    </div>

    <!-- Отладочная информация -->
    <div class="debug-info">
        <strong>Отладка:</strong> 
        Найдено питомцев: <?php echo count($pets); ?> | 
        Переменная pets: <?php echo gettype($pets); ?> |
        Первый питомец: <?php echo isset($pets[0]['name']) ? $pets[0]['name'] : 'нет'; ?>
    </div>

    <section class="cards" id="cards" aria-label="Список питомцев">
        <?php if (empty($pets)): ?>
            <div class="muted" style="text-align:center;padding:40px;grid-column:1/-1">
                Ничего не найдено. Попробуйте изменить параметры поиска.
            </div>
        <?php else: ?>
            <?php foreach ($pets as $index => $pet): ?>
                <article class="card" tabindex="0" role="article" 
                         aria-label="<?php echo htmlspecialchars($pet['name']); ?>, <?php echo $TYPE_RU[$pet['type']] ?? $pet['type']; ?>"
                         style="opacity: 1; transform: none; display: block;">
                    <div style="min-height:160px;position:relative" class="img-wrap">
                        <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($pet['name']); ?> — <?php echo $TYPE_RU[$pet['type']] ?? $pet['type']; ?>" 
                             loading="lazy" 
                             onerror="this.src='https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=400&q=80'" 
                             style="display: block; width: 100%; height: 160px; object-fit: cover;" />
                        <?php if ($isAdmin): ?>
                        <div style="position:absolute;top:8px;right:8px;display:flex;gap:4px;">
                            <button class="btn editPet" data-id="<?php echo $pet['id']; ?>" 
                                    style="padding:4px 8px;font-size:12px;background:rgba(0,0,0,0.7)">✏️</button>
                            <button class="btn deletePet" data-id="<?php echo $pet['id']; ?>" 
                                    style="padding:4px 8px;font-size:12px;background:rgba(0,0,0,0.7)">🗑️</button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="meta">
                        <div>
                            <div class="title"><?php echo htmlspecialchars($pet['name']); ?></div>
                            <div class="muted"><?php echo $TYPE_RU[$pet['type']] ?? $pet['type']; ?> • <?php echo $pet['age']; ?> год/лет</div>
                        </div>
                        <div><button class="btn openDetail" data-id="<?php echo $pet['id']; ?>" 
                                    aria-label="Подробнее <?php echo htmlspecialchars($pet['name']); ?>">Подробнее</button></div>
                    </div>
                    <div class="muted" style="margin-top:6px"><?php echo htmlspecialchars($pet['description']); ?></div>
                    <div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center">
                        <div class="tag"><?php echo date('d.m.Y', strtotime($pet['added_date'])); ?></div>
                        <div><button class="btn adopt" data-id="<?php echo $pet['id']; ?>">Оставить заявку</button></div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <div style="margin-top:14px" class="muted" id="note" style="font-size:13px">
        <strong>Примечание:</strong> Контактные данные и реквизиты указаны в панели слева.
    </div>
</main>
