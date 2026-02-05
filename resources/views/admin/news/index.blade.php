@extends('admin.layout')

@section('title', 'News Management')
@section('page-title', 'News & Blog Management')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list mr-1"></i>
            All News Articles
        </h3>
        <div class="card-tools">
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create New Article
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th style="width: 120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $index => $item)
                        <tr>
                            <td>{{ $news->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ Str::limit($item->title, 50) }}</strong>
                                @if($item->excerpt)
                                    <br><small class="text-muted">{{ Str::limit($item->excerpt, 60) }}</small>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $item->user->name }}
                                </small>
                            </td>
                            <td>
                                @if($item->is_published)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-warning">Draft</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="far fa-calendar"></i> {{ $item->created_at->format('M d, Y') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('news.show', $item->slug) }}" target="_blank" 
                                        class="btn btn-sm btn-info" title="View" data-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.news.edit', $item->id) }}" 
                                        class="btn btn-sm btn-primary" title="Edit" data-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" 
                                        class="d-inline" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" data-toggle="tooltip">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-newspaper fa-3x text-gray-300 mb-3"></i>
                                <p class="text-muted">No news articles found.</p>
                                <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create Your First Article
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($news->hasPages())
        <div class="card-footer clearfix">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
