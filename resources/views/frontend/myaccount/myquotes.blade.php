@extends('layouts.frontend')

@section('content')
<main class="main-container myquotearea bg-light">
    <div class="myaccount-wrap py-4">
        <div class="container">
            <div class="myaccount-content-block row">
                <div class="col-md-3">
                    @include('frontend.myaccount.leftsidebar')
                </div>

                <div class="col-md-9">
                    <div class="right-con quote-con">
                        <!-- Page Header -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h2 class="h4 mb-0 pt-0 text-dark font-weight-bold">
                                        <i class="icon-quote-right mr-2 text-primary"></i>My Quotes
                                    </h2>
                                    <small class="text-muted">View and manage your quote requests</small>
                                </div>
                                <form method="GET" class="form-inline">
                                    <div class="input-group input-group-sm">
                                        <input
                                            type="text"
                                            name="search"
                                            value="{{ request('search') }}"
                                            class="form-control search-input"
                                            placeholder="Search product...">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary search-btn" type="submit">
                                                <i class="icon-search mx-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                            <div class="card-body">
                                @forelse($quotelist as $quote)
                                    @if($loop->first)
                                        <div class="table-responsive">
                                            <table class="table table-hover quotes-table">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Quote ID</th>
                                                        <th>Name</th>
                                                        <th width="40%">Items</th>
                                                        <th class="text-center">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                    @endif
                                                <tr class="quote-row">
                                                    <td class="text-nowrap">{{ formatDate($quote->created_at) }}</td>
                                                    <td class="text-nowrap">
                                                        <span class="font-weight-bold text-info">{{ $quote->quoteno }}</span>
                                                    </td>
                                                    <td class="text-nowrap">{{ $quote->firstname }} {{ $quote->lastname }}</td>
                                                    <td>
                                                        @forelse($quote->quoteItems as $item)
                                                            <span class="d-block mb-1 item-name">
                                                                <i class="icon-box text-muted mr-2"></i>
                                                                {{ Str::limit($item->product->productname, 40) }}
                                                            </span>
                                                        @empty
                                                            <span class="text-muted">
                                                                <i class="icon-inbox mr-2"></i>No items
                                                            </span>
                                                        @endforelse
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('myquotedetail', $quote->id) }}"
                                                           class="btn btn-sm btn-outline-primary action-btn">
                                                            <i class="icon-eye mr-1"></i>View
                                                        </a>
                                                    </td>
                                                </tr>
                                    @if($loop->last)
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                @empty
                                    <div class="text-center py-4 bg-white rounded">
                                        <i class="icon-file-invoice fa-2x text-muted mb-3 display-4"></i>
                                        <h6 class="text-muted mb-0 pt-2">No quotes yet</h6>
                                        <small class="text-muted mb-3 d-block">Your quote requests will appear here once you submit them</small>
                                        <a href="{{ route('store') }}" class="btn btn-primary btn-sm">
                                            <i class="icon-plus mr-1"></i>Request Quote
                                        </a>
                                    </div>
                                @endforelse

                                @if($quotelist->count() > 0)
                                    <div class="mt-3">
                                        {{ $quotelist->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

<script>
$(document).ready(function() {
    // Handle search form submission
    $('form[method="GET"]').on('submit', function(e) {
        var searchInput = $(this).find('input[name="search"]');
        var searchValue = searchInput.val().trim();

        // Clear search if empty
        if (searchValue === '') {
            searchInput.val('');
            // Remove search parameter from URL
            var url = window.location.href.split('?')[0];
            window.history.replaceState({}, document.title, url);
        }
    });

    // Handle search input clear on escape key
    $(document).on('keydown', 'input[name="search"]', function(e) {
        if (e.key === 'Escape') {
            $(this).val('');
            $(this).closest('form').submit();
        }
    });
});
</script>

<style>
.bg-light {
    background-color: #f8f9fa !important;
}

.page-header {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    margin-bottom: 1.5rem;
}

.search-input {
    border-radius: 6px 0 0 6px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
}

.search-btn {
    border-radius: 0 6px 6px 0;
    font-weight: 500;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.quotes-table {
    border-radius: 8px;
    overflow: hidden;
}

.quotes-table thead th {
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
}

.quote-row {
    transition: all 0.2s ease;
}

.quote-row:hover {
    background-color: #f8f9fa;
    transform: translateX(2px);
}

.item-name {
    font-size: 0.875rem;
    color: #6c757d;
    transition: color 0.2s ease;
}

.item-name:hover {
    color: #007bff;
}

.action-btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.empty-state {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.empty-state:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

@media (max-width: 768px) {
    .page-header {
        padding: 1rem;
    }

    .page-header .form-inline {
        margin-top: 1rem;
        width: 100%;
    }

    .input-group {
        width: 100%;
    }
}
</style>
