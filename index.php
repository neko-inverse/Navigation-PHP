<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网站导航</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    🧭 网站导航
                </a>
                
                <div class="search-container">
                    <input type="text" id="searchInput" class="search-input" placeholder="搜索网站...">
                    <span class="search-icon">🔍</span>
                </div>
                
                <div class="header-actions">
                    <a href="admin.php" class="btn btn-primary">
                        ⚙️ 管理
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div id="categoryNav" class="category-nav"></div>

            <div id="websitesGrid" class="websites-grid"></div>
        </div>
    </main>

    <script src="js/main.js"></script>
</body>
</html>