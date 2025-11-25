<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Personne
 * 
 * @property int $id_personne
 * @property string $nom
 * @property string $prenom
 * @property int $age
 * 
 * @property Comportement|null $comportement
 * @property Collection|Cadeau[] $cadeaus
 *
 * @package App\Models
 */
class Personne extends Model
{
	protected $table = 'Personne';
	protected $primaryKey = 'id_personne';
	public $timestamps = false;

	protected $casts = [
		'age' => 'int'
	];

	protected $fillable = [
		'nom',
		'prenom',
		'age'
	];

	public function comportement()
	{
		return $this->hasOne(Comportement::class, 'id_personne');
	}

	public function cadeaus()
	{
		return $this->belongsToMany(Cadeau::class, 'Personne_Cadeau', 'id_personne', 'id_cadeau')
					->withPivot('date_demande');
	}
}
