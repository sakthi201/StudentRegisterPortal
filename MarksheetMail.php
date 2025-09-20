<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MarksheetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $student;
    public $subjectLine;
    public $bodyMessage;
    public $filePath;

    public function __construct($student, $subjectLine, $bodyMessage, $filePath)
    {
        $this->student = $student;
        $this->subjectLine = $subjectLine;
        $this->bodyMessage = $bodyMessage;
        $this->filePath = $filePath;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('emails.marksheet')
            ->with([
                'student' => $this->student,
                'bodyMessage' => $this->bodyMessage,
            ])
            ->attach($this->filePath, [
                'as' => 'marksheet.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}


