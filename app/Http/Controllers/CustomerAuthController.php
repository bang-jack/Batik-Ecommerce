<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeCustomerMail;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;

class CustomerAuthController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:100'],
            'email' => ['required', 'string', 'max:255', 'unique:customers,email'],
            'phone_number' => ['required', 'numeric'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);


        $cus = Customer::create($validated);

        Auth::guard('customer')->login($cus);

        request()->session()->regenerate();

        try {
            Mail::to($cus->email)->queue(
                    (new WelcomeCustomerMail($cus))->afterCommit()
                );
            } catch (\Throwable $mailException) {
                Log::warning('Welcome email could not be queued', [
                    'customer_id' => $cus->id,
                    'message' => $mailException->getMessage(),
                ]);
            }

        return redirect()->route('index');

    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required','string']
        ]);

        if (! Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $authUser = Auth::guard('customer')->user();

        Mail::to($credentials['email'])->send(new WelcomeCustomerMail($authUser));

        return redirect()->intended(route('index'));
    }

    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        try{
            $googleUser = Socialite::driver('google')->user();

            $isNewCustomer = false;

            Log::info('Google OAuth callback received', [
                'google_id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
            ]);

            // 2. Find customer using Google ID
            $customer = Customer::where(
                'gauth_id',
                $googleUser->getId()
            )->first();

            // 3. If Google ID is not linked, check email
            if (!$customer) {

                $email = $googleUser->getEmail();

                if (!$email) {
                    throw new \RuntimeException(
                        'Google account did not provide an email address.'
                    );
                }

                $customer = Customer::where('email', $email)->first();

                if ($customer) {
                    // Link existing customer with Google account
                    if ($customer->gauth_id &&
                        $customer->gauth_id !== $googleUser->getId()) {
                        throw new \RuntimeException(
                            'This email is already linked to another Google account.'
                        );
                    }

                    $customer->update([
                        'gauth_id' => $googleUser->getId(),
                    ]);

                } else {
                    // 4. Create a new customer
                    $nameParts = preg_split(
                        '/\s+/u',
                        trim($googleUser->getName() ?? ''),
                        2
                    );

                    $customer = Customer::create([
                        'first_name' => $nameParts[0] ?: 'Customer',
                        'last_name' => $nameParts[1] ?? null,
                        'email' => $email,
                        'gauth_id' => $googleUser->getId(),
                    ]);

                    $isNewCustomer = true;
                }
            }

            // 5. Authenticate customer
            Auth::guard('customer')->login($customer);

            // Regenerate session after authentication
            request()->session()->regenerate();

            if ($isNewCustomer) {
                try {
                    Mail::to($customer->email)->queue(
                        (new WelcomeCustomerMail($customer))->afterCommit()
                    );
                } catch (\Throwable $mailException) {
                    Log::warning('Welcome email could not be queued', [
                        'customer_id' => $customer->id,
                        'message' => $mailException->getMessage(),
                    ]);
                }
            }

            Log::info('Google authentication successful', [
                'customer_id' => $customer->id,
            ]);

            // 6. Redirect after successful login
            return redirect()->intended(route('index'));


        }catch(\Throwable $e){
            // Log the actual error for debugging
            Log::error('Google authentication failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('index')
                ->with('error', 'Google authentication failed.');

        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }

    // public function showResetPassword(Request $request): View
    // {
    //     $validated = $request->rq
    // }

}
