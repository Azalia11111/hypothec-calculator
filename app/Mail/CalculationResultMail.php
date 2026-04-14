<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CalculationResultMail extends Mailable
{
   use Queueable, SerializesModels;
    public $type; public $params; public $result;
    public function __construct($type,$params,$result){ $this->type=$type;$this->params=$params;$this->result=$result;}
    public function build(){
        return $this->subject("Результат расчёта: {$this->type}")
                    ->view('emails.calculation_result')
                    ->with(['type'=>$this->type,'params'=>$this->params,'result'=>$this->result]);
    }
}