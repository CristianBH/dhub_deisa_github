<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="iv_consolidado" class="logo logo-light">
            <span class="logo-sm">
                <img src="images/logoBlanco2.svg" alt="" height="15">
            </span>
            <span class="logo-lg">
                <img src="images/logoBlanco2.svg" alt="" height="40">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menú</span></li>
                <li class="nav-item item_admin">
                    <a id="menu_InformeDeVentas" class="nav-link menu-link" href="#InformeDeVentas" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="InformeDeVentas">
                        <i class="mdi mdi-speedometer"></i> <span>Informe de ventas</span>
                    </a>
                    <div class="collapse menu-dropdown" id="InformeDeVentas">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_iv_proyecto" href="iv_proyecto" class="nav-link"> Proyecto </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_iv_consolidado" href="iv_consolidado" class="nav-link"> Consolidado </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_admin">
                    <a id="menu_Dashboards" class="nav-link menu-link" href="#Dashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Dashboards">
                        <i class="mdi mdi-monitor-dashboard"></i> <span>Dashboards</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Dashboards">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_edificio" href="edificio" class="nav-link"> Edificio </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_comparador" href="comparador" class="nav-link"> Comparador </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_admin">
                    <a id="menu_Marketing" class="nav-link menu-link" href="#Marketing" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Marketing">
                        <i class="mdi mdi-chart-bar"></i> <span>Marketing</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Marketing">
                        <ul class="nav nav-sm flex-column">
                            <!-- <li class="nav-item">
                                <a href="https://lookerstudio.google.com/u/0/reporting/ead8e7c4-a03a-46ff-9b4e-ee0f85266de9/page/p_i6m3ub48tc?timestamp=1634642457936" target="_blank" class="nav-link"> Contact Center </a>
                            </li>
                            <li class="nav-item">
                                <a href="https://app.powerbi.com/view?r=eyJrIjoiZmU3NzRhZDgtM2UwMi00YmFiLWFkYWEtZWU1YjQyNGU4N2FmIiwidCI6IjJmMTc0YzVkLWNiOTctNGE1ZC1hZGM0LWY4ZWQ0ZWE0NDNjMCIsImMiOjR9" target="_blank" class="nav-link"> C. Center Interno </a>
                            </li> -->
                            <li class="nav-item">
                                <a id="menu_dashboardDH" href="dashboardDH" class="nav-link"> Dashboard DH </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- <li class="nav-item item_admin">
                    <a id="menu_Documentos" class="nav-link menu-link" href="#Documentos" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Documentos">
                        <i class="mdi mdi-folder-open-outline"></i> <span>Documentos</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Documentos">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="https://docs.mobysuite.com/" target="_blank" class="nav-link"> Gestor Documental </a>
                            </li>
                        </ul>
                    </div>
                </li> -->
                <li class="nav-item item_admin">
                    <a id="menu_Broker" class="nav-link menu-link" href="#Broker" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Broker">
                        <i class="mdi mdi-human-male-board-poll"></i> <span>Bróker</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Broker">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_brokers" href="brokers" class="nav-link"> Brokers </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_reservas" href="reservas" class="nav-link"> Reservas </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_reservar_admin" href="reservar_admin" class="nav-link"> Nueva Reserva </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_promociones" href="promociones" class="nav-link"> Promociones </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_condicion_comercial" href="condicion_comercial" class="nav-link"> Condiciones comerciales </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_broker">
                    <a id="menu_SalaDeVentas" class="nav-link menu-link" href="#SalaDeVentas" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="SalaDeVentas">
                        <i class="mdi mdi-office-building-marker"></i> <span>Sala de Ventas</span>
                    </a>
                    <div class="collapse menu-dropdown" id="SalaDeVentas">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_reservar" href="reservar" class="nav-link"> Nueva Reserva </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_reservas_broker" href="reservas_broker" class="nav-link"> Reservas </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_condicion_comercial_broker" href="condicion_comercial_broker" class="nav-link"> Condiciones comerciales </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_admin">
                    <a id="menu_Inventario" class="nav-link menu-link" href="#Inventario" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Inventario">
                        <i class="mdi mdi-city"></i> <span>Inventario</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Inventario">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_nueva_unidad" href="nueva_unidad" class="nav-link"> Nueva unidad </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_unidades" href="unidades" class="nav-link"> Unidades </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_admin">
                    <a id="menu_Usuario" class="nav-link menu-link" href="#Usuario" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Usuario">
                        <i class="mdi mdi-human-male-board-poll"></i> <span>Usuarios</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Usuario">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_nuevo_usuario" href="nuevo_usuario" class="nav-link">Nuevo usuario </a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_usuarios" href="usuarios" class="nav-link"> Usuarios </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item item_admin">
                    <a id="menu_Proyecto" class="nav-link menu-link" href="#Proyecto" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="Proyecto">
                        <i class="mdi mdi-office-building-outline"></i> <span>Proyectos</span>
                    </a>
                    <div class="collapse menu-dropdown" id="Proyecto">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a id="menu_nuevo_proyecto" href="nuevo_proyecto" class="nav-link"> Nuevo proyecto</a>
                            </li>
                            <li class="nav-item">
                                <a id="menu_proyectos" href="proyectos" class="nav-link"> Proyectos </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>