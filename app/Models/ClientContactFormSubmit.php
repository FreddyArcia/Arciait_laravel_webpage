<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClientContactFormSubmit
 * 
 * @property int $id
 * @property string $name
 * @property string $company
 * @property string $phone
 * @property string $email
 * @property string $message
 * @property int $contact_form_subject_id
 * @property int $terms_and_conditions
 * @property int|null $news_letter
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ContactFormSubmitSubject $contact_form_submit_subject
 *
 * @package App\Models
 */
class ClientContactFormSubmit extends Model
{
	protected $table = 'client_contact_form_submit';

	protected $casts = [
		'contact_form_subject_id' => 'int',
		'terms_and_conditions' => 'int',
		'news_letter' => 'int'
	];

	protected $fillable = [
		'name',
		'company',
		'phone',
		'email',
		'message',
		'contact_form_subject_id',
		'terms_and_conditions',
		'news_letter'
	];

	public function contact_form_submit_subject()
	{
		return $this->belongsTo(ContactFormSubmitSubject::class, 'contact_form_subject_id');
	}
}
