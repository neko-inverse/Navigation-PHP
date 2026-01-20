<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>导航管理</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    🧭 网站导航 - 管理
                </a>
                
                <div class="header-actions">
                    <a href="index.php" class="btn btn-secondary">
                        ← 返回首页
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <section class="mb-4">
                <div class="admin-header">
                    <h2>分类管理</h2>
                    <button id="addCategoryBtn" class="btn btn-primary">
                        ➕ 创建分类
                    </button>
                </div>
                
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>图标</th>
                                <th>名称</th>
                                <th>排序</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody"></tbody>
                    </table>
                </div>
            </section>

            <section class="mb-4">
                <div class="admin-header">
                    <h2>网站管理</h2>
                    <button id="addWebsiteBtn" class="btn btn-primary" onclick="adminApp.openWebsiteModal()">
                        ➕ 创建网站
                    </button>
                </div>
                
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>图标</th>
                                <th>名称</th>
                                <th>分类</th>
                                <th>URL</th>
                                <th>描述</th>
                                <th>排序</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="websiteTableBody"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="categoryModalTitle">创建分类</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="categoryName" class="form-label">分类名称 *</label>
                            <input type="text" id="categoryName" name="name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="categoryIcon" class="form-label">分类图标 *</label>
                            <input type="text" id="categoryIcon" name="icon" class="form-input" placeholder="例如：💻" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="categorySort" class="form-label">排序</label>
                            <input type="number" id="categorySort" name="sort" class="form-input" value="1" min="0">
                        </div>
                        <div class="form-group">
                            <label for="categoryStatus" class="form-label">状态</label>
                            <select id="categoryStatus" name="status" class="form-select">
                                <option value="active">启用</option>
                                <option value="inactive">禁用</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="adminApp.closeModal(document.getElementById('categoryModal'))">取消</button>
                <button id="saveCategoryBtn" class="btn btn-primary">保存</button>
            </div>
        </div>
    </div>

    <div id="websiteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="websiteModalTitle">创建网站</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="websiteForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="websiteCategory" class="form-label">所属分类 *</label>
                            <select id="websiteCategory" name="categoryId" class="form-select" required>
                                <option value="">请选择分类</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="websiteName" class="form-label">网站名称 *</label>
                            <input type="text" id="websiteName" name="name" class="form-input" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="websiteUrl" class="form-label">网站URL *</label>
                            <input type="url" id="websiteUrl" name="url" class="form-input" placeholder="https://example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="websiteIcon" class="form-label">网站图标</label>
                            <input type="text" id="websiteIcon" name="icon" class="form-input" placeholder="例如：🌐">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="websiteDescription" class="form-label">网站描述</label>
                            <textarea id="websiteDescription" name="description" class="form-textarea" placeholder="简短描述网站功能"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="websiteSort" class="form-label">排序</label>
                            <input type="number" id="websiteSort" name="sort" class="form-input" value="1" min="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="adminApp.closeModal(document.getElementById('websiteModal'))">取消</button>
                <button id="saveWebsiteBtn" class="btn btn-primary">保存</button>
            </div>
        </div>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>