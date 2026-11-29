<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FailedJob extends Model
{
    protected $table = 'failed_jobs';

    public $timestamps = false;

    public function jobName(): string
    {
        return json_decode($this->payload)?->displayName ?? 'Unknown job';
    }

    public function exceptionSummary(): string
    {
        return strtok($this->exception, "\n") ?: $this->exception;
    }
}
