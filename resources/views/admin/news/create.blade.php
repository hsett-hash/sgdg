@extends('admin.layout')

@section('title', 'Create News Article')
@section('page-title', 'Create New Article')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-plus mr-1"></i>
            Create New Article
        </h3>
    </div>
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="title">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" required 
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" placeholder="Enter article title">
                @error('title')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="excerpt">Excerpt</label>
                <textarea name="excerpt" id="excerpt" rows="3" 
                    class="form-control @error('excerpt') is-invalid @enderror"
                    placeholder="Short description of the article (optional)">{{ old('excerpt') }}</textarea>
                <small class="form-text text-muted">A brief summary that will appear in listings.</small>
                @error('excerpt')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Content <span class="text-danger">*</span></label>
                <textarea name="content" id="content" rows="15" required 
                    class="form-control @error('content') is-invalid @enderror"
                    placeholder="Write your article content here...">{{ old('content') }}</textarea>
                @error('content')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Featured Image</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" name="image" id="image" accept="image/*" 
                            class="custom-file-input @error('image') is-invalid @enderror">
                        <label class="custom-file-label" for="image">Choose file</label>
                    </div>
                </div>
                <small class="form-text text-muted">Max: 5MB | Formats: JPEG, PNG, JPG, GIF, WEBP</small>
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div id="image-preview" class="mt-3" style="display: none;">
                    <img id="preview-img" src="" alt="Preview" class="img-fluid" style="max-width: 300px; border-radius: 4px;">
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-switch">
                    <input type="checkbox" name="is_published" value="1" id="is_published" 
                        class="custom-control-input" {{ old('is_published') ? 'checked' : '' }}>
                    <label class="custom-control-label" for="is_published">
                        Publish immediately
                    </label>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Create Article
            </button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-default">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // File input label
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
    });

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('image-preview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            document.getElementById('image-preview').style.display = 'none';
        }
    });
</script>
@endpush
