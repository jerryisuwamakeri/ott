<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $builder;

    public function __construct(callable $builder)
    {
        $this->builder = $builder;
    }

    public function build(): static
    {
        ($this->builder)($this);
        return $this;
    }
}
