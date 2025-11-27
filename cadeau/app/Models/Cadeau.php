<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cadeau
 * 
 * @property int $id_cadeau
 * @property string $nom_cadeau
 * @property string|null $lien_page
 * @property float $prix
 * 
 * @property Collection|Personne[] $personnes
 *
 * @package App\Models
 */
class Cadeau extends Model
{
	protected $table = 'Cadeau';
	protected $primaryKey = 'id_cadeau';
	public $timestamps = false;

	protected $casts = [
		'prix' => 'float'
	];

	protected $fillable = [
		'nom_cadeau',
		'lien_page',
		'prix'
	];

	public function personnes()
	{
		return $this->belongsToMany(Personne::class, 'Personne_Cadeau', 'id_cadeau', 'id_personne')
					->withPivot('date_demande');
	}
	public function index()
	{
		return $this->hasMany(Cadeau::class, 'code_pays');
	}
}
