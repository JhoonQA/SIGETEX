<section class="public-hero">
    <span class="eyebrow">Sistema Integral de Gestión para Talleres Textiles</span>
    <h1>Controla tu taller: inventario, pedidos y producción en un solo lugar.</h1>
    <p class="lead mt-3">SIGETEX digitaliza los procesos críticos de un taller de confección y comercialización de
        indumentaria de trabajo y accesorios textiles: almacén con códigos QR, pedidos y clientes, órdenes de
        producción, indicadores y respaldos de la información.</p>
    <div class="d-flex gap-2 mt-4 flex-wrap">
        <a class="btn btn-primary" href="<?= e(route('login')) ?>">Acceder al sistema</a>
        <a class="btn btn-outline-secondary" href="#modulos">Conocer los módulos</a>
    </div>
    <?php if ($summary): ?>
        <div class="row g-3 mt-4" style="max-width:900px">
            <div class="col-6 col-md-3"><div class="feature-card"><div class="kpi-value"><?= (int)$summary['pedidos'] ?></div><div class="kpi-hint">pedidos abiertos</div></div></div>
            <div class="col-6 col-md-3"><div class="feature-card"><div class="kpi-value"><?= (int)$summary['insumos'] ?></div><div class="kpi-hint">insumos registrados</div></div></div>
            <div class="col-6 col-md-3"><div class="feature-card"><div class="kpi-value"><?= (int)$summary['stock_bajo'] ?></div><div class="kpi-hint">insumos bajo mínimo</div></div></div>
            <div class="col-6 col-md-3"><div class="feature-card"><div class="kpi-value"><?= (int)$summary['clientes'] ?></div><div class="kpi-hint">clientes en cartera</div></div></div>
        </div>
    <?php endif; ?>
</section>

<section class="public-section" id="modulos">
    <h2 class="h5 fw-bold mb-1">Módulos del sistema</h2>
    <p class="small-note mb-4">Una sola aplicación web en PHP y MySQL, ejecutada en el servidor local del taller.</p>
    <div class="row g-3">
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">01</div><h3>Inventario y movimientos</h3><p>Insumos y productos con ubicación, stock en tiempo real, entradas y salidas con código QR y alertas de mínimo.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">02</div><h3>Pedidos y clientes</h3><p>Registro digital de pedidos y clientes, detalle de prendas, fecha prometida, estados y seguimiento.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">03</div><h3>Producción y carga</h3><p>Órdenes de trabajo, asignación de operarios, etapas y control de calidad con tablero visual.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">04</div><h3>Indicadores KPI</h3><p>Cumplimiento de plazos, exactitud de inventario, errores, productividad y carga por operario.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">05</div><h3>Reportes y respaldos</h3><p>Exportación en PDF/CSV, respaldo de la base de datos e historial de auditoría de operaciones.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="feature-icon">06</div><h3>Usuarios y roles</h3><p>Acceso diferenciado para administración, ventas, almacén y operarios de confección.</p></div></div>
    </div>
</section>

<section class="public-section" id="proceso" style="background:#F7FAFA">
    <h2 class="h5 fw-bold mb-1">El proceso del taller, digitalizado</h2>
    <p class="small-note mb-4">Del pedido del cliente a la entrega, con registro de cada paso.</p>
    <div class="row g-3">
        <div class="col-md-3"><div class="feature-card"><h3>1 · Pedido</h3><p>El vendedor registra al cliente y las prendas solicitadas con su fecha prometida.</p></div></div>
        <div class="col-md-3"><div class="feature-card"><h3>2 · Producción</h3><p>Se genera la orden de trabajo y se asigna al operario según su carga disponible.</p></div></div>
        <div class="col-md-3"><div class="feature-card"><h3>3 · Calidad</h3><p>La prenda pasa por control de calidad; si no es conforme, vuelve a reproceso.</p></div></div>
        <div class="col-md-3"><div class="feature-card"><h3>4 · Entrega</h3><p>El pedido queda listo, se entrega al cliente y se actualiza el stock e indicadores.</p></div></div>
    </div>
</section>
