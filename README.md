# Navigation-PHP

一个功能完整的PHP导航页网站，基于文件系统的数据存储，支持分类管理、网站标签管理、现代UI设计和响应式布局。

## 功能特点

- 📁 **基于文件系统的数据存储** - 使用JSON文件存储数据，无需数据库
- 🏷️ **分类管理** - 支持创建、编辑、删除分类，可设置分类图标和排序
- 🌐 **网站管理** - 支持添加、编辑、删除网站，可设置网站图标、描述和排序
- 🔍 **搜索功能** - 支持按关键词搜索网站名称、描述和URL
- 📱 **响应式设计** - 适配桌面、平板和移动设备
- 🎨 **现代UI设计** - 简洁美观的界面设计，流畅的交互体验
- 🔒 **安全机制** - 包含输入验证和XSS防护
- 🔄 **异步数据加载** - 使用fetch API实现异步数据加载
- 🎯 **多字节字符支持** - 支持emoji等特殊字符

## 技术栈

- **后端**: PHP 8.0+
- **数据存储**: JSON文件
- **前端**: HTML5, CSS3, JavaScript (ES6+)
- **样式**: CSS Grid, Flexbox
- **交互**: 原生JavaScript, Fetch API
- **安全**: 输入验证, XSS防护, 多字节字符处理

## 安装使用

1. **克隆仓库**
   ```bash
   git clone https://github.com/neko-inverse/Navigation-PHP.git
   cd Navigation-PHP
   ```

2. **配置环境**
   - 确保服务器支持PHP 8.0+
   - 将项目文件部署到Web服务器根目录
   - 确保`data`目录具有写入权限

3. **访问网站**
   - 浏览器访问 `http://your-domain/index.php` 查看导航页
   - 浏览器访问 `http://your-domain/admin.php` 进入管理页面

## 项目结构

```
navigation-php/
├── api/                    # API接口文件
│   ├── category.php        # 分类管理API
│   └── website.php         # 网站管理API
├── css/                    # 样式文件
│   └── styles.css          # 主样式文件
├── data/                   # 数据存储目录
│   ├── .htaccess           # 访问控制
│   └── navData.json        # 导航数据
├── js/                     # JavaScript文件
│   ├── admin.js            # 管理页面交互逻辑
│   └── main.js             # 主页面交互逻辑
├── utils/                  # 工具类
│   ├── DataManager.php     # 数据管理类
│   └── Security.php        # 安全工具类
├── admin.php               # 管理页面
├── index.php               # 主页面
└── README.md               # 项目说明文档
```

## 使用说明

### 管理页面

1. **创建分类**
   - 点击"创建分类"按钮
   - 填写分类名称、图标、排序和状态
   - 点击"保存"按钮

2. **编辑分类**
   - 在分类列表中点击"编辑"按钮
   - 修改分类信息
   - 点击"保存"按钮

3. **删除分类**
   - 在分类列表中点击"删除"按钮
   - 确认删除操作

4. **创建网站**
   - 点击"创建网站"按钮
   - 选择所属分类，填写网站名称、URL、图标、描述和排序
   - 点击"保存"按钮

5. **编辑网站**
   - 在网站列表中点击"编辑"按钮
   - 修改网站信息
   - 点击"保存"按钮

6. **删除网站**
   - 在网站列表中点击"删除"按钮
   - 确认删除操作

### 导航页面

1. **浏览网站**
   - 在分类导航中选择分类
   - 点击网站卡片访问对应网站

2. **搜索网站**
   - 在搜索框中输入关键词
   - 系统会实时筛选匹配的网站

## 安全注意事项

- 确保`data`目录设置了适当的访问权限，禁止直接访问
- 建议在生产环境中配置HTTPS
- 定期备份`data/navData.json`文件

## 开发说明

### 数据格式

```json
{
  "categories": [
    {
      "id": "1",
      "name": "开发工具",
      "icon": "💻",
      "sort": 1,
      "status": "active",
      "websites": [
        {
          "id": "1-1",
          "name": "GitHub",
          "url": "https://github.com",
          "icon": "🔧",
          "description": "代码托管平台",
          "sort": 1
        }
      ]
    }
  ]
}
```

### API接口

#### 分类API
- `GET /api/category.php` - 获取所有分类
- `POST /api/category.php` - 创建分类
- `PUT /api/category.php?id=1` - 更新分类
- `DELETE /api/category.php?id=1` - 删除分类

#### 网站API
- `GET /api/website.php` - 获取所有网站
- `GET /api/website.php?categoryId=1` - 获取分类下的网站
- `POST /api/website.php` - 创建网站
- `PUT /api/website.php?categoryId=1&websiteId=1-1` - 更新网站
- `DELETE /api/website.php?categoryId=1&websiteId=1-1` - 删除网站
- `SEARCH /api/website.php` - 搜索网站

## 许可证

MIT License

## 贡献

欢迎提交Issue和Pull Request！

## 更新日志

### v1.0.0 (2026-01-20)
- 初始版本发布
- 实现基本的分类管理和网站管理功能
- 支持搜索功能和响应式设计
- 包含完整的安全机制

## 联系方式

如有问题或建议，欢迎通过GitHub Issues反馈。