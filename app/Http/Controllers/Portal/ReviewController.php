<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
         if ($request->ajax()) {
        $limit = $request->limit ?? 20;
        $query = Review::with(['order', 'customer'])->orderBy('id', 'desc');
        
        if ($request->keyword) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('invoice_no', 'like', "%{$request->keyword}%");
            })->orWhereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->keyword}%");
            });
        }
        
        $reviews = AuthService::authFilter($query)->latest()->paginate($limit);
        return response()->json($reviews);
        }else{
              return view('backend.common.reviews.index');
        }

    }

    public function show($id)
    {
        $review = Review::with(['order', 'customer'])->findOrFail($id);
        return response()->json($review);
    }
    
    public function getReviewByOrder($order_id)
    {
        $review = Review::where('order_id', $order_id)->with(['order', 'customer'])->first();
        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }
        return response()->json($review);
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $order = Order::findOrFail($request->order_id);
        
        $review = Review::updateOrCreate(
            ['order_id' => $request->order_id],
            [
                'customer_id' => $order->customer_id,
                'service_id' => $order->service_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'status' => 0,
                'created_user_id' => Auth::id(),
                'updated_user_id' => Auth::id(),
            ]
        );
        $order->review_id = $review->id;
        $order->save();
        $service=Service::find($order->service_id);

        $service->total_review+=1;
        $service->average_rating=($service->average_rating+$request->rating)/$service->total_review;
        $service->save();

        return response()->json(['message' => 'Review submitted successfully', 'review' => $review]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|numeric|in:0,1,2',
        ]);

        $review = Review::findOrFail($id);
        $review->status = $request->status;
        $review->updated_user_id = Auth::id();
        $review->save();

        return response()->json(['message' => 'Review status updated successfully', 'review' => $review]);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $service=Service::find($review->order->service_id);
        $service->total_review--;
        $service->average_rating=($service->average_rating-$review->rating)/$service->total_review;
        $service->save();
        $order->review_id = null;
        $order->save();
        $review->delete();
        return response()->json(['message' => 'Review deleted successfully']);
    }
}
