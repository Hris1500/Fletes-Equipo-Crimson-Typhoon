
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Fletes</title>

    <link rel="stylesheet" href="style.css">

    <script defer src="https://cdn.jsdelivr.net/npm/pinecone-router@7.6.0/dist/router.min.js"></script>
    <script defer src="./app.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body>

<div class="app" id="app" x-data="contexto" @keydown.escape.window="menu_abierto = false"
     @pinecone:end.document="al_cambiar_ruta()">

    <header>
        <div class="lado-izquierdo">
            <button id="menu-boton" type="button" @click="alternar_menu()"
                    aria-controls="menu-seleccion" aria-label="Menú"
                    :aria-expanded="menu_abierto.toString()">
                <img src="./imagenes/tres_rayas.svg" alt="">
            </button>

            <span class="marca">Fletes</span>
        </div>

        <h1 class="titulo-vista" x-text="titulo_vista()"></h1>
    </header>

    <div id="menu-seleccion" class="contenedor-seleccion"
         :class="{ 'menu-toggle': menu_abierto }">

        <nav>
            <ul>
                <li>
                    <button type="button" class="boton-seleccion" title="Dashboard"
                            :class="{ selected: es_ruta('/') }"
                            :aria-current="es_ruta('/') ? 'page' : false"
                            @click="ir('/')">
                        <img src="./imagenes/home.svg" alt="">
                        <span>Dashboard</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Choferes"
                            :class="{ selected: es_ruta('/choferes') }"
                            :aria-current="es_ruta('/choferes') ? 'page' : false"
                            @click="ir('/choferes')">
                        <img src="./imagenes/Choferes.svg" alt="">
                        <span>Choferes</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Clientes"
                            :class="{ selected: es_ruta('/clientes') }"
                            :aria-current="es_ruta('/clientes') ? 'page' : false"
                            @click="ir('/clientes')">
                        <img src="./imagenes/Clientes.svg" alt="">
                        <span>Clientes</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Unidades"
                            :class="{ selected: es_ruta('/unidades') }"
                            :aria-current="es_ruta('/unidades') ? 'page' : false"
                            @click="ir('/unidades')">
                        <img src="./imagenes/unidades.svg" alt="">
                        <span>Unidades</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Fletes"
                            :class="{ selected: es_ruta('/fletes') }"
                            :aria-current="es_ruta('/fletes') ? 'page' : false"
                            @click="ir('/fletes')">
                        <img src="./imagenes/fletes.svg" alt="">
                        <span>Fletes</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Fletes por pagar"
                            :class="{ selected: es_ruta('/fletes-por-pagar') }"
                            :aria-current="es_ruta('/fletes-por-pagar') ? 'page' : false"
                            @click="ir('/fletes-por-pagar')">
                        <img src="./imagenes/flete-pendiente.svg" alt="">
                        <span>Fletes por pagar</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Reportes"
                            :class="{ selected: es_ruta('/reportes') }"
                            :aria-current="es_ruta('/reportes') ? 'page' : false"
                            @click="ir('/reportes')">
                        <img src="./imagenes/reportes.svg" alt="">
                        <span>Reportes</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Historial"
                            :class="{ selected: es_ruta('/historial') }"
                            :aria-current="es_ruta('/historial') ? 'page' : false"
                            @click="ir('/historial')">
                        <img src="./imagenes/historial.svg" alt="">
                        <span>Historial</span>
                    </button>
                </li>

                <li>
                    <button type="button" class="boton-seleccion" title="Créditos"
                            :class="{ selected: es_ruta('/creditos') }"
                            :aria-current="es_ruta('/creditos') ? 'page' : false"
                            @click="ir('/creditos')">
                        <img src="./imagenes/creditos.svg" alt="">
                        <span>Créditos</span>
                    </button>
                </li>
            </ul>
        </nav>
    </div>

    <div class="fondo-menu" :class="{ visible: menu_abierto }"
         @click="menu_abierto = false"></div>

    <main id="main" :class="{ 'menu-toggle': menu_abierto }">

        <div class="cuerpo-templates" id="principal">

            <template x-route="/" x-template>
                <div>
                    <?php include "./componentes/dashboard.html"; ?>
                </div>
            </template>

            <template x-route="/choferes" x-template>
                <div>
                    <?php include "./componentes/choferes.html"; ?>
                </div>
            </template>

            <template x-route="/clientes" x-template>
                <div>
                    <?php include "./componentes/clientes.html"; ?>
                </div>
            </template>

            <template x-route="/unidades" x-template>
                <div>
                    <?php include "./componentes/unidades.html"; ?>
                </div>
            </template>

            <template x-route="/fletes" x-template>
                <div>
                    <?php include "./componentes/fletes.html"; ?>
                </div>
            </template>

            <template x-route="/fletes-por-pagar" x-template>
                <div>
                    <?php include "./componentes/fletes-por-pagar.html"; ?>
                </div>
            </template>

            <template x-route="/reportes" x-template>
                <div>
                    <?php include "./componentes/reportes.html"; ?>
                </div>
            </template>

            <template x-route="/historial" x-template>
                <div>
                    <?php include "./componentes/historial.html"; ?>
                </div>
            </template>

            <template x-route="/creditos" x-template>
                <div>
                    <?php include "./componentes/creditos.html"; ?>
                </div>
            </template>

            <template x-route="notfound" x-template>
                <div class="estado-vacio">
                    <h2>Página no encontrada</h2>
                    <p>La dirección que abriste no existe.</p>
                    <button type="button" class="dashboard-enlace" @click="ir('/')">
                        Ir al Dashboard
                    </button>
                </div>
            </template>

            <footer>
                Todos los derechos reservados por el equipo Crimson Typhoon
            </footer>

        </div>
    </main>

</div>

</body>
</html>
