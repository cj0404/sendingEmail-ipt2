<?php

namespace App\Mail;

use App\Models\Flower;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FlowerDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $flower;

    public function __construct($flower)
    {
        $this->flower = $flower;
    }

    public function build()
    {
        return $this->subject('Flower Details: ' . $this->flower['name'])
                    ->view('emails.flower-details');
    }
}




//     public function envelope(): Envelope
//     {
//         return new Envelope(
//             subject: 'Flower Info Email',
//         );
//     }

//     /**
//      * Get the message content definition.
//      */
//     public function content(): Content
//     {
//         return new Content(
//             view: 'flowers.flower-mail',
//             with: [
//                 'flower' => $this->product,
//             ],
//         );
//     }

//     /**
//      * Get the attachments for the message.
//      *
//      * @return array<int, \Illuminate\Mail\Mailables\Attachment>
//      */
//     public function attachments(): array
//     {
//         return [
//         ];
//     }
// }
