<?php
namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio', ['p' => config('portfolio')]);
    }

    public function contact(Request $request)
    {
        $back = route('home') . '#contact';

        // Hidden "website" field: real visitors leave it empty, bots fill it in.
        if ($request->filled('website')) {
            return redirect()->to($back);
        }

        // At most 5 messages per 10 minutes from one visitor.
        $key = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));
            return redirect()->to($back)->withInput()
                ->with('failed', "You've sent several messages in a row. Please try again in {$minutes} minute(s).");
        }

        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:5000',
        ]);

        RateLimiter::hit($key, 600);

        try {
            // Always delivered to the address set as 'email' in config/portfolio.php
            Mail::to(config('portfolio.email'))->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());
            return redirect()->to($back)->withInput()
                ->with('failed', 'Sorry, your message could not be sent right now. Please try again later.');
        }

        return redirect()->to($back)
            ->with('sent', 'Thanks! Your message was sent. I will reply to ' . $data['email'] . '.');
    }
}
