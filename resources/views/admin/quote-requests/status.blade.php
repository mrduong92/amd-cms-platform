@php $c = ['new' => 'danger', 'contacted' => 'warning', 'quoted' => 'primary', 'won' => 'success', 'lost' => 'secondary'][$s] ?? 'light'; @endphp
<span class="badge bg-{{ $c }}">{{ \App\Models\QuoteRequest::STATUSES[$s] ?? $s }}</span>
