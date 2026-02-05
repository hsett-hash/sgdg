@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Info boxes -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-newspaper"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total News</span>
                <span class="info-box-number">{{ \App\Models\News::count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Published</span>
                <span class="info-box-number">{{ \App\Models\News::where('is_published', true)->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-edit"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Drafts</span>
                <span class="info-box-number">{{ \App\Models\News::where('is_published', false)->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Users</span>
                <span class="info-box-number">{{ \App\Models\User::count() }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Main row -->
<div class="row">
    <section class="col-lg-12 connectedSortable">
        <!-- Recent News -->
        <div class="card">
            <div class="card-header border-transparent">
                <h3 class="card-title">
                    <i class="fas fa-newspaper mr-1"></i>
                    Recent News Articles
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Create New
                    </a>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @php
                    $recentNews = \App\Models\News::orderBy('created_at', 'desc')->limit(10)->get();
                @endphp
                @if($recentNews->count() > 0)
                    <div class="table-responsive">
                        <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Author</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentNews as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.news.edit', $item->id) }}" class="text-primary">
                                                {{ Str::limit($item->title, 50) }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($item->is_published)
                                                <span class="badge badge-success">Published</span>
                                            @else
                                                <span class="badge badge-warning">Draft</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-newspaper fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No news articles yet.</p>
                        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Your First Article
                        </a>
                    </div>
                @endif
            </div>
            <div class="card-footer clearfix">
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-secondary float-right">
                    View All News <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </section>
</div>

<!-- Quick Stats -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-1"></i>
                    Publishing Statistics
                </h3>
            </div>
            <div class="card-body">
                @php
                    $total = \App\Models\News::count();
                    $published = \App\Models\News::where('is_published', true)->count();
                    $drafts = \App\Models\News::where('is_published', false)->count();
                    $publishedPercent = $total > 0 ? round(($published / $total) * 100) : 0;
                    $draftsPercent = $total > 0 ? round(($drafts / $total) * 100) : 0;
                @endphp
                <div class="progress-group">
                    Published Articles
                    <span class="float-right"><b>{{ $published }}</b>/{{ $total }}</span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: {{ $publishedPercent }}%"></div>
                    </div>
                </div>
                <div class="progress-group">
                    Draft Articles
                    <span class="float-right"><b>{{ $drafts }}</b>/{{ $total }}</span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-warning" style="width: {{ $draftsPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bolt mr-1"></i>
                    Quick Actions
                </h3>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-block mb-2">
                    <i class="fas fa-plus"></i> Create New Article
                </a>
                <a href="{{ route('admin.news.index') }}" class="btn btn-info btn-block mb-2">
                    <i class="fas fa-list"></i> Manage All Articles
                </a>
                <a href="{{ route('news.index') }}" target="_blank" class="btn btn-success btn-block">
                    <i class="fas fa-external-link-alt"></i> View Public News Page
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
