<?php

use App\Mail\SupportMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|min:5')]
    public string $subject = '';

    #[Validate('required|min:20')]
    public string $message = '';

    public bool $sent = false;

    public function send(): void
    {
        $this->validate();

        Mail::send(new SupportMessage(
            subject: $this->subject,
            body: $this->message,
        ));

        $this->sent = true;
    }
};
