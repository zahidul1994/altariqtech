<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\GiftCard;
use Illuminate\Http\Request;

class GiftCardController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = GiftCard::with('user')->where('status', 1)
            ->inRandomOrder();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $giftCards = $query->select('id', 'title', 'introduction', 'slug', 'photo', 'created_user_id','views','card_color')->paginate($perPage);

        return response()->json($giftCards);
    }
    public function show(Request $request, $slug)
    {
        
       $data = GiftCard::whereSlug($slug)->first();
       if ($data) {
           $relatedGiftCards = GiftCard::where('id', '!=', $data->id)
               ->whereStatus(1)
               ->latest()
               ->take(10)
               ->get(['id', 'title', 'introduction', 'slug', 'photo',  'created_user_id']);
           $data['related_gift_cards'] = $relatedGiftCards;
           $latestGiftCards = GiftCard::whereStatus(1)
               ->latest()
               ->take(10)
               ->get(['id', 'title', 'introduction', 'slug', 'photo', 'created_user_id']);
            $data['latest_gift_cards'] = $latestGiftCards;
            $giftCard = $data;
          return response()->json([
              'status' => true,
               'data' => $giftCard,
               
           ]);
       } else {
              return response()->json([
                'status' => false,
                'message' => 'Gift Card not found',
              ], 404);
        }
       
        
    }

   
    public function latest()
    {
        
        $giftCards = GiftCard::whereStatus(1)
            ->orderBy('publish_date', 'desc')
            ->take(18)
            ->get(['id', 'title', 'introduction', 'slug', 'photo', 'publish_date', 'created_user_id']);


        return response()->json($giftCards);
    }


}