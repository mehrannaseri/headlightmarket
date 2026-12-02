<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\BuyerComment;
use Illuminate\Http\Request;

class BuyerCommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_if((int) auth('admin')->user()->full_access === 3, 403);
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|integer|in:1,2,3',
            'order_id' => 'nullable|integer|min:1',
        ]);
        $comments = BuyerComment::with(['order.cart.owner', 'cart_item.product'])
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['order_id'] ?? null, function ($query, $orderId) {
                $query->where('order_id', $orderId);
            })
            ->orderByRaw('CASE WHEN status = 2 THEN 0 ELSE 1 END')
            ->orderByDesc('id')->paginate(20)->withQueryString();

        return view('panel.buyer-comment.index', compact('comments'));
    }

    public function update(Request $request, BuyerComment $buyerComment)
    {
        $data = $request->validate(['status' => 'required|integer|in:2,3']);
        abort_unless(in_array((int) $buyerComment->status, [2, 3], true), 422);
        $buyerComment->update($data);

        return back()->with('success', (int) $data['status'] === 3 ? 'نظر خریدار تأیید شد.' : 'تأیید نظر خریدار لغو شد.');
    }
}
