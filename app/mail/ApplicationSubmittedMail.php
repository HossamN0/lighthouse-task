<?php
namespace App\Mail;

use App\Models\Application;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $user;
    public $pdfPath;

    public function __construct(Application $application, User $user, $pdfPath)
    {
        $this->application = $application;
        $this->user = $user;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this->markdown('emails.application-submitted')
            ->subject('New Application Submitted')
            ->attach($this->pdfPath, [
                'as' => 'application.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
