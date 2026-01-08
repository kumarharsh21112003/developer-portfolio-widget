# Developer Portfolio Widget

A lightweight, customizable portfolio widget for WordPress sites. Built with **JavaScript**, **PHP**, **HTML**, and **CSS**.

![License](https://img.shields.io/badge/license-GPL--3.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)

## ✨ Features

- 🎨 Fully customizable design
- 📱 Responsive layout (mobile-friendly)
- ⚡ Lightweight and fast loading
- 🔧 Easy WordPress integration
- 🌙 Dark mode support
- 📊 GitHub stats integration

## 🚀 Installation

### Manual Installation

1. Download the plugin files
2. Upload to `/wp-content/plugins/developer-portfolio-widget/`
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Add the widget to your sidebar or use the shortcode

### Using Shortcode

```php
[dev_portfolio
    name="Kumar Harsh"
    title="Full Stack Developer"
    github="kumarharsh"
    theme="dark"
]
```

## 📖 Usage

### Basic Usage

```php
<?php
// In your WordPress theme
echo do_shortcode('[dev_portfolio name="Your Name" github="username"]');
?>
```

### With Options

```php
<?php
$options = array(
    'name' => 'Kumar Harsh',
    'title' => 'JavaScript Developer | PHP Developer',
    'github' => 'kumarharsh',
    'linkedin' => 'kumar-harsh-99b4982b1',
    'skills' => 'JavaScript, PHP, MySQL, WordPress',
    'theme' => 'dark'
);

dev_portfolio_render($options);
?>
```

## ⚙️ Configuration Options

| Option       | Type    | Default | Description              |
| ------------ | ------- | ------- | ------------------------ |
| `name`       | string  | ''      | Developer name           |
| `title`      | string  | ''      | Job title/role           |
| `github`     | string  | ''      | GitHub username          |
| `linkedin`   | string  | ''      | LinkedIn profile ID      |
| `skills`     | string  | ''      | Comma-separated skills   |
| `theme`      | string  | 'light' | Theme: 'light' or 'dark' |
| `show_stats` | boolean | true    | Show GitHub stats        |

## 🛠️ Tech Stack

- **PHP 7.4+** - Backend logic
- **JavaScript (ES6+)** - Interactive features
- **CSS3** - Styling with CSS variables
- **WordPress API** - Plugin integration
- **GitHub API** - Fetch repository stats

## 📁 File Structure

```
developer-portfolio-widget/
├── developer-portfolio-widget.php   # Main plugin file
├── includes/
│   ├── class-widget.php              # Widget class
│   └── class-api.php                 # GitHub API handler
├── assets/
│   ├── css/
│   │   └── style.css                 # Widget styles
│   └── js/
│       └── widget.js                 # JavaScript functionality
├── templates/
│   └── widget-template.php           # Widget HTML template
├── package.json
└── README.md
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 Changelog

### v1.0.0

- Initial release
- Basic portfolio widget functionality
- GitHub stats integration
- Dark mode support

## 📄 License

This project is licensed under the GPL-3.0 License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Kumar Harsh**

- GitHub: [@kumarharsh21112003](https://github.com/kumarharsh21112003)
- LinkedIn: [kumar-harsh-99b4982b1](https://linkedin.com/in/kumar-harsh-99b4982b1)

---

Made with ❤️ for the WordPress community
