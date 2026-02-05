# Admin Panel Setup Guide

## Overview

The admin panel allows you to manage news/blog articles with image uploads to AWS S3. Access it at `/admin`.

## Initial Setup

### 1. Create an Admin User

You need to create a user account to access the admin panel. You can do this via Laravel Tinker:

```bash
php artisan tinker
```

Then run:

```php
$user = new App\Models\User();
$user->name = 'Admin User';
$user->email = 'admin@example.com';
$user->password = bcrypt('your-secure-password');
$user->save();
```

Or use a seeder:

```bash
php artisan make:seeder AdminUserSeeder
```

Then in `database/seeders/AdminUserSeeder.php`:

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sgdg.local',
            'password' => Hash::make('password'),
        ]);
    }
}
```

Run the seeder:

```bash
php artisan db:seed --class=AdminUserSeeder
```

### 2. Configure AWS S3

Make sure your `.env` file has AWS credentials configured:

```env
AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket-name
AWS_URL=https://your-bucket-name.s3.amazonaws.com
```

See `S3_IMAGE_SETUP.md` for detailed S3 configuration.

## Accessing the Admin Panel

1. Navigate to `/admin` in your browser
2. Login with your admin credentials
3. You'll be redirected to the dashboard

## Admin Features

### Dashboard (`/admin/dashboard`)
- Overview statistics (Total news, Published, Drafts)
- Recent news articles
- Quick access to create new articles

### News Management (`/admin/news`)

#### Create New Article
1. Click "Create New Article" or navigate to `/admin/news/create`
2. Fill in:
   - **Title** (required): Article title
   - **Excerpt** (optional): Short description
   - **Content** (required): Full article content
   - **Featured Image** (optional): Upload image to S3
   - **Publish immediately**: Check to publish right away
3. Click "Create Article"

#### Edit Article
1. Go to `/admin/news`
2. Click the edit icon on any article
3. Make your changes
4. Click "Update Article"

#### Delete Article
1. Go to `/admin/news`
2. Click the delete icon on any article
3. Confirm deletion
4. The article and its image (if any) will be deleted from S3

#### View Article
- Click the view icon to see the article on the public site
- Or visit `/news/{slug}` directly

## Public News Pages

### News Listing (`/news`)
- Displays all published news articles
- Grid layout with featured images
- Pagination support

### Single News Page (`/news/{slug}`)
- Full article view
- Related articles section
- Back to news listing link

## Routes

### Admin Routes (Protected)
- `GET /admin` → Redirects to login
- `GET /admin/login` → Login page
- `POST /admin/login` → Process login
- `POST /admin/logout` → Logout
- `GET /admin/dashboard` → Admin dashboard
- `GET /admin/news` → News list
- `GET /admin/news/create` → Create form
- `POST /admin/news` → Store new article
- `GET /admin/news/{id}/edit` → Edit form
- `PUT /admin/news/{id}` → Update article
- `DELETE /admin/news/{id}` → Delete article

### Public Routes
- `GET /news` → News listing
- `GET /news/{slug}` → Single news article

## Features

### Image Upload
- Images are automatically uploaded to S3 in the `news/` folder
- Supported formats: JPEG, PNG, JPG, GIF, WEBP
- Max file size: 5MB
- Old images are automatically deleted when replaced

### Publishing
- Articles can be saved as drafts
- Published articles appear on the public news page
- `published_at` timestamp is set when published

### Slug Generation
- Slugs are automatically generated from titles
- Unique slugs are ensured (appends number if duplicate)
- Slugs are updated if title changes

## Security

### Authentication
- Admin routes are protected with `auth` middleware
- Login uses Laravel's built-in authentication
- Sessions are used for authentication

### Recommendations
1. Use strong passwords for admin accounts
2. Consider adding role-based permissions
3. Enable HTTPS in production
4. Regularly update Laravel and dependencies
5. Consider rate limiting for login attempts

## Troubleshooting

### Can't login
- Verify user exists in database
- Check password is correct
- Clear browser cookies/session
- Check Laravel logs: `storage/logs/laravel.log`

### Images not uploading
- Verify AWS credentials in `.env`
- Check S3 bucket permissions
- Review file size limits
- Check Laravel logs for errors

### Articles not appearing
- Ensure article is published (`is_published = true`)
- Check `published_at` is set
- Verify you're viewing the public route (`/news`)

## Next Steps

Consider adding:
- Rich text editor (TinyMCE, CKEditor, etc.)
- Image cropping/resizing
- Categories/Tags for news
- SEO meta fields
- Scheduled publishing
- Email notifications
- Activity logs
