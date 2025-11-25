<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Comportement
 * 
 * @property int $id_personne
 * @property bool $bien_comporte
 * 
 * @property Personne $personne
 *
 * @package App\Models
 */
class Comportement extends Model
{
	protected $table = 'Comportement';
	protected $primaryKey = 'id_personne';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_personne' => 'int',
		'bien_comporte' => 'bool'
	];

	protected $fillable = [
		'bien_comporte'
	];

	public function personne()
	{
		return $this->belongsTo(Personne::class, 'id_personne');
	}
}
