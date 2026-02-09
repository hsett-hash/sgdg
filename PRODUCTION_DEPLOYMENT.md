# Production Server Deployment Checklist

## ✅ Code is Production-Ready

Your image storage code is **production-ready** and will work on your production server. Here's what you need to do:

## 🔧 Production Server Setup Steps

### 1. Configure Environment Variables (.env)

On your production server, add these to your `.env` file:

```env
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-production-domain.com

# AWS S3 Configuration
AWS_ACCESS_KEY_ID=your_production_aws_access_key
AWS_SECRET_ACCESS_KEY=your_production_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=gn-sgdg-bucket
AWS_URL=https://gn-sgdg-bucket.s3.amazonaws.com
```

**Important**: 
- Use **production AWS credentials** (not development keys)
- Set `APP_DEBUG=false` for security
- Set `APP_URL` to your actual production domain

### 2. Run Required Commands on Production Server

SSH into your production server and run:

```bash
# Install dependencies
composer install --no-dev --optimize-autoloader

# Create storage link (if using local fallback)
php artisan storage:link

# Clear and cache config
php artisan config:clear
php artisan config:cache

# Clear and cache routes
php artisan route:clear
php artisan route:cache

# Clear and cache views
php artisan view:clear
php artisan view:cache
```

### 3. Set File Permissions

Ensure proper permissions on your production server:

```bash
# Set ownership (adjust user/group as needed)
sudo chown -R www-data:www-data storage bootstrap/cache

# Set directory permissions
sudo chmod -R 775 storage bootstrap/cache

# Set file permissions
sudo chmod -R 644 storage bootstrap/cache
```

### 4. Verify S3 Bucket Configuration

In AWS Console, verify your `gn-sgdg-bucket`:

1. **Bucket exists** and is in the correct region
2. **Public read access** is enabled (or use CloudFront CDN)
3. **Bucket policy** allows public read:
   ```json
   {
       "Version": "2012-10-17",
       "Statement": [
           {
               "Sid": "PublicReadGetObject",
               "Effect": "Allow",
               "Principal": "*",
               "Action": "s3:GetObject",
               "Resource": "arn:aws:s3:::gn-sgdg-bucket/*"
           }
       ]
   }
   ```
4. **CORS configuration** (if uploading from browser):
   ```json
   [
       {
           "AllowedHeaders": ["*"],
           "AllowedMethods": ["GET", "PUT", "POST", "DELETE"],
           "AllowedOrigins": ["https://your-production-domain.com"],
           "ExposeHeaders": []
       }
   ]
   ```

### 5. Test Image Upload

After deployment, test:

1. **Upload an image** through admin panel (`/admin/news/create`)
2. **Check S3 bucket** - verify image appears in `gn-sgdg-bucket/news/` folder
3. **View the image** - check if it displays correctly on the website
4. **Check logs** - review `storage/logs/laravel.log` for any errors

## 🔒 Security Checklist

- [ ] `APP_DEBUG=false` in production
- [ ] AWS credentials are secure (not in git)
- [ ] `.env` file is not publicly accessible
- [ ] S3 bucket has proper IAM permissions (least privilege)
- [ ] File upload size limits are appropriate (currently 5MB)
- [ ] Only image file types are allowed (jpeg, png, jpg, gif, webp)

## 🚀 How It Works in Production

### With S3 Configured:
1. User uploads image → **Stored in S3 bucket `gn-sgdg-bucket`**
2. Database stores path: `news/abc123.jpg`
3. Image URL: `https://gn-sgdg-bucket.s3.amazonaws.com/news/abc123.jpg`
4. ✅ **Images are served from S3** (fast, scalable)

### Without S3 (Fallback):
1. User uploads image → **Stored in `storage/app/public/news/`**
2. Database stores path: `local:news/abc123.jpg`
3. Image URL: `https://your-domain.com/storage/news/abc123.jpg`
4. ✅ **Images are served from your server** (requires storage link)

## 📝 Production Notes

### Advantages of Using S3:
- ✅ **Scalable**: No server storage limits
- ✅ **Fast**: CDN-ready, global distribution
- ✅ **Reliable**: AWS infrastructure
- ✅ **Cost-effective**: Pay only for what you use
- ✅ **Backup**: Images are safe in cloud storage

### If S3 Fails:
- ✅ **Automatic fallback** to local storage
- ✅ **No errors** - system continues working
- ✅ **Logs warning** for debugging

## 🐛 Troubleshooting Production Issues

### Images Not Uploading:
1. Check AWS credentials in `.env`
2. Verify bucket name: `gn-sgdg-bucket`
3. Check bucket region matches `AWS_DEFAULT_REGION`
4. Review `storage/logs/laravel.log` for errors
5. Verify IAM user has `s3:PutObject` permission

### Images Not Displaying:
1. Check bucket has public read access
2. Verify bucket policy allows `s3:GetObject`
3. Check image URL in browser (should be S3 URL)
4. Verify CORS settings if uploading from browser

### Local Storage Fallback Issues:
1. Run `php artisan storage:link`
2. Check `storage/app/public/` folder permissions
3. Verify `public/storage` symbolic link exists
4. Check web server can read files

## ✅ Final Checklist Before Going Live

- [ ] AWS credentials configured in `.env`
- [ ] S3 bucket `gn-sgdg-bucket` exists and is accessible
- [ ] Bucket has public read permissions
- [ ] Test upload works
- [ ] Test image display works
- [ ] Logs are being monitored
- [ ] Backup strategy in place
- [ ] File permissions set correctly

## 🎯 Summary

**YES, your code is production-ready!** 

The system will:
- ✅ Store images in S3 bucket `gn-sgdg-bucket` when configured
- ✅ Automatically fallback to local storage if S3 fails
- ✅ Handle errors gracefully
- ✅ Work reliably in production environment

Just make sure to:
1. Configure AWS credentials in production `.env`
2. Set up S3 bucket permissions
3. Run `php artisan storage:link` (for fallback)
4. Test upload and display after deployment
