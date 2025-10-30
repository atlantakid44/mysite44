class PetsApp {
    constructor() {
        console.log('🐾 PetsApp загружен!');
        this.init();
    }

    init() {
        this.setYear();
        this.attachUI();
        this.applyTheme(localStorage.getItem('site_theme') || 'dark');
    }

    setYear() {
        try {
            document.getElementById('year').textContent = new Date().getFullYear();
        } catch(e) {}
    }

    attachUI() {
        this.attachNavigation();
        this.attachAdminHandlers();
        this.attachCardHandlers();
        this.attachModalHandlers();
        this.attachThemeHandler();
        this.attachFilterHandlers(); // Добавляем обработчики фильтров
    }

    attachNavigation() {
        document.querySelectorAll('nav.mainnav a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                
                if (href === '#') {
                    e.preventDefault();
                    return;
                }
                
                if (href === '#cards') {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }
            });
        });

        document.getElementById('navGiveBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.showLoginForm();
        });
    }

    attachAdminHandlers() {
        document.getElementById('adminLogin')?.addEventListener('click', () => {
            this.showLoginForm();
        });

        document.getElementById('adminLogout')?.addEventListener('click', () => {
            if (confirm('Вы уверены, что хотите выйти?')) {
                window.location.href = '?action=logout';
            }
        });

        document.getElementById('adminAddPet')?.addEventListener('click', () => {
            this.showAddPetForm();
        });

        document.getElementById('openGiveBtn')?.addEventListener('click', () => {
            this.showLoginForm();
        });
    }

    attachCardHandlers() {
        const cardsEl = document.getElementById('cards');
        if (!cardsEl) return;

        cardsEl.addEventListener('click', (e) => {
            const openDetail = e.target.closest('.openDetail');
            if (openDetail) { 
                this.showDetail(openDetail.dataset.id); 
                return; 
            }
            
            const adopt = e.target.closest('.adopt');
            if (adopt) { 
                this.showAdoptForm(adopt.dataset.id); 
                return; 
            }
            
            // Обработчики для админ-кнопок
            const editPet = e.target.closest('.editPet');
            if (editPet) { 
                this.showEditPetForm(editPet.dataset.id); 
                return; 
            }
            
            const deletePet = e.target.closest('.deletePet');
            if (deletePet) { 
                this.deletePet(deletePet.dataset.id); 
                return; 
            }
        });
    }

    attachFilterHandlers() {
        // Обработчик поиска
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => { 
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.updateURL('search', e.target.value);
                }, 500);
            });
        }
        
        // Обработчик сортировки
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => { 
                this.updateURL('sort', e.target.value);
            });
        }
        
        // Обработчики фильтров по категориям
        document.querySelectorAll('.chip').forEach(chip => {
            chip.addEventListener('click', (e) => {
                const filter = e.target.dataset.filter;
                if (filter) {
                    this.updateURL('filter', filter);
                }
            });
        });
    }

    updateURL(param, value) {
        const url = new URL(window.location);
        
        if (value && value !== 'all') {
            url.searchParams.set(param, value);
        } else {
            url.searchParams.delete(param);
        }
        
        // Сбрасываем страницу при фильтрации
        url.searchParams
cat > assets/js/app.js << 'EOF'
class PetsApp {
    constructor() {
        console.log('🐾 PetsApp загружен!');
        this.init();
    }

    init() {
        this.setYear();
        this.attachUI();
        this.applyTheme(localStorage.getItem('site_theme') || 'dark');
    }

    setYear() {
        try {
            document.getElementById('year').textContent = new Date().getFullYear();
        } catch(e) {}
    }

    attachUI() {
        this.attachNavigation();
        this.attachAdminHandlers();
        this.attachCardHandlers();
        this.attachModalHandlers();
        this.attachThemeHandler();
        this.attachFilterHandlers(); // Добавляем обработчики фильтров
    }

    attachNavigation() {
        document.querySelectorAll('nav.mainnav a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                
                if (href === '#') {
                    e.preventDefault();
                    return;
                }
                
                if (href === '#cards') {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }
            });
        });

        document.getElementById('navGiveBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.showLoginForm();
        });
    }

    attachAdminHandlers() {
        document.getElementById('adminLogin')?.addEventListener('click', () => {
            this.showLoginForm();
        });

        document.getElementById('adminLogout')?.addEventListener('click', () => {
            if (confirm('Вы уверены, что хотите выйти?')) {
                window.location.href = '?action=logout';
            }
        });

        document.getElementById('adminAddPet')?.addEventListener('click', () => {
            this.showAddPetForm();
        });

        document.getElementById('openGiveBtn')?.addEventListener('click', () => {
            this.showLoginForm();
        });
    }

    attachCardHandlers() {
        const cardsEl = document.getElementById('cards');
        if (!cardsEl) return;

        cardsEl.addEventListener('click', (e) => {
            const openDetail = e.target.closest('.openDetail');
            if (openDetail) { 
                this.showDetail(openDetail.dataset.id); 
                return; 
            }
            
            const adopt = e.target.closest('.adopt');
            if (adopt) { 
                this.showAdoptForm(adopt.dataset.id); 
                return; 
            }
            
            // Обработчики для админ-кнопок
            const editPet = e.target.closest('.editPet');
            if (editPet) { 
                this.showEditPetForm(editPet.dataset.id); 
                return; 
            }
            
            const deletePet = e.target.closest('.deletePet');
            if (deletePet) { 
                this.deletePet(deletePet.dataset.id); 
                return; 
            }
        });
    }

    attachFilterHandlers() {
        // Обработчик поиска
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => { 
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.updateURL('search', e.target.value);
                }, 500);
            });
        }
        
        // Обработчик сортировки
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => { 
                this.updateURL('sort', e.target.value);
            });
        }
        
        // Обработчики фильтров по категориям
        document.querySelectorAll('.chip').forEach(chip => {
            chip.addEventListener('click', (e) => {
                const filter = e.target.dataset.filter;
                if (filter) {
                    this.updateURL('filter', filter);
                }
            });
        });
    }

    updateURL(param, value) {
        const url = new URL(window.location);
        
        if (value && value !== 'all') {
            url.searchParams.set(param, value);
        } else {
            url.searchParams.delete(param);
        }
        
        // Сбрасываем страницу при фильтрации
        url.searchParams.delete('page');
        
        window.location.href = url.toString();
    }

    attachModalHandlers() {
        const modalBackdrop = document.getElementById('modalBackdrop');
        const closeModal = document.getElementById('closeModal');

        if (closeModal) {
            closeModal.addEventListener('click', () => this.closeModal());
        }

        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', (e) => { 
                if (e.target === modalBackdrop) this.closeModal();
            });
        }

        document.addEventListener('keydown', (e) => { 
            if (e.key === 'Escape') this.closeModal();
        });
    }

    attachThemeHandler() {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const current = localStorage.getItem('site_theme') || 'dark';
                this.applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    }

    showLoginForm() {
        const html = `
            <h3>Вход для администратора</h3>
            <form id="loginForm">
                <label style="display:block">
                    Логин
                    <input name="username" required placeholder="admin" 
                           style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
                </label>
                <label style="display:block;margin-top:10px">
                    Пароль
                    <input name="password" type="password" required placeholder="пароль" 
                           style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
                </label>
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
                    <button type="button" class="btn" onclick="app.closeModal()">Отмена</button>
                    <button type="submit" class="btn">Войти</button>
                </div>
            </form>
            <div class="muted" style="margin-top:10px;font-size:12px">
                Тестовые данные: admin / admin123
            </div>
        `;
        this.openModal(html);
        
        setTimeout(() => {
            const form = document.getElementById('loginForm');
            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleLogin(new FormData(e.target));
                });
            }
        }, 80);
    }

    async handleLogin(formData) {
        try {
            const response = await fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'login',
                    username: formData.get('username'),
                    password: formData.get('password')
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showMessage('Успешный вход! Перенаправление...', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                this.showMessage(result.message, 'error');
            }
        } catch (error) {
            this.showMessage('Ошибка соединения', 'error');
        }
    }

    showAddPetForm() {
        const html = `
            <h3>Добавить питомца</h3>
            <form id="petForm">
                <label style="display:block">
                    Имя
                    <input name="name" required 
                           style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
                </label>
                <label style="display:block;margin-top:8px">
                    Тип
                    <select name="type" style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)">
                        <option value="cat">Кошка</option>
                        <option value="dog">Собака</option>
                        <option value="bird">Птица</option>
                        <option value="other">Другое</option>
                    </select>
                </label>
                <label style="display:block;margin-top:8px">
                    Возраст
                    <input name="age" type="number" min="0" step="0.1" required 
                           style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)"/>
                </label>
                <label style="display:block;margin-top:8px">
                    Описание
                    <textarea name="desc" required 
                              style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)"></textarea>
                </label>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
                    <button type="button" class="btn" onclick="app.closeModal()">Отмена</button>
                    <button type="submit" class="btn">Добавить</button>
                </div>
            </form>
        `;
        this.openModal(html);
        
        setTimeout(() => {
            const form = document.getElementById('petForm');
            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.showMessage('Функция добавления питомца будет доступна после настройки БД', 'info');
                });
            }
        }, 80);
    }

    showEditPetForm(petId) {
        this.showMessage('Функция редактирования питомца будет доступна в полной версии', 'info');
    }

    deletePet(petId) {
        if (confirm('Вы уверены, что хотите удалить этого питомца?')) {
            this.showMessage('Функция удаления питомца будет доступна в полной версии', 'info');
        }
    }

    showDetail(id) {
        const card = document.querySelector(`.adopt[data-id="${id}"]`)?.closest('.card');
        if(!card) return;
        
        const name = card.querySelector('.title').textContent;
        const typeText = card.querySelector('.muted').textContent.split(' • ')[0];
        const age = card.querySelector('.muted').textContent.split(' • ')[1].split(' ')[0];
        const description = card.querySelector('.muted:nth-of-type(2)').textContent;
        const imageUrl = card.querySelector('img').src;
        
        const html = `
            <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
                <img src="${imageUrl}" alt="${name}" style="width:300px;height:300px;object-fit:cover;border-radius:12px"/>
                <div style="flex:1;min-width:250px">
                    <h2 style="margin:0 0 8px">${name} <span class="muted" style="font-weight:400">· ${typeText}</span></h2>
                    <div class="muted">Возраст: ${age} год/лет</div>
                    <p style="margin-top:16px;line-height:1.5">${this.escapeHtml(description)}</p>
                    <div style="margin-top:20px;display:flex;gap:10px">
                        <button class="btn adoptFormBtn" data-id="${id}">Оставить заявку</button>
                        <button class="btn" onclick="app.sharePet('${name}', '${this.escapeHtml(description)}')">Поделиться</button>
                    </div>
                </div>
            </div>
        `;
        this.openModal(html);
        
        setTimeout(() => {
            const btn = document.querySelector('.adoptFormBtn');
            if(btn) btn.addEventListener('click', () => this.showAdoptForm(id));
        }, 80);
    }

    showAdoptForm(petId) {
        const card = document.querySelector(`.adopt[data-id="${petId}"]`)?.closest('.card');
        const petName = card ? card.querySelector('.title').textContent : 'питомца';
        
        const html = `
            <h3>Оставить заявку на ${petName}</h3>
            <form id="adoptForm">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <label style="display:block">Имя
                        <input name="name" required placeholder="Ваше имя" 
                               style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
                    </label>
                    <label style="display:block">Телефон
                        <input name="phone" required placeholder="+7 7xx xxx xxxx" 
                               style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text)" />
                    </label>
                </div>
                <label style="display:block;margin-top:12px">Сообщение
                    <textarea name="message" required placeholder="Коротко: почему хотите питомца" 
                              style="width:100%;padding:8px;margin-top:6px;border-radius:8px;border:1px solid var(--glass-border);background:transparent;color:var(--text);min-height:80px"></textarea>
                </label>
                <input type="hidden" name="petId" value="${petId || ''}" />
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
                    <button type="button" class="btn" onclick="app.closeModal()">Отмена</button>
                    <button type="submit" class="btn">Отправить заявку</button>
                </div>
            </form>
        `;
        this.openModal(html);
        
        setTimeout(() => {
            const form = document.getElementById('adoptForm');
            if(form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.showMessage('Заявка успешно отправлена! С вами свяжутся в ближайшее время.', 'success');
                    setTimeout(() => this.closeModal(), 2000);
                });
            }
        }, 80);
    }

    sharePet(name, description) {
        const shareText = `${name} - ${description}\nПосмотреть на сайте приюта`;
        
        if (navigator.share) {
            navigator.share({
                title: name,
                text: description,
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(shareText).then(() => {
                this.showMessage('Ссылка скопирована в буфер обмена!', 'success');
            });
        }
    }

    openModal(html) {
        const modalContent = document.getElementById('modalContent');
        const modalBackdrop = document.getElementById('modalBackdrop');
        
        if (!modalContent || !modalBackdrop) return;
        
        modalContent.innerHTML = html;
        modalBackdrop.style.display = 'flex';
        modalBackdrop.setAttribute('aria-hidden', 'false');
        
        setTimeout(() => {
            const input = modalContent.querySelector('input, textarea, button');
            if (input) input.focus();
        }, 80);
    }

    closeModal() {
        const modalBackdrop = document.getElementById('modalBackdrop');
        const modalContent = document.getElementById('modalContent');
        
        if (modalBackdrop && modalContent) {
            modalBackdrop.style.display = 'none';
            modalBackdrop.setAttribute('aria-hidden', 'true');
            modalContent.innerHTML = '';
        }
    }

    showMessage(message, type = 'info') {
        const modalContent = document.getElementById('modalContent');
        if (!modalContent) return;
        
        const color = type === 'success' ? 'var(--accent)' : 
                     type === 'error' ? '#ff6b6b' : 'var(--text)';
        
        modalContent.innerHTML = `
            <div style="padding:30px;text-align:center">
                <div style="color:${color};font-weight:800;font-size:18px;margin-bottom:15px">${message}</div>
                <button class="btn" onclick="app.closeModal()" style="margin-top:10px">Закрыть</button>
            </div>
        `;
    }

    applyTheme(t) {
        const themeToggle = document.getElementById('themeToggle');
        
        if (t === 'dark') {
            document.body.removeAttribute('data-theme');
            document.getElementById('meta-theme-color')?.setAttribute('content', '#000000');
            themeToggle?.setAttribute('aria-pressed', 'true');
        } else {
            document.body.setAttribute('data-theme', 'light');
            document.getElementById('meta-theme-color')?.setAttribute('content', '#f6f7fb');
            themeToggle?.setAttribute('aria-pressed', 'false');
        }
        
        try { 
            localStorage.setItem('site_theme', t); 
        } catch(e) {}
    }

    escapeHtml(s = ''){ 
        return String(s).replace(/[&<>"]/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[ch])); 
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.app = new PetsApp();
});
