class NavigationApp {
    constructor() {
        this.categories = [];
        this.websites = [];
        this.filteredWebsites = [];
        this.currentCategory = 'all';
        this.searchKeyword = '';
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadData();
    }

    bindEvents() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.searchKeyword = e.target.value;
                this.filterWebsites();
            });
        }

        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                this.closeModal(e.target);
            }
        });
    }

    async loadData() {
        try {
            this.showLoading();

            const [categoriesRes, websitesRes] = await Promise.all([
                fetch('api/category.php'),
                fetch('api/website.php')
            ]);

            this.categories = await categoriesRes.json();
            this.websites = await websitesRes.json();

            this.filteredWebsites = [...this.websites.websites];

            this.renderCategories();
            this.renderWebsites();
        } catch (error) {
            console.error('加载数据失败:', error);
            this.showError('数据加载失败，请刷新页面重试');
        } finally {
            this.hideLoading();
        }
    }

    renderCategories() {
        const categoryNav = document.getElementById('categoryNav');
        if (!categoryNav) return;

        const allItem = document.createElement('div');
        allItem.className = 'category-item active';
        allItem.innerHTML = '<span class="category-icon">📋</span> 全部';
        allItem.dataset.category = 'all';
        allItem.addEventListener('click', () => this.switchCategory('all'));
        categoryNav.appendChild(allItem);

        this.categories.categories.forEach(category => {
            if (category.status === 'active') {
                const categoryItem = document.createElement('div');
                categoryItem.className = 'category-item';
                categoryItem.innerHTML = `<span class="category-icon">${category.icon}</span> ${category.name}`;
                categoryItem.dataset.category = category.id;
                categoryItem.addEventListener('click', () => this.switchCategory(category.id));
                categoryNav.appendChild(categoryItem);
            }
        });
    }

    switchCategory(categoryId) {
        this.currentCategory = categoryId;

        document.querySelectorAll('.category-item').forEach(item => {
            item.classList.remove('active');
            if (item.dataset.category === categoryId) {
                item.classList.add('active');
            }
        });

        this.filterWebsites();
    }

    filterWebsites() {
        let filtered = [...this.websites.websites];

        if (this.currentCategory !== 'all') {
            filtered = filtered.filter(website => website.categoryId === this.currentCategory);
        }

        if (this.searchKeyword.trim()) {
            const keyword = this.searchKeyword.toLowerCase();
            filtered = filtered.filter(website => 
                website.name.toLowerCase().includes(keyword) ||
                website.description.toLowerCase().includes(keyword) ||
                website.url.toLowerCase().includes(keyword)
            );
        }

        this.filteredWebsites = filtered;
        this.renderWebsites();
    }

    renderWebsites() {
        const websitesGrid = document.getElementById('websitesGrid');
        if (!websitesGrid) return;

        websitesGrid.innerHTML = '';

        if (this.filteredWebsites.length === 0) {
            websitesGrid.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <h3 class="empty-state-title">没有找到相关网站</h3>
                    <p class="empty-state-text">请尝试调整搜索关键词或选择其他分类</p>
                </div>
            `;
            return;
        }

        this.filteredWebsites.forEach(website => {
            const card = this.createWebsiteCard(website);
            websitesGrid.appendChild(card);
        });
    }

    createWebsiteCard(website) {
        const card = document.createElement('div');
        card.className = 'website-card fade-in';
        card.innerHTML = `
            <a href="${website.url}" target="_blank" rel="noopener noreferrer">
                <div class="website-header">
                    <div class="website-icon">${website.icon || '🌐'}</div>
                    <div class="website-info">
                        <h3>${website.name}</h3>
                        <div class="website-url">${website.url}</div>
                    </div>
                </div>
                ${website.description ? `<div class="website-description">${website.description}</div>` : ''}
            </a>
        `;
        return card;
    }

    showLoading() {
        const loading = document.createElement('div');
        loading.id = 'loading';
        loading.className = 'loading';
        loading.innerHTML = '<div class="loading-spinner"></div> 加载中...';
        document.querySelector('.main').appendChild(loading);
    }

    hideLoading() {
        const loading = document.getElementById('loading');
        if (loading) {
            loading.remove();
        }
    }

    showMessage(message, type = 'info') {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.innerHTML = `
            <span class="alert-icon">${this.getAlertIcon(type)}</span>
            <span class="alert-text">${message}</span>
        `;

        const container = document.querySelector('.container');
        container.insertBefore(alert, container.firstChild);

        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 3000);
    }

    showError(message) {
        this.showMessage(message, 'error');
    }

    showSuccess(message) {
        this.showMessage(message, 'success');
    }

    getAlertIcon(type) {
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        return icons[type] || icons.info;
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
        }
    }

    closeModal(modal) {
        if (modal) {
            modal.classList.remove('active');
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new NavigationApp();
});