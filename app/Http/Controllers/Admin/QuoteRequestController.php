<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $q = QuoteRequest::with(['items', 'assignee'])->latest();
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        if ($src = $request->query('source')) {
            $q->where('source', $src);
        }
        if ($ch = $request->query('channel')) {
            $q->where('tracking->channel', $ch);
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('phone', 'like', "%$term%")->orWhere('name', 'like', "%$term%"));
        }

        return view('admin.quote-requests.index', ['rows' => $q->paginate(20)->withQueryString()]);
    }

    public function show(QuoteRequest $quoteRequest)
    {
        $quoteRequest->load(['items.product', 'assignee', 'zaloLogs']);

        return view('admin.quote-requests.show', ['r' => $quoteRequest, 'staff' => User::where('is_admin', true)->orderBy('name')->get()]);
    }

    public function update(Request $request, QuoteRequest $quoteRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(QuoteRequest::STATUSES)),
            'staff_note' => 'nullable|string|max:3000',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        $quoteRequest->update($data);

        return back()->with('success', 'Đã cập nhật yêu cầu.');
    }

    public function destroy(QuoteRequest $quoteRequest)
    {
        $quoteRequest->delete();

        return redirect()->route('admin.quote-requests.index')->with('success', 'Đã xóa yêu cầu.');
    }
}
