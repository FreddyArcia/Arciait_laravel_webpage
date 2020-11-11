<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactFormSubmitSubject
 * 
 * @property int $id
 * @property string $subject
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ClientContactFormSubmit[] $client_contact_form_submits
 *
 * @package App\Models
 */
class ContactFormSubmitSubject extends Model
{
	protected $table = 'contact_form_submit_subject';

	protected $fillable = [
		'subject'
	];

	public function client_contact_form_submits()
	{
		return $this->hasMany(ClientContactFormSubmit::class, 'contact_form_subject_id');
	}
}
