<?php
// Правильная проверка админа
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<aside class="sidebar" aria-label="Панель фильтров">
    <?php if ($isAdmin): ?>
    <div class="admin-panel">
        <h3 style="margin:0 0 10px 0">⚙️ Админ-панель</h3>
        <div class="admin-controls">
            <button class="btn" id="adminAddPet">➕ Добавить питомца</button>
            <button class="btn" id="adminLogout">🚪 Выйти</button>
        </div>
    </div>
    <?php else: ?>
    <div class="admin-panel">
        <button class="btn" id="adminLogin">🔐 Вход для администратора</button>
        <div style="margin-top:8px;font-size:12px;color:var(--muted)">
            Тестовые данные:<br>Логин: <strong>admin</strong><br>Пароль: <strong>admin123</strong>
        </div>
    </div>
    <?php endif; ?>

    <div class="search-group" role="search" aria-label="Поиск питомцев">
        <input id="searchInput" type="search" placeholder="🔍 Поиск: имя, описание..." 
               aria-label="Поиск по питомцам" 
               value="<?php echo htmlspecialchars($search ?? ''); ?>" 
               style="width:100%;padding:10px;border-radius:10px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
        
        <select id="sortSelect" aria-label="Сортировка" style="width:100%;margin-top:8px;padding:10px;border-radius:10px;border:1px solid var(--glass-border);background:transparent;color:var(--text)">
            <option value="recent" <?php echo ($sort ?? 'recent') === 'recent' ? 'selected' : ''; ?>>🆕 Сначала новые</option>
            <option value="age_asc" <?php echo ($sort ?? 'recent') === 'age_asc' ? 'selected' : ''; ?>>📈 По возрасту ↑</option>
            <option value="age_desc" <?php echo ($sort ?? 'recent') === 'age_desc' ? 'selected' : ''; ?>>📉 По возрасту ↓</option>
        </select>

        <div style="font-weight:800;color:var(--muted);margin-top:15px">🏷️ Категории</div>
        <div class="chips" role="list" style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap">
            <button class="chip <?php echo ($filter ?? 'all') === 'all' ? 'active' : ''; ?>" data-filter="all" style="padding:8px 12px;border-radius:999px;border:1px solid var(--glass-border);background:<?php echo ($filter ?? 'all') === 'all' ? 'var(--accent)' : 'transparent'; ?>;color:<?php echo ($filter ?? 'all') === 'all' ? 'black' : 'var(--text)'; ?>;font-weight:700">🐾 Все</button>
            <button class="chip <?php echo ($filter ?? 'all') === 'cat' ? 'active' : ''; ?>" data-filter="cat" style="padding:8px 12px;border-radius:999px;border:1px solid var(--glass-border);background:<?php echo ($filter ?? 'all') === 'cat' ? 'var(--accent)' : 'transparent'; ?>;color:<?php echo ($filter ?? 'all') === 'cat' ? 'black' : 'var(--text)'; ?>;font-weight:700">🐱 Кошки</button>
            <button class="chip <?php echo ($filter ?? 'all') === 'dog' ? 'active' : ''; ?>" data-filter="dog" style="padding:8px 12px;border-radius:999px;border:1px solid var(--glass-border);background:<?php echo ($filter ?? 'all') === 'dog' ? 'var(--accent)' : 'transparent'; ?>;color:<?php echo ($filter ?? 'all') === 'dog' ? 'black' : 'var(--text)'; ?>;font-weight:700">🐶 Собаки</button>
            <button class="chip <?php echo ($filter ?? 'all') === 'bird' ? 'active' : ''; ?>" data-filter="bird" style="padding:8px 12px;border-radius:999px;border:1px solid var(--glass-border);background:<?php echo ($filter ?? 'all') === 'bird' ? 'var(--accent)' : 'transparent'; ?>;color:<?php echo ($filter ?? 'all') === 'bird' ? 'black' : 'var(--text)'; ?>;font-weight:700">🐦 Птицы</button>
        </div>
    </div>

    <hr style="border:none;height:1px;background:var(--glass-border);margin:15px 0" />

    <div id="contacts" aria-label="Контактные данные">
        <div style="font-weight:800;color:var(--muted)">📞 Контакты</div>
        <div style="margin-top:10px">
            <div><strong>📍 Адрес:</strong> г. Караганда, ул. Примерная, 1</div>
            <div><strong>📱 Телефон:</strong> <a href="tel:+77000000000" style="color:var(--text);text-decoration:none">+7 (700) 000-0000</a></div>
            <div><strong>✉️ Email:</strong> <a href="mailto:info@pets.local" style="color:var(--text);text-decoration:none">info@pets.local</a></div>
        </div>
    </div>

    <hr style="border:none;height:1px;background:var(--glass-border);margin:15px 0" />

    <div>
        <div style="font-weight:800;color:var(--muted)">📋 История заявок</div>
        <div id="submissionsList" style="margin-top:8px;color:var(--muted)">
            <?php if (empty($submissions)): ?>
                <div style="padding:10px;background:rgba(255,255,255,0.02);border-radius:8px;">
                    📝 Пока нет заявок
                </div>
            <?php else: ?>
                <?php foreach ($submissions as $submission): ?>
                    <div style="margin-bottom:12px;padding:8px;background:rgba(255,255,255,0.02);border-radius:8px;">
                        <div style="font-weight:bold"><?php echo htmlspecialchars($submission['customer_name']); ?></div>
                        <div style="font-size:12px"><?php echo htmlspecialchars($submission['phone']); ?></div>
                        <div style="font-size:11px;margin-top:4px;"><?php echo htmlspecialchars($submission['pet_name'] ?? 'Без питомца'); ?></div>
                        <div style="font-size:10px;color:var(--muted);margin-top:2px;">
                            <?php echo date('d.m.Y H:i', strtotime($submission['submission_date'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</aside>
