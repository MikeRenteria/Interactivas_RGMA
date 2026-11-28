<div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Mi Portafolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button wire:click="switchTab('inicio')" class="nav-link btn btn-link text-white {{ $activeTab === 'inicio' ? 'fw-bold text-warning' : '' }}">Inicio</button>
                    </li>
                    <li class="nav-item">
                        <button wire:click="switchTab('experiencia')" class="nav-link btn btn-link text-white {{ $activeTab === 'experiencia' ? 'fw-bold text-warning' : '' }}">Experiencia</button>
                    </li>
                    <li class="nav-item">
                        <button wire:click="switchTab('proyectos')" class="nav-link btn btn-link text-white {{ $activeTab === 'proyectos' ? 'fw-bold text-warning' : '' }}">Proyectos</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        @if($activeTab === 'inicio')
            <div class="card shadow-lg border-0 p-4">
                <img src="{{ asset('images/yo.jpg') }}" class="figure-img rounded img-fluid " alt="img_principal" style="height: 300px; width: 300px">
                <h1 class="display-5 fw-bold text-primary">¡Hola! Soy Miguel Rentería</h1>
                <p class="lead text-muted">Ingeniería en Sistemas Inteligentes. <br> 9no. Semestre</p>
                <p>A lo largo de mi carrera me han llamado la atención diversas materias pero de las que más me han gustado son las de Redes por lo que
                    me gustaría dedicarme a esta área de manera profecional. Busco prepararme para acreditarme en Cisco pasando la acreditación que ofrecen
                    de CCNA con la cual te abre muchas puertas ya que tiene un buen peso curricular. 
                </p>
                <hr class="my-4">
                
            </div>
        @endif

        @if($activeTab === 'experiencia')
            <div class="card shadow-lg border-0 p-4">
                <h2 class="mb-4 text-primary">Experiencia y Educación</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <img src="{{ asset('images/FI.jpg') }}" class="card-img-top rounded" alt="Sistema Clínico" style="height: 300px; width: 450px">
                        <h5 class="fw-bold">Ingeniería en Sistemas Inteligentes</h5>
                        <p class="text-muted mb-0">Universidad Autónoma de San Luis Potosí</p>
                        <p>Empece a estudiar en la poderosisíma UASLP en el 2022 y considero que para mediados del 2027 estaré egresando de la carrera.</p>
                    </li>
                    <li class="list-group-item">
                        <img src="{{ asset('images/LRT.jpg') }}" class="card-img-top rounded" alt="Sistema Clínico" style="height: 300px; width: 450px">
                        <h5 class="fw-bold">Becario de Laboratorio y Soporte de Redes</h5>
                        <p class="text-muted mb-0">Administración de equipos de red, switches Cisco y puntos de acceso.</p>
                        <p>Soy becario del laboratorio de redes y telematica desde febrero del 2026</p>
                    </li>
                </ul>
            </div>
        @endif

        @if($activeTab === 'proyectos')
            <div class="card shadow-lg border-0 p-4">
                <h2 class="mb-4 text-primary">Proyectos Realizados</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('images/unifarmacia.png') }}" class="card-img-top" alt="Sistema Clínico" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Sistema de Expediente Clínico</h5>
                                <p class="card-text">Software para gestión clínica basado en normativas oficiales y diagramas UML.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('images/Logo.png') }}" class="card-img-top" alt="Sistema Clínico" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">AlebriFest (Videojuego 2.5D)</h5>
                                <p class="card-text">Desarrollado en Unity 2022 con entornos híbridos 2D/3D.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('images/evotecno.png') }}" class="card-img-top" alt="Sistema Clínico" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Landing Page EvoTecno</h5>
                                <p class="card-text">Sitio web responsivo para negocio de electrónica con Bootstrap.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </main>
</div>