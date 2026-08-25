<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Implementing ShouldQueue removes the slow loop latency from your web request
class ProductIssueNotification extends Notification implements ShouldQueue
{
use Queueable;

protected $sender;
protected $products;
protected $contant;

public function __construct($sender, $products, $content)
{
$this->sender = $sender;
$this->products = $products;
$this->contant = $content;
}

public function via($notifiable)
{
return ['mail'];
}

public function toMail($notifiable)
{
return (new MailMessage)
->subject('Product Issue Notification')
->replyTo($this->sender)
->view('emails.notification', [
'receiver' => $notifiable, // $notifiable is the individual User model instance
'sender' => $this->sender,
'products' => $this->products,
'contant' => $this->contant, // Keeps your exact key name 'contant'
]);
}
}