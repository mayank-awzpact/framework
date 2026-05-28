<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class SubscribersController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('subscribe_users');

        if ($request->has('search')) {
            $query->where('email', 'LIKE', '%' . $request->search . '%');
        }

        $subscribers = $query->orderBy('updated_at', 'desc')->paginate(3);

        $subscribers->getCollection()->transform(function ($subscriber) {
            $subscriber->encrypted_id = Crypt::encryptString($subscriber->id);
            return $subscriber;
        });

        return view('subscribers.index', compact('subscribers'));
    }
}
