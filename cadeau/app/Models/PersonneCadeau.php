<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonneCadeau
 * 
 * @property int $id_personne
 * @property int $id_cadeau
 * @property Carbon|null $date_demande
 * 
 * @property Personne $personne
 * @property Cadeau $cadeau
 *
 * @package App\Models
 */
class PersonneCadeau extends Model
{
	protected $table = 'Personne_Cadeau';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_personne' => 'int',
		'id_cadeau' => 'int',
		'date_demande' => 'datetime'
	];

	protected $fillable = [
		'date_demande'
	];

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'id_personne');
	}

	public function cadeau()
	{
		return $this->belongsTo(Cadeau::class, 'id_cadeau');
	}
	public function index()
	{
		return $this->hasMany(Cadeau::class, 'code_pays');
	}
}
