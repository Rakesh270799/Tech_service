<?php

namespace App\Http\Controllers;

use App\Mail\queryMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class queryController extends Controller
{
    public function index(Request $request){
        // echo "<pre>";
        // print_r($request->all());
        // die;

        $details=[
            'Name'=> $request->Name ,
            'Email'=> $request->Email,
            'service'=> $request->service,
            'message'=> $request->message

        ];

        Mail::to('Rkumar27079969@gmail.com')->send(new queryMail($details));
    }
}
