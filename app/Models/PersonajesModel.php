<?php 
namespace App\Models;

use CodeIgniter\Model;

class PersonajesModel extends Model{
    protected $table      = 'Personajes';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'IDPersonaje';
    protected $allowedFields= ['Nombre','Casa','Rol','Especie'];
}

