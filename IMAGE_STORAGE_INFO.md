# Image Storage Information

## Where Images Are Stored

Your application stores images in **two possible locations** depending on configuration:

### 1. AWS S3 Bucket (Primary - When Configured)
- **Bucket Name**: `gn-sgdg-bucket`
- **Location**: AWS S3 Cloud Storage
- **Path Format**: `{folder}/{filename}` (e.g., `news/abc123.jpg`)
- **URL Format**: `https://gn-sgdg-bucket.s3.amazonaws.com/{folder}/{filename}`

**When S3 is used:**
- AWS credentials are configured in `.env` file
- Images are stored directly in the S3 bucket
- Images are accessible via public URLs from S3

### 2. Local Storage (Fallback - When S3 Not Configured)
- **Location**: `storage/app/public/` directory on your server
- **Path Format**: `local:{folder}/{filename}` (e.g., `local:news/abc123.jpg`)
- **URL Format**: `http://your-domain.com/storage/{folder}/{filename}`

**When local storage is used:**
- S3 credentials are missing or invalid
- Images are stored in `storage/app/public/` folder
- Requires symbolic link: `public/storage` → `storage/app/public`
- Paths are prefixed with `local:` in the database

## How to Check Where Your Images Are Stored

### Check Database
Look at the `image_path` column in your `news` table:
- **S3 images**: Path looks like `news/abc123.jpg` (no prefix)
- **Local images**: Path looks like `local:news/abc123.jpg` (has `local:` prefix)

### Check Storage Location
1. **S3 Images**: Check your AWS S3 Console → `gn-sgdg-bucket` bucket
2. **Local Images**: Check `storage/app/public/` directory on your server

## Current Configuration

To use S3 bucket `gn-sgdg-bucket`, add these to your `.env` file:

```env
AWS_ACCESS_KEY_ID=your_aws_access_key
AWS_SECRET_ACCESS_KEY=your_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=gn-sgdg-bucket
AWS_URL=https://gn-sgdg-bucket.s3.amazonaws.com
```

**Note**: Replace `your_aws_access_key` and `your_aws_secret_key` with your actual AWS credentials.

## Troubleshooting: Images Not Showing

### If Using S3:
1. ✅ Check AWS credentials in `.env` file
2. ✅ Verify bucket name is correct: `gn-sgdg-bucket`
3. ✅ Check bucket region matches `AWS_DEFAULT_REGION`
4. ✅ Verify bucket has public read permissions
5. ✅ Check bucket policy allows `s3:GetObject` action

### If Using Local Storage:
1. ✅ Run `php artisan storage:link` to create symbolic link
2. ✅ Check `storage/app/public/` folder exists and has write permissions
3. ✅ Verify `public/storage` symbolic link exists
4. ✅ Check file permissions (should be readable by web server)

## Image Paths in Database

The `image_path` column in the `news` table stores:
- **S3**: `news/filename.jpg` (stored in S3 bucket)
- **Local**: `local:news/filename.jpg` (stored in `storage/app/public/news/`)

The application automatically detects the prefix and generates the correct URL.

## Migration from Local to S3

If you have local images and want to move them to S3:

1. Configure S3 credentials in `.env`
2. Upload new images (they'll go to S3 automatically)
3. For existing local images, you can:
   - Re-upload them through the admin panel, OR
   - Write a migration script to upload existing files to S3

## Folder Structure

Images are organized in folders:
- `news/` - News article images
- `home/` - Home page images
- `about/` - About page images
- `projects/` - Project images
- `gallery/` - Gallery images

Each folder can contain multiple image files.
