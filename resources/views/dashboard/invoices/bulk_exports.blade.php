@extends('dashboard.layouts.default')
@section('title', 'Bulk Downloads')
@section('page_heading', 'Bulk Downloads')

@section('content')
<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <a href="{{ route('invoices.index') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Master Invoices
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="download" class="w-5 h-5"></i>
                Bulk Downloads
            </h1>
            <p class="text-sm text-gray-500 mt-1">Generated bulk invoice zip files (auto deleted after 2 days)</p>
        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                <tr class="text-left text-sm text-gray-600 border-b">
                    <th class="py-2 pr-4">Invoice</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2 pr-4">Filter Status</th>
                    <th class="py-2 pr-4">Progress</th>
                    <th class="py-2 pr-4">Created</th>
                    <th class="py-2 pr-4">Expires</th>
                    <th class="py-2 pr-4">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($exports as $ex)
                    @php
                        $inv = $ex->invoice;
                        $total = (int) ($ex->total ?? 0);
                        $processed = (int) ($ex->processed ?? 0);
                        $pct = $total > 0 ? min(100, (int) round(($processed / $total) * 100)) : 0;
                    @endphp
                    <tr class="border-b text-sm">
                        <td class="py-3 pr-4">
                            <div class="font-medium">{{ $inv?->title ?? ('Invoice #'.$ex->invoice_id) }}</div>
                            <div class="text-gray-500">{{ $inv?->code ?? '' }}</div>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="status-badge {{ $ex->status === 'ready' ? 'success' : ($ex->status === 'failed' ? 'danger' : 'warning') }}">
                                {{ $ex->status }}
                            </span>
                            @if(!empty($ex->error))
                                <div class="text-xs text-red-600 mt-1">{{ $ex->error }}</div>
                            @endif
                        </td>
                        <td class="py-3 pr-4">
                            @php
                                $filterOptions = \App\Models\InvoiceStudent::getStatusOptions();
                                $filterStatus = (string) ($ex->filter_status ?? 'all');
                                $filterLabel = $filterStatus === 'all'
                                    ? 'All'
                                    : ($filterOptions[$filterStatus] ?? ucwords(str_replace('_', ' ', $filterStatus)));
                            @endphp
                            <span class="text-gray-700 status-badge success">{{ $filterLabel }}</span>
                        </td>
                        <td class="py-3 pr-4" style="min-width: 220px;">
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $processed }} / {{ $total ?: '—' }}</div>
                        </td>
                        <td class="py-3 pr-4">{{ optional($ex->created_at)->format('Y-m-d H:i') }}</td>
                        <td class="py-3 pr-4">{{ optional($ex->expires_at)->format('Y-m-d H:i') ?? '—' }}</td>
                        <td class="py-3 pr-4">
                            @if($ex->status === 'ready')
                                <a href="{{ route('invoices.bulk.exports.download', ['export' => $ex->id]) }}"
                                   class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-3 py-2">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                    Download
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 text-sm text-gray-500">No exports found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $exports->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection


