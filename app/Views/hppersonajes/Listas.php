<?=$cabecera?>

<a class="btn btn-success btn-lg mb-3" href="<?=base_url('crear')?>">Crear un personaje</a>
<br/>
        <h2 class="mb-4">Personajes de Harry Potter</h2>
        <table class="table table-striped table-hover table-bordered">
            <thead class="thead-dark">
                <tr class="text-center">
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Casa</th>
                    <th>Rol</th>
                    <th>Especie</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach($personajes as $personaje): ?>

                <tr>
                    <td><?=$personaje['IDPersonaje'];?></td>
                    <td><?=$personaje['Nombre'];?></td>
                    <td><?=$personaje['Casa'];?></td>
                    <td><?=$personaje['Rol'];?></td>
                    <td><?=$personaje['Especie'];?></td>
                    <td> 

                    <a href="<?=base_url('editar/'.$personaje['IDPersonaje']);?>" class="btn btn-info btn-sm" type="button">Editar</a>

                    <a href="<?=base_url('borrar/'.$personaje['IDPersonaje']);?>" class="btn btn-danger btn-sm" type="button">Borrar</a>
                    </td>
                </tr>
            
            <?php endforeach; ?>


            </tbody>
        </table>

<?=$piedepagina?>