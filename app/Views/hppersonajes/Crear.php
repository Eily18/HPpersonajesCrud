<?=$cabecera?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Ingresar datos del personaje</h5>
        <p class="card-text">

        <form method="post" action="<?=site_url('/guardar')?>" enctype="multipart/form-data">
        
    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input id="nombre" class="form-control" type="text" name="nombre">
    </div>

    <div class="form-group">
        <label for="casa">Casa</label>
        <input id="casa" class="form-control" type="text" name="casa">
    </div>

    <div class="form-group">
        <label for="rol">Rol</label>
        <input id="rol" class="form-control" type="text" name="rol">
    </div>

    <div class="form-group">
        <label for="especie">Especie</label>
        <input id="especie" class="form-control" type="text" name="especie">
    </div>

    <button class="btn btn-success mr-2" type="submit">Guardar</button>
    <a href="<?=base_url('Listas');?>" class="btn btn-info">Cancelar</a>


    </form>


        </p>
    </div>
</div>
    

<?=$piedepagina?>