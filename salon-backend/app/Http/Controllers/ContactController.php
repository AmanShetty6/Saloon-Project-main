<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\SendContactMail;
use Illuminate\Support\Facades\Validator;


class ContactController extends Controller
{
    public function send(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'firstName' => 'required|string|max:100',
                'lastName'  => 'required|string|max:100',
                'email'     => 'required|email',
                'phone'     => 'nullable|string',
                'subject'   => 'required|string',
                'message'   => 'required|string',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
    
            // Dispatch mail job
            SendContactMail::dispatch($validator->validated());
    
            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully!',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
        
    }

}
