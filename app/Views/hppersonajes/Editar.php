<?=$cabecera?>

    <div class="card">
    <div class="card-body">
        <h5 class="card-title">Ingresar datos del personaje</h5>
        <p class="card-text">

        <form method="post" action="<?=site_url('/actualizar')?>" enctype="multipart/form-data">
           
    <input type="hidden" name="IDPersonaje" value="<?=$personaje['IDPersonaje']?>">
        
    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input id="nombre" value="<?=$personaje['Nombre']?>" class="form-control" type="text" name="nombre">
    </div>

    <div class="form-group">
        <label for="casa">Casa</label>
        <input id="casa"  value="<?=$personaje['Casa']?>" class="form-control" type="text" name="casa">
    </div>

    <div class="form-group">
        <label for="rol">Rol</label>
        <input id="rol"  value="<?=$personaje['Rol']?>" class="form-control" type="text" name="rol">
    </div>

    <div class="form-group">
        <label for="especie">Especie</label>
        <input id="especie"  value="<?=$personaje['Especie']?>" class="form-control" type="text" name="especie">
    </div>

    <button class="btn btn-primary" type="submit">Actualizar</button>
        <a href="<?=base_url('Listas');?>" class="btn btn-danger">Cancelar</a>

    </form>


        </p>
    </div>
</div>

<?=$piedepagina?>