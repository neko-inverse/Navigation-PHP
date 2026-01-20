class AdminApp {
    constructor() {
        this.categories = [];
        this.websites = [];
        this.currentEditing = null;
        this.currentEditingType = null;
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadData();
    }

    bindEvents() {
        const addCategoryBtn = document.getElementById('addCategoryBtn');
        if (addCategoryBtn) {
            addCategoryBtn.addEventListener('click', () => this.openCategoryModal());
        }

        const saveCategoryBtn = document.getElementById('saveCategoryBtn');
        if (saveCategoryBtn) {
            saveCategoryBtn.addEventListener('click', () => this.saveCategory());
        }

        const saveWebsiteBtn = document.getElementById('saveWebsiteBtn');
        if (saveWebsiteBtn) {
            saveWebsiteBtn.addEventListener('click', () => this.saveWebsite());
        }

        document.querySelectorAll('.modal-close').forEach(btn => {
            btn.addEventListener('click', () => {
                const modal = btn.closest('.modal');
                this.closeModal(modal);
            });
        });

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

            this.renderCategories();
            this.renderWebsites();
            this.updateCategorySelect();
        } catch (error) {
            console.error('加载数据失败:', error);
            this.showError('数据加载失败，请刷新页面重试');
        } finally {
            this.hideLoading();
        }
    }

    renderCategories() {
        const categoryTable = document.getElementById('categoryTableBody');
        if (!categoryTable) return;

        categoryTable.innerHTML = '';

        this.categories.categories.forEach(category => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${category.icon}</td>
                <td>${category.name}</td>
                <td>${category.sort}</td>
                <td>
                    <label class="toggle-switch">
                        <input type="checkbox" ${category.status === 'active' ? 'checked' : ''}
                               onchange="adminApp.toggleCategoryStatus('${category.id}', this.checked)">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <button class="btn btn-small btn-primary" onclick="adminApp.editCategory('${category.id}')">编辑</button>
                    <button class="btn btn-small btn-danger" onclick="adminApp.deleteCategory('${category.id}')">删除</button>
                </td>
            `;
            categoryTable.appendChild(row);
        });
    }

    renderWebsites() {
        const websiteTable = document.getElementById('websiteTableBody');
        if (!websiteTable) return;

        websiteTable.innerHTML = '';

        this.websites.websites.forEach(website => {
            const category = this.categories.categories.find(cat => cat.id === website.categoryId);
            const categoryName = category ? category.name : '未知分类';

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${website.icon || '🌐'}</td>
                <td>${website.name}</td>
                <td>${categoryName}</td>
                <td><a href="${website.url}" target="_blank" rel="noopener noreferrer">${website.url}</a></td>
                <td>${website.description || '-'}</td>
                <td>${website.sort}</td>
                <td>
                    <button class="btn btn-small btn-primary" onclick="adminApp.editWebsite('${website.categoryId}', '${website.id}')">编辑</button>
                    <button class="btn btn-small btn-danger" onclick="adminApp.deleteWebsite('${website.categoryId}', '${website.id}')">删除</button>
                </td>
            `;
            websiteTable.appendChild(row);
        });
    }

    updateCategorySelect() {
        const select = document.getElementById('websiteCategory');
        if (!select) return;

        select.innerHTML = '<option value="">请选择分类</option>';

        this.categories.categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = `${category.icon} ${category.name}`;
            select.appendChild(option);
        });
    }

    openCategoryModal(categoryId = null) {
        const modal = document.getElementById('categoryModal');
        const title = document.getElementById('categoryModalTitle');
        const form = document.getElementById('categoryForm');

        if (!modal || !title || !form) return;

        form.reset();
        this.currentEditing = null;
        this.currentEditingType = null;

        if (categoryId) {
            title.textContent = '编辑分类';
            const category = this.categories.categories.find(cat => cat.id === categoryId);
            if (category) {
                document.getElementById('categoryName').value = category.name;
                document.getElementById('categoryIcon').value = category.icon;
                document.getElementById('categorySort').value = category.sort;
                document.getElementById('categoryStatus').value = category.status;
                this.currentEditing = categoryId;
                this.currentEditingType = 'category';
            }
        } else {
            title.textContent = '创建分类';
        }

        modal.classList.add('active');
    }

    openWebsiteModal(categoryId = null, websiteId = null) {
        const modal = document.getElementById('websiteModal');
        const title = document.getElementById('websiteModalTitle');
        const form = document.getElementById('websiteForm');

        if (!modal || !title || !form) return;

        form.reset();
        this.currentEditing = null;
        this.currentEditingType = null;

        if (websiteId) {
            title.textContent = '编辑网站';
            const website = this.websites.websites.find(web => web.id === websiteId);
            if (website) {
                document.getElementById('websiteCategory').value = website.categoryId;
                document.getElementById('websiteName').value = website.name;
                document.getElementById('websiteUrl').value = website.url;
                document.getElementById('websiteIcon').value = website.icon || '';
                document.getElementById('websiteDescription').value = website.description || '';
                document.getElementById('websiteSort').value = website.sort;
                this.currentEditing = { categoryId, websiteId };
                this.currentEditingType = 'website';
            }
        } else {
            title.textContent = '创建网站';
            if (categoryId) {
                document.getElementById('websiteCategory').value = categoryId;
            }
        }

        modal.classList.add('active');
    }

    closeModal(modal) {
        if (modal) {
            modal.classList.remove('active');
        }
    }

    async saveCategory() {
        const sortValue = document.getElementById('categorySort').value;
        const sort = sortValue === '' ? 1 : parseInt(sortValue);
        
        const formData = {
            name: document.getElementById('categoryName').value,
            icon: document.getElementById('categoryIcon').value,
            sort: isNaN(sort) ? 1 : sort,
            status: document.getElementById('categoryStatus').value
        };
        
        console.log('提交的表单数据:', formData);

        try {
            let response;
            if (this.currentEditing) {
                response = await fetch(`api/category.php?id=${this.currentEditing}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
            } else {
                response = await fetch('api/category.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
            }

            const result = await response.json();
            if (response.ok) {
                this.showSuccess(result.message || '操作成功');
                this.closeModal(document.getElementById('categoryModal'));
                this.loadData();
            } else {
                console.error('API请求失败:', {
                    status: response.status,
                    statusText: response.statusText,
                    url: response.url,
                    errors: result.errors,
                    input: result.input,
                    rawResult: result
                });
                
                if (result.errors && result.errors.length > 0) {
                    result.errors.forEach(error => {
                        this.showError(error);
                    });
                } else if (result.error) {
                    this.showError(result.error);
                } else {
                    this.showError('操作失败，请重试');
                }
            }
        } catch (error) {
            console.error('保存分类失败:', error);
            this.showError('保存失败，请重试');
        }
    }

    async saveWebsite() {
        const formData = {
            categoryId: document.getElementById('websiteCategory').value,
            name: document.getElementById('websiteName').value,
            url: document.getElementById('websiteUrl').value,
            icon: document.getElementById('websiteIcon').value,
            description: document.getElementById('websiteDescription').value,
            sort: parseInt(document.getElementById('websiteSort').value) || 999
        };

        try {
            let response;
            if (this.currentEditing && this.currentEditing.websiteId) {
                response = await fetch(`api/website.php?categoryId=${this.currentEditing.categoryId}&websiteId=${this.currentEditing.websiteId}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
            } else {
                response = await fetch('api/website.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
            }

            const result = await response.json();
            if (response.ok) {
                this.showSuccess(result.message || '操作成功');
                this.closeModal(document.getElementById('websiteModal'));
                this.loadData();
            } else {
                this.showError(result.error || '操作失败');
            }
        } catch (error) {
            console.error('保存网站失败:', error);
            this.showError('保存失败，请重试');
        }
    }

    editCategory(categoryId) {
        this.openCategoryModal(categoryId);
    }

    async deleteCategory(categoryId) {
        if (confirm('确定要删除这个分类吗？分类下的所有网站也会被删除')) {
            try {
                const response = await fetch(`api/category.php?id=${categoryId}`, {
                    method: 'DELETE'
                });

                const result = await response.json();
                if (response.ok) {
                    this.showSuccess(result.message || '分类删除成功');
                    this.loadData();
                } else {
                    this.showError(result.error || '删除失败');
                }
            } catch (error) {
                console.error('删除分类失败:', error);
                this.showError('删除失败，请重试');
            }
        }
    }

    async toggleCategoryStatus(categoryId, isActive) {
        try {
            const response = await fetch(`api/category.php?id=${categoryId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ status: isActive ? 'active' : 'inactive' })
            });

            const result = await response.json();
            if (response.ok) {
                this.showSuccess(result.message || '状态更新成功');
            } else {
                this.showError(result.error || '状态更新失败');
            }
        } catch (error) {
            console.error('更新分类状态失败:', error);
            this.showError('状态更新失败，请重试');
        }
    }

    editWebsite(categoryId, websiteId) {
        this.openWebsiteModal(categoryId, websiteId);
    }

    async deleteWebsite(categoryId, websiteId) {
        if (confirm('确定要删除这个网站吗？')) {
            try {
                const response = await fetch(`api/website.php?categoryId=${categoryId}&websiteId=${websiteId}`, {
                    method: 'DELETE'
                });

                const result = await response.json();
                if (response.ok) {
                    this.showSuccess(result.message || '网站删除成功');
                    this.loadData();
                } else {
                    this.showError(result.error || '删除失败');
                }
            } catch (error) {
                console.error('删除网站失败:', error);
                this.showError('删除失败，请重试');
            }
        }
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

    showDetailedError(response) {
        if (response.errors) {
            response.errors.forEach(error => {
                this.showError(error);
            });
        } else if (response.error) {
            this.showError(response.error);
        } else {
            this.showError('操作失败，请重试');
        }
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
}

let adminApp;
document.addEventListener('DOMContentLoaded', () => {
    adminApp = new AdminApp();
});