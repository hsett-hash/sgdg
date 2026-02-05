# AWS S3 Image Storage Setup Guide

This guide explains how to use AWS S3 for storing and serving images on your Laravel website.

## Prerequisites

1. AWS Account with S3 access
2. S3 Bucket created
3. IAM user with S3 permissions

## Configuration

### 1. Environment Variables

Add these variables to your `.env` file:

```env
AWS_ACCESS_KEY_ID=your_access_key_here
AWS_SECRET_ACCESS_KEY=your_secret_key_here
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket-name
AWS_URL=https://your-bucket-name.s3.amazonaws.com
AWS_ROOT=  # Optional: root folder in bucket (leave empty for root)
```

### 2. S3 Bucket Setup

1. Create an S3 bucket in your AWS Console
2. Configure bucket permissions:
   - **Public Access**: Enable public read access for images (or use CloudFront CDN)
   - **CORS**: If uploading from browser, configure CORS settings
   - **Bucket Policy**: Add policy to allow public read access:

```json
{
    "Version": "2012-10-17",
    "Statement": [
        {
            "Sid": "PublicReadGetObject",
            "Effect": "Allow",
            "Principal": "*",
            "Action": "s3:GetObject",
            "Resource": "arn:aws:s3:::your-bucket-name/*"
        }
    ]
}
```

## Usage

### In Blade Templates

#### Display an Image from S3

```blade
{{-- Simple usage --}}
<img src="{{ s3_image_url('home/hero-image.jpg') }}" alt="Hero Image">

{{-- With existence check --}}
@if(s3_image_exists('home/hero-image.jpg'))
    <img src="{{ s3_image_url('home/hero-image.jpg') }}" alt="Hero Image">
@else
    <img src="/images/default-hero.jpg" alt="Default Hero">
@endif

{{-- Using Storage facade directly --}}
<img src="{{ Storage::disk('s3')->url('home/hero-image.jpg') }}" alt="Hero Image">
```

#### Folder Structure in S3

Organize your images in folders:
- `home/` - Home page images
- `about/` - About page images
- `projects/` - Project images
- `gallery/` - Gallery images
- `team/` - Team member photos

### In Controllers

#### Upload an Image

```php
use App\Services\S3ImageService;
use Illuminate\Http\Request;

public function store(Request $request, S3ImageService $s3Service)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
    ]);

    // Upload to S3
    $path = $s3Service->uploadImage(
        $request->file('image'),
        'home', // folder name
        'hero-image.jpg' // optional custom filename
    );

    if ($path) {
        $url = $s3Service->getImageUrl($path);
        // Save $path or $url to database
        return redirect()->back()->with('success', 'Image uploaded!');
    }

    return redirect()->back()->with('error', 'Upload failed!');
}
```

#### Upload Multiple Images

```php
$paths = $s3Service->uploadMultipleImages(
    $request->file('images'),
    'gallery'
);
```

#### Delete an Image

```php
$deleted = $s3Service->deleteImage('home/hero-image.jpg');
```

### Using API Endpoints

The application includes API endpoints for image operations:

#### Upload Single Image

```bash
POST /api/images/upload
Content-Type: multipart/form-data

{
    "image": <file>,
    "folder": "home" // optional
}
```

#### Upload Multiple Images

```bash
POST /api/images/upload-multiple
Content-Type: multipart/form-data

{
    "images": [<file1>, <file2>, ...],
    "folder": "gallery" // optional
}
```

#### Delete Image

```bash
DELETE /api/images/delete
Content-Type: application/json

{
    "path": "home/hero-image.jpg"
}
```

## Helper Functions

### `s3_image_url($path)`

Returns the full URL of an image stored in S3.

```php
$url = s3_image_url('home/hero-image.jpg');
// Returns: https://your-bucket.s3.amazonaws.com/home/hero-image.jpg
```

### `s3_image_exists($path)`

Checks if an image exists in S3.

```php
if (s3_image_exists('home/hero-image.jpg')) {
    // Image exists
}
```

## Service Class Methods

### `S3ImageService`

Located at `app/Services/S3ImageService.php`

#### Methods:

- `uploadImage(UploadedFile $file, string $folder, ?string $filename = null): string|false`
- `getImageUrl(string $path): string`
- `deleteImage(string $path): bool`
- `imageExists(string $path): bool`
- `uploadMultipleImages(array $files, string $folder): array`

## Example: Complete Upload Form

```blade
<form action="{{ route('images.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="image" accept="image/*" required>
    <input type="text" name="folder" value="home" placeholder="Folder name">
    <button type="submit">Upload</button>
</form>
```

## Security Considerations

1. **Authentication**: Add authentication middleware to upload routes:
   ```php
   Route::middleware('auth')->group(function () {
       Route::post('/api/images/upload', [ImageController::class, 'upload']);
   });
   ```

2. **Validation**: Always validate file types and sizes
3. **File Naming**: Use unique filenames to prevent overwrites
4. **CDN**: Consider using CloudFront for better performance
5. **Permissions**: Use IAM roles with least privilege principle

## Troubleshooting

### Images not displaying

1. Check bucket permissions (public read access)
2. Verify AWS credentials in `.env`
3. Check bucket region matches `AWS_DEFAULT_REGION`
4. Verify the file path is correct

### Upload fails

1. Check file size limits (default: 5MB)
2. Verify file type is allowed (jpeg, png, jpg, gif, webp)
3. Check AWS credentials and permissions
4. Review Laravel logs: `storage/logs/laravel.log`

## Best Practices

1. **Organize by folders**: Use folders to organize images (home, about, projects, etc.)
2. **Optimize images**: Compress images before uploading
3. **Use CDN**: Consider CloudFront for global distribution
4. **Backup**: Regularly backup important images
5. **Versioning**: Enable S3 versioning for important assets
6. **Lifecycle policies**: Set up lifecycle policies to manage old images

## Folder Structure Example

```
your-bucket/
├── home/
│   ├── hero-image.jpg
│   ├── banner.jpg
│   └── logo.png
├── about/
│   ├── team-photo.jpg
│   └── office.jpg
├── projects/
│   ├── project-1/
│   │   ├── main.jpg
│   │   └── gallery/
│   │       ├── img1.jpg
│   │       └── img2.jpg
│   └── project-2/
│       └── main.jpg
└── gallery/
    ├── image1.jpg
    └── image2.jpg
```
