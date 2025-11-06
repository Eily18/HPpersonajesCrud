<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PersonajesModel;

class PersonajesController extends Controller{

public function Listas(){
    
    $personaje= new PersonajesModel();
    $datos['personajes']= $personaje->orderBy('IDPersonaje','ASC')->findAll();

    $datos['cabecera']=view('Template/cabecera');
    $datos['piedepagina']=view('Template/piedepagina');
    

    return view('hppersonajes/Listas',$datos);
}
public function crear(){

    $datos['cabecera']=view('Template/cabecera');
    $datos['piedepagina']=view('Template/piedepagina');

    return view('hppersonajes/Crear', $datos);
}
public function guardar(){

    $personaje= new PersonajesModel();

    $validacion=$this->validate([
    'nombre'=>'required|min_length[3]',
    'casa'=>'required|min_length[3]',
    'rol'=>'required|min_length[3]',
    'especie'=>'required|min_length[3]'
]);

if(!$validacion){

    $session = session();
    $session->setFlashdata('mensaje','Error de validacion de datos');

        return redirect()->back()->withinput();

}

    $datos=[

    'Nombre' =>$this->request->getvar('nombre'),
    'Casa' =>$this->request->getvar('casa'),
    'Rol' => $this->request->getvar('rol'),
    'Especie' => $this->request->getvar('especie')
    ];
    

    $personaje->insert($datos);

    return $this->response->redirect(base_url('/Listas'));

}
public function borrar($IDPersonaje=null){

    $personaje= new PersonajesModel();
    $datosPersonaje=$personaje->where('IDPersonaje',$IDPersonaje)->first();

    $personaje->where('IDPersonaje',$IDPersonaje)->delete($IDPersonaje);

    return $this->response->redirect(site_url('/Listas'));

}
public function editar($IDPersonaje=null){

    print_r($IDPersonaje);
    $personaje= new PersonajesModel();

    $datos['personaje']= $personaje->where('IDPersonaje',$IDPersonaje)->first();

    $datos['cabecera']=view('Template/cabecera');
    $datos['piedepagina']=view('Template/piedepagina');

    return  view('hppersonajes/Editar', $datos);
}
public function actualizar(){

    $personaje= new PersonajesModel();

    $datos=[

    'Nombre' =>$this->request->getvar('nombre'),
    'Casa' =>$this->request->getvar('casa'),
    'Rol' => $this->request->getvar('rol'),
    'Especie' => $this->request->getvar('especie')
    ];

    $validacion=$this->validate([
    'nombre'=>'required|min_length[3]',
    'casa'=>'required|min_length[3]',
    'rol'=>'required|min_length[3]',
    'especie'=>'required|min_length[3]'
]);

if(!$validacion){

    $session = session();
    $session->setFlashdata('mensaje','Error de validacion de datos');

    return redirect()->back()->withinput();
}

    $IDPersonaje= $this->request->getvar('IDPersonaje');

    $personaje->update($IDPersonaje,$datos);

    return $this->response->redirect(site_url('/Listas'));

}
}