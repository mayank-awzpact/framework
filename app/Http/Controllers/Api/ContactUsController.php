<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{

    private function checkBearerToken(Request $request)
    {
        $token = $request->bearerToken();

        if ($token !== 'Myitee@123') {
            response()->json([
                'status' => false,
                'message' => 'Unauthorized. Invalid Bearer Token'
            ], 401)->send();
            exit;
        }
    }


    public function store(Request $request)
    {

        $this->checkBearerToken($request);

        $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'message'      => 'required|string',
        ]);

        $contact = ContactUs::create([
            'full_name'    => $request->full_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'message'      => $request->message,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Contact form submitted successfully',
            'data'    => $contact
        ], 201);
    }
}
