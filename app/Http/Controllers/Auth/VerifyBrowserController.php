<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\VerifyBrowserRequest;
use App\Http\Responses\VerifyBrowserResponse;
use App\Models\TrackerSession;
use App\Notifications\SendEmailBrowserVerificationNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Fortify\Contracts\VerifyEmailResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\VerifyEmailRequest;

class VerifyBrowserController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     *
     * @param  VerifyBrowserRequest  $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function verifyBrowser(VerifyEmailRequest $request)
    {
       if ($request->user()->hasVerifiedBrowser())
       {
           redirect()->route('admin.index');
       }
       else
       {

           if (! $request->hasValidSignature()) {
               abort(403);
           }

           $session = TrackerSession::where('tracker_cookie_id',Session::get('cookieID'))->firstOrFail();
           $session->user_id = Auth::id();
           $session->ip_address = $request->ip();
           $session->last_activity = Carbon::now()->getTimestamp();
           $session->browser_verified_at = Carbon::now();
           $session->save();
       }
        return view('auth.browserVerified');
        /*
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return app(VerifyEmailResponse::class);*/
    }

    /**
     * Display the email verification prompt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Laravel\Fortify\Contracts\VerifyEmailViewResponse
     */
    public function browserVerificationPrompt(Request $request)
    {
        /*return $request->user()->hasVerifiedBrowser()
            ? redirect()->intended(Fortify::redirects('email-verification'))
            : app(VerifyBrowserResponse::class);*/
    }

    public function firstSendNotification(Request $request)
    {
        if (!$request->user()->hasVerifiedBrowser())
        {
            $session = TrackerSession::where('tracker_cookie_id',Session::get('cookieID'))->firstOrFail();

            if (!$session->authorised_browser_token){

                $request->user()->notify(new SendEmailBrowserVerificationNotification(Session::get('agentID'),Session::get('cookieID'),$session));
            }

            return view('auth.verificationNotice')->with('email',$request->user()->email);
        }

    }


    /**
     * Send a new email verification notification.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        if (!$request->user()->hasVerifiedBrowser())
        {
            $session = TrackerSession::where('tracker_cookie_id',Session::get('cookieID'))->firstOrFail();

            if ($session->authorised_browser_token){

                $request->user()->notify(new SendEmailBrowserVerificationNotification(Session::get('agentID'),Session::get('cookieID'),$session));
            }

            return $request->wantsJson()
                ? new JsonResponse('', 202)
                : back()->with('email',$request->user()->email);

        }


        /*if ($request->user()->hasVerifiedBrowser()) {
            return $request->wantsJson()
                ? new JsonResponse('', 204)
                : redirect()->intended(Fortify::redirects('email-verification'));
        }

        $request->user()->sendBrowserVerificationNotification();

        return $request->wantsJson()
            ? new JsonResponse('', 202)
            : back()->with('status', Fortify::VERIFICATION_LINK_SENT);*/
    }
}
