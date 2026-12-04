<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\URL;

class CustomerRegisterMail extends Mailable
{
    use Queueable;

    public function __construct(public Customer $customer) {}

    public function build(): static
    {
        return $this->subject('Verifikasi akun Toko Online')->view('emails.register', [
            'url' => URL::temporarySignedRoute('customer.verify', now()->addDay(), ['customer' => $this->customer->id]),
        ]);
    }
}
