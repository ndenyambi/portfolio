> **Note:** This is an earlier iteration of my portfolio site, kept here for history. See my current portfolio at https://nde.ndetek.com.

# Modern Portfolio Website - Setup Guide

A modern, responsive portfolio website built with OOP PHP, Tailwind CSS, and smooth animations.

## Features

✨ **Clean URLs** - No `.php` extensions in URLs  
🎨 **Modern Design** - Built with Tailwind CSS  
📱 **Fully Responsive** - Works on all devices  
⚡ **Fast & Optimized** - Clean code structure  
🔒 **Secure** - Security headers and input validation  
🎭 **Smooth Animations** - Professional animations  
📧 **Contact Form** - Working contact form with email integration

## Project Structure

```
portfolio/
├── index.php                           # Entry point & router
├── .htaccess                           # Clean URLs configuration
├── classes/
│   ├── Router.php                      # Router class
│   ├── Data.php                        # Data management class
│   ├── controllers/
│   │   ├── BaseController.php          # Base controller
│   │   ├── HomeController.php          # Home page controller
│   │   ├── AboutController.php         # About page controller
│   │   ├── ContactController.php       # Contact page controller
│   │   ├── ServicesController.php      # Services page controller
│   │   └── ResumeController.php        # Resume page controller
│   └── views/
│       ├── layout.php                  # Main layout template
│       ├── home.php                    # Home page view
│       ├── about.php                   # About page view
│       ├── contact.php                 # Contact page view
│       └── 404.php                     # 404 error page
└── assets/
    ├── img/
    │   ├── nde.png                     # Your profile image
    │   └── favicons/                   # Favicon files
    └── docs/
        └── nfor_nde_resume.pdf         # Your resume PDF
```

## Installation

### 1. Prerequisites

- PHP 7.4 or higher
- Apache web server with mod_rewrite enabled
- Your existing assets folder (images, resume, etc.)

### 2. Setup Steps

1. **Create the folder structure:**

```bash
mkdir -p classes/controllers classes/views
```

2. **Copy all the PHP files to their respective locations** according to the project structure above.

3. **Enable mod_rewrite** (if not already enabled):

```bash
# On Ubuntu/Debian
sudo a2enmod rewrite
sudo systemctl restart apache2

# On other systems, check your Apache configuration
```

4. **Configure Apache to allow .htaccess:**

Edit your Apache configuration (usually in `/etc/apache2/sites-available/000-default.conf` or your virtual host file):

```apache
<Directory /var/www/html>
    AllowOverride All
    Require all granted
</Directory>
```

Then restart Apache:

```bash
sudo systemctl restart apache2
```

5. **Copy your existing assets:**

Keep your existing `assets` folder with all images, favicons, and resume PDF.

6. **Test the installation:**

Visit your website:

- `https://nde.ndetek.com/` - Home page
- `https://nde.ndetek.com/about` - About page
- `https://nde.ndetek.com/contact` - Contact page

## Configuration

### Email Settings

To configure the contact form email, edit `classes/controllers/ContactController.php`:

```php
// Line 30
$to = 'nfornde8@gmail.com'; // Change to your email
```

### Personal Information

All personal data is stored in `classes/Data.php`. Update the following methods:

- `getPersonalInfo()` - Your personal details
- `getSocials()` - Your social media links
- `getSkills()` - Your technical skills
- `getEducation()` - Your education history
- `getExperience()` - Your work experience
- `getServices()` - Services you offer

## Routes

The application uses the following routes:

| Route          | Controller               | Description                            |
| -------------- | ------------------------ | -------------------------------------- |
| `/`            | HomeController           | Home page                              |
| `/about`       | AboutController          | About page with education & experience |
| `/contact`     | ContactController        | Contact page with form                 |
| `/api/contact` | ContactController@submit | Contact form submission endpoint       |

## Customization

### Colors

The color scheme uses Tailwind CSS. Main colors are defined in `classes/views/layout.php`:

```javascript
colors: {
    primary: '#3B82F6',    // Blue
    secondary: '#8B5CF6',  // Purple
    dark: '#0F172A',       // Dark gray
    light: '#F8FAFC'       // Light gray
}
```

### Adding New Pages

1. Create a new controller in `classes/controllers/`:

```php
<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class NewPageController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'New Page - Nfor Nde Nyambi',
            'currentPage' => 'newpage'
        ];
        $this->view('newpage', $data);
    }
}
```

2. Create a new view in `classes/views/newpage.php`

3. Add the route in `index.php`:

```php
$router->add('/newpage', 'NewPageController@index');
```

4. Add navigation link in `classes/views/layout.php`

## Troubleshooting

### Clean URLs not working

1. Make sure mod_rewrite is enabled
2. Check that `.htaccess` is in the root directory
3. Verify Apache configuration allows `.htaccess` overrides

### 404 errors on all pages

1. Check that `index.php` is in the root directory
2. Verify the classes folder structure is correct
3. Check file permissions (755 for directories, 644 for files)

### Contact form not sending emails

1. Check PHP mail configuration
2. Consider using a library like PHPMailer for better email delivery
3. Check spam folders
4. Verify email address in ContactController

### Styles not loading

1. Make sure you have internet connection (Tailwind CSS loads from CDN)
2. Check browser console for errors
3. Clear browser cache

## Performance Tips

1. **Enable Gzip compression** in Apache:

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

2. **Enable caching** - Already configured in `.htaccess`

3. **Optimize images** - Compress your profile image and assets

4. **Consider using a CDN** for Font Awesome and Tailwind CSS in production

## Security

The application includes:

- Security headers (HSTS, X-Frame-Options, etc.)
- Input sanitization
- HTTPS enforcement (in .htaccess)
- XSS protection
- CSRF protection recommended for production

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Credits

- **Framework**: Custom OOP PHP
- **CSS**: Tailwind CSS
- **Icons**: Font Awesome
- **Fonts**: Google Fonts (Inter)

## License

Personal use. All rights reserved.

## Support

For questions or issues, contact: nfornde8@gmail.com

---

Built with ❤️ by Nfor Nde Nyambi
