<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Mews\Purifier\Casts\CleanHtmlInput;

class Post extends Model
{
	protected $fillable = ['title', 'content'];

	protected $casts = [
		'content' => CleanHtmlInput::class, // cleans when setting the value
	];

	// protected function content(): Attribute
	// {
	// 	return Attribute::make(
	// 		get: fn (string $value) => ucfirst($value),
	// 		set: fn (string $value) => clean($value),
	// 	);
	// }
}
