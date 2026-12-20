<?php
namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio', ['p' => config('portfolio')]);
    }

    public function contact(Request $request)
    {
        // Hidden "website" field: real visitors leave it empty, bots fill it in.
        if ($request->filled('website')) {
            return redirect()->to(route('home') . '#contact');
        }

        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:5000',
        ]);

        Mail::to(config('portfolio.email'))->send(new ContactMessage($data));

        return redirect()->to(route('home') . '#contact')
            ->with('sent', 'Thanks! Your message was sent. I will reply to ' . $data['email'] . '.');
    }
}
