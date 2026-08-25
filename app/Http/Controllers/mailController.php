<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\User;
use App\Models\Mails;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ProductIssueNotification;
use Illuminate\Support\Facades\Notification;

class mailController extends Controller
{
   
public function index()
{
    $products = Product::select('id', 'name')->get();
    $users = User::select('id', 'email')->get();
    $userEmail = Auth::user()->email ?? '';

    return view('mail', [
        'products'  => isset($products) ? $products : collect(),
        'users'     => isset($users) ? $users : collect(),
        'userEmail' => isset($userEmail) && $userEmail !== '' ? $userEmail : 'No Email Provided'
    ]);
}

   public function fetch() 
{
    $mail = Mails::with(['users', 'products'])->get();
    
    return view('mail_history', compact('mail'));
} 



public function sendMail(Request $request)
{
    $validated = $request->validate([
         '_replyto'   => 'required|email|max:255',
            'user'       => 'required|array|min:1|max:10',
            'user.*'     => 'exists:users,id', 
            'products'   => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'contant'    => 'nullable|string|max:5000',
    ]);
    
    $users = User::whereIn('id', $validated['user'])->get();
    $products = Product::whereIn('id', $validated['products'])->get();
    
    Notification::send($users, new ProductIssueNotification(
         $validated['_replyto'],
         $products,
         $validated['contant'] ?? ''
    ));
        
       $userEmails = $users->pluck('email')->toArray();
    
    $productNames = $products->pluck('name')->toArray();

    $mail = Mails::create([
         'contant'  => $validated['contant'] ?? ''
    ]);
    $mail->users()->attach($validated['user']);         
    $mail->products()->attach($validated['products']);
    
    return response()->json([
        'success' => true,
        'message' => 'Mail sent successfully!',
        'redirect' => route('mail_history'),
    ]);
}

    

}