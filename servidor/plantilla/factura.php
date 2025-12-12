 <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
 <form id="facturaForm">
    <div id="Factura">
        <div class="row">
            <div class="col-8" style='text-align: left'>
                <h1>FACTURA</h1>
            </div>
            <div class="col-4">
                <img src='../../img/firma-correo.png'>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-4">
                <h5>MORRIÑA REAL ESTATE S.L.</h5>
                <p>Carretera Carmona 59 Local</p>
                <p>B90482696</p>
                <p>41008 - Sevilla</p>
                <p>info@morriña.com</p>
            </div>
            <div class='col-4'></div>
            <div class="col-4">
                <h3>Fecha</h3><hr>
                <p><b><?php echo $datos['fecha']?></b></p>
                <h3>Factura</h3><hr>
                <p><b><?php echo $datos['referencia']?></b></p>
            </div>
        </div>
        <br>
        <div class='row'>
            <div class='col-6'>
                <h5>Datos Cliente</h5>
            </div>
            <div class='col-6'>
                <div id='nombrePropietario'><p><?php echo $datos['nombrePropietario']?></p></div>
                <div id='nifPropietario'><p><?php echo $datos['nifPropietario']?></p></div>
                <div id='direccionPropietario'><p><?php echo $datos['direccionPropietario']?></p></div>
                <div id='emailPropietario'><p><?php echo $datos['emailPropietario']?></p></div>
            </div>
        </div>
        <br>
        <div class='row' style='background: #006699; color: whitesmoke; text-align: center; margin-left: 25px; margin-right: 25px'>
            <div class='col-10'>
                <h5>Descripción</h5>
            </div>
            <div class='col-2'>
                <h5>Importe</h5>
            </div>
        </div>
        <div class='row' style='border-style: solid; border-color: #006699; margin-left: 25px; margin-right: 25px; text-align: left'>
            <div class='col-10'>
                <p><?php echo $datos['descripcion']?></p>
            </div>
            <div class='col-2'>
                <p><?php echo $datos['importe']?></p>
            </div>
        </div>
        <div class='row' style='background: #006699; color: whitesmoke; text-align: center; margin-left: 25px; margin-right: 25px'>
            <div class='col-10' style="text-align: right">
                <h6>Base Imponible</h6>
            </div>
            <div class='col-2'>
                <h6 id='total'><?php echo $datos['importe']?></h6>
            </div>
        </div>
        <div class='row' style='background: #006699; color: whitesmoke; text-align: center; margin-left: 25px; margin-right: 25px'>
            <div class='col-10' style="text-align: right">
                <h6>IVA</h6>
            </div>
            <div class='col-2'>
                <h5><?php echo $datos['importe']*(1+$datos['iva']/100)?></h5>
            </div>
        </div>
        <div class='row' style='background: #006699; color: whitesmoke; text-align: center; margin-left: 25px; margin-right: 25px'>
            <div class='col-10' style="text-align: right">
                <h4>TOTAL</h4>
            </div>
            <div class='col-2'>
                <div id='TOTAL'><h5><?php echo $datos['importe']*(1+$datos['iva']/100)?></h5></div>
            </div>
        </div>
        <div class='row' style='margin-left: 25px; margin-right: 25px; text-align: left'>
            <div class='col-12' >
                <h5>OBSERVACIONES</h5>
                <p><?php echo $datos['observaciones']?></p>
            </div>

        </div>
    </div>