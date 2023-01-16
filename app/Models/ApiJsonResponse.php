<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ClientContactFormSubmit
 *
 * @property boolean $has_error
 * @property string $error_msg
 * @property mixed $data
 * @property int $status_code
 *
 * @package App\Models
 */
class ApiJsonResponse extends Model
{
    protected $casts = [
        'has_error' => 'boolean',
        'status_code'=>'int'
    ];
    protected $fillable = [
        'has_error',
        'error_msg',
        'data',
        'status_code'
    ];
}
