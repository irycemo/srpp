<div class="">

    <div class="mb-2 lg:mb-5">

        <x-header>Movimientos Registrales</x-header>

        <div class="flex gap-3 overflow-auto p-1">

            <select class="bg-white rounded-full text-sm" wire:model.live="filters.año">

                <option value="">Año</option>

                @foreach ($años as $año)

                    <option value="{{ $año }}">{{ $año }}</option>

                @endforeach

            </select>

            <input type="number" wire:model.live.debounce.500ms="filters.tramite" placeholder="# control" class="bg-white rounded-full text-sm w-24">

            <input type="number" wire:model.live.debounce.500ms="filters.usuario" placeholder="Usuario" class="bg-white rounded-full text-sm w-20">

            <input type="number" wire:model.live.debounce.500ms="filters.folio_real" placeholder="F. Real" class="bg-white rounded-full text-sm w-24">

            <input type="number" wire:model.live.debounce.500ms="filters.folio" placeholder="M.R." class="bg-white rounded-full text-sm w-24">

            <select class="bg-white rounded-full text-sm w-min" wire:model.live="filters.estado">

                <option value="">Seleccione un estado</option>
                <option value="nuevo">Nuevo</option>
                <option value="no recibido">No Recibido</option>
                <option value="elaborado">Elaborado</option>
                <option value="captura">Captura</option>
                <option value="finalizado">Finalizado</option>
                <option value="concluido">Concluido</option>
                <option value="rechazado">Rechazado</option>
                <option value="carga_parcial">Carga parcial</option>
                <option value="precalificacion">Precalificación</option>
                <option value="pendiente">Pendiente</option>

            </select>

            <input type="number" wire:model.live.debounce.500ms="filters.tomo" placeholder="Tomo" class="bg-white rounded-full text-sm w-24">

            <input type="number" wire:model.live.debounce.500ms="filters.registro" placeholder="Registro" class="bg-white rounded-full text-sm w-24">

            <select class="bg-white rounded-full text-sm" wire:model.live="filters.distrito">

                <option value="">Seleccione un distrito</option>

                @foreach ($distritos as $key => $distrito)

                    <option value="{{ $key }}">{{ $distrito }}</option>

                @endforeach

            </select>

            <select class="bg-white rounded-full text-sm" wire:model.live="filters.usuario_asignado">

                <option value="">Seleccione un usuario asignado</option>

                @foreach ($usuarios_filtro as $usuario)

                    <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>

                @endforeach

            </select>

            <x-input-select class="bg-white rounded-full text-sm w-min" wire:model.live="pagination">

                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>

            </x-input-select>

        </div>

    </div>

    <div class="overflow-x-auto rounded-lg shadow-xl border-t-2 border-t-gray-500">

        <x-table>

            <x-slot name="head">

                <x-table.heading ># Control</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('folio')" :direction="$sort === 'folio' ? $direction : null" >M.R.</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('estado')" :direction="$sort === 'estado' ? $direction : null" >estado</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('tomo')" :direction="$sort === 'tomo' ? $direction : null" >Tomo</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('registro')" :direction="$sort === 'registro' ? $direction : null" >Registro</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('numero_propiedad')" :direction="$sort === 'numero_propiedad' ? $direction : null" ># Propiedad</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('distrito')" :direction="$sort === 'distrito' ? $direction : null" >Distrito</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('servicio_nombre')" :direction="$sort === 'servicio_nombre' ? $direction : null" >Servicio</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('usuario_asignado')" :direction="$sort === 'usuario_asignado' ? $direction : null" >Asignado a</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('created_at')" :direction="$sort === 'created_at' ? $direction : null">Registro</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('updated_at')" :direction="$sort === 'updated_at' ? $direction : null">Actualizado</x-table.heading>
                @if(auth()->user()->hasRole(['Administrador', 'Jefe de departamento jurídico', 'Jefe de departamento certificaciones', 'Jefe de departamento inscripciones', 'Supervisor uruapan', 'Supervisor inscripciones', 'Supervisor certificaciones']))
                    <x-table.heading >Acciones</x-table.heading>
                @endif

            </x-slot>

            <x-slot name="body">

                @forelse ($this->movimientos as $movimiento)

                    <x-table.row wire:loading.class.delaylongest="opacity-50" wire:key="row-{{ $movimiento->id }}">

                        <x-table.cell title="# Control">

                            <span class="whitespace-nowrap">{{ $movimiento->año }}-{{ $movimiento->tramite }}-{{ $movimiento->usuario }}</span>

                        </x-table.cell>

                        <x-table.cell title="M.R.">

                            <span class="whitespace-nowrap flex items-center justify-center">

                                @if($movimiento->folioReal?->estado == 'pendiente')

                                    <span class="bg-pink-400 px-1 rounded-full text-white text-xs mr-2">P</span>

                                @elseif($movimiento->folioReal?->estado == 'captura')

                                    <span class="bg-yellow-400 px-1 rounded-full text-white text-xs mr-2">C</span>

                                @elseif($movimiento->folioReal?->estado == 'elaborado')

                                    <span class="bg-green-400 px-1 rounded-full text-white text-xs mr-2">E</span>

                                @elseif($movimiento->folioReal?->estado == 'inactivo')

                                    <span class="bg-gray-400 px-1 rounded-full text-white text-xs mr-2">I</span>

                                @elseif($movimiento->folioReal?->estado == 'bloqueado')

                                    <span class="bg-red-400 px-1 rounded-full text-white text-xs mr-2">B</span>

                                @endif

                                @if($movimiento->folioReal?->matriz) <span class="bg-pink-400 px-1 rounded-full text-white text-xs mr-2">M</span> @endif{{ $movimiento->folioReal?->folio }}-{{ $movimiento->folio }}

                            </span>

                        </x-table.cell>

                        <x-table.cell title="Estado">

                            <span class="bg-{{ $movimiento->estado_color }} py-1 px-2 rounded-full text-white text-xs whitespace-nowrap">{{ ucfirst($movimiento->estado) }}</span>

                        </x-table.cell>

                        <x-table.cell title="Tomo">

                            {{ $movimiento->tomo ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="Registro">

                            {{ $movimiento->registro ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="# Propiedad">

                            {{ $movimiento->numero_propiedad ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="Distrito">

                            {{ $movimiento->distrito }}

                        </x-table.cell>

                        <x-table.cell title="Servicio">

                            {{ $movimiento->servicio_nombre ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="Asignado a">

                            {{ $movimiento->asignadoA?->name }}

                        </x-table.cell>

                        <x-table.cell title="Registrado">

                            <span class="lg:hidden absolute top-0 left-0 bg-blue-300 px-2 text-[10px] text-white font-bold uppercase rounded-br-xl">Registrado</span>

                            {{ $movimiento->created_at }}

                        </x-table.cell>

                        <x-table.cell title="Actualizado">

                            <span class="font-semibold">@if($movimiento->actualizadoPor != null)Actualizado por: {{$movimiento->actualizadoPor->name}} @else Actualizado: @endif</span> <br>

                            {{ $movimiento->updated_at }}

                        </x-table.cell>

                        @if(auth()->user()->hasRole(['Administrador', 'Jefe de departamento jurídico', 'Jefe de departamento certificaciones', 'Jefe de departamento inscripciones', 'Supervisor uruapan', 'Supervisor inscripciones', 'Supervisor certificaciones']))

                            <x-table.cell title="Acciones">

                                <div class="ml-3 relative" x-data="{ open_drop_down:false }">

                                    <div>

                                        <button x-on:click="open_drop_down=true" type="button" class="rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                            </svg>

                                        </button>

                                    </div>

                                    <div x-cloak x-show="open_drop_down" x-on:click="open_drop_down=false" x-on:click.away="open_drop_down=false" class="z-50 origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu">

                                        @can('Reasignar movimiento')

                                            <button
                                                wire:click="abrirModalReasignarUsuario({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Reasignar usuario
                                            </button>

                                            {{-- <button
                                                wire:click="abrirModalReasignarSupervisor({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Reasignar supervisor
                                            </button> --}}

                                        @endif

                                        @if(in_array($movimiento->estado, ['elaborado', 'finalizado', 'concluido', 'captura']))

                                            <button
                                                wire:click="abrirModalCorreccion({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Enviar a corrección
                                            </button>

                                        @endif

                                        @if(in_array($movimiento->estado, ['precalificacion', 'nuevo', 'no recibido', 'correccion', 'pendiente']))

                                            <button
                                                wire:click="abrirModalRechazar({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Rechazar
                                            </button>

                                        @endif

                                        @can('Auditoria')

                                            <a
                                                href="{{ route('auditoria') . "?modelo=MovimientoRegistral&modelo_id=" . $movimiento->id }}"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Auditar
                                            </a>

                                        @endcan

                                        @if($movimiento->rechazos_count)

                                            <button
                                                wire:click="abrirModalRechazos({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Ver rechazos
                                            </button>

                                        @endif

                                        <button
                                            wire:click="abrirModalCambiarAntecedente({{ $movimiento->id }})"
                                            wire:loading.attr="disabled"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Cambiar antecedente
                                        </button>

                                        @if(auth()->user()->hasRole('Administrador'))

                                            <button
                                                wire:click="imprimirCaratulaMovimiento({{ $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Reimprimir caratula
                                            </button>

                                        @endif

                                        @can('Autorizar impresión anticipada')

                                            <button
                                                wire:click="autorizarImpresionAnticipada({{  $movimiento->id }})"
                                                wire:loading.attr="disabled"
                                                wire:confirm="¿Esta seguro que desea autorizar la impresión anticipada?"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Autorizar imipresión anticipada
                                            </button>

                                        @endcan

                                        @can("Eliminar movimiento registral")

                                            <button
                                                wire:click="eliminarMovimientoRegistral({{ $movimiento->id }}, 1)"
                                                wire:loading.attr="disabled"
                                                wire:confirm="¿Esta seguro que desea eliminar el movimiento registral? Si tiene movimientos asociados estos tambien seran eliminados."
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Eliminar
                                            </button>

                                            <button
                                                wire:click="eliminarMovimientoRegistral({{ $movimiento->id }}, 0)"
                                                wire:loading.attr="disabled"
                                                wire:confirm="¿Esta seguro que desea eliminar el movimiento registral? Si tiene movimientos asociados estos tambien seran eliminados."
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Forzar Eliminar
                                            </button>

                                        @endif

                                        <button
                                            wire:click="abrirModalVer({{ $movimiento->id }}, 0)"
                                            wire:loading.attr="disabled"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Ver trámite
                                        </button>

                                    </div>

                                </div>

                            </x-table.cell>

                        @endif

                    </x-table.row>

                @empty

                    <x-table.row>

                        <x-table.cell colspan="15">

                            <div class="bg-white text-gray-500 text-center p-5 rounded-full text-lg">

                                No hay resultados.

                            </div>

                        </x-table.cell>

                    </x-table.row>

                @endforelse

            </x-slot>

            <x-slot name="tfoot">

                <x-table.row>

                    <x-table.cell colspan="15" class="bg-gray-50">

                        {{ $this->movimientos->links()}}

                    </x-table.cell>

                </x-table.row>

            </x-slot>

        </x-table>

    </div>

    <x-dialog-modal wire:model="modalReasignarUsuario" maxWidth="sm">

        <x-slot name="title">

            Reasignar usuario

        </x-slot>

        <x-slot name="content">

            <div class="flex flex-col md:flex-row justify-between gap-3 mb-3">

                <x-input-group for="modelo_editar.usuario_asignado" label="Área" :error="$errors->first('modelo_editar.usuario_asignado')" class="w-full">

                    <x-input-select id="modelo_editar.usuario_asignado" wire:model="modelo_editar.usuario_asignado" class="w-full">

                        <option value="">Seleccione una opción</option>

                        @foreach ($usuarios as $usuario)

                            <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>

                        @endforeach

                    </x-input-select>

                </x-input-group>

            </div>

        </x-slot>

        <x-slot name="footer">

            <div class="flex gap-3">

                <x-button-blue
                    wire:click="reasignarUsuario"
                    wire:loading.attr="disabled"
                    wire:target="reasignarUsuario">

                    <img wire:loading wire:target="reasignarUsuario" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Reasignar</span>
                </x-button-blue>

                <x-button-blue
                    wire:click="reasignarUsuarioAleatoriamente"
                    wire:loading.attr="disabled"
                    wire:target="reasignarUsuarioAleatoriamente">

                    <img wire:loading wire:target="reasignarUsuarioAleatoriamente" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Aleatorio</span>
                </x-button-blue>

                <x-button-red
                    wire:click="$toggle('modalReasignarUsuario')"
                    wire:loading.attr="disabled"
                    wire:target="$toggle('modalReasignarUsuario')"
                    type="button">
                    Cerrar
                </x-button-red>

            </div>

        </x-slot>

    </x-dialog-modal>

    <x-dialog-modal wire:model="modalReasignarSupervisor" maxWidth="sm">

        <x-slot name="title">

            Reasignar supervisor

        </x-slot>

        <x-slot name="content">

            <div class="flex flex-col md:flex-row justify-between gap-3 mb-3">

                <x-input-group for="modelo_editar.usuario_supervisor" label="Área" :error="$errors->first('modelo_editar.usuario_supervisor')" class="w-full">

                    <x-input-select id="modelo_editar.usuario_supervisor" wire:model="modelo_editar.usuario_supervisor" class="w-full">

                        <option value="">Seleccione una opción</option>

                        @foreach ($supervisores as $supervisor)

                            <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>

                        @endforeach

                    </x-input-select>

                </x-input-group>

            </div>

        </x-slot>

        <x-slot name="footer">

            <div class="flex gap-3">

                <x-button-blue
                    wire:click="reasignarSupervisor"
                    wire:loading.attr="disabled"
                    wire:target="reasignarSupervisor">

                    <img wire:loading wire:target="reasignarSupervisor" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Reasignar</span>
                </x-button-blue>

                <x-button-blue
                    wire:click="reasignarSupervisor()"
                    wire:loading.attr="disabled"
                    wire:target="reasignarSupervisor()">

                    <img wire:loading wire:target="reasignarSupervisor()" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Reasignar aleatoriamente</span>
                </x-button-blue>

                <x-button-red
                    wire:click="$toggle('modalReasignarSupervisor')"
                    wire:loading.attr="disabled"
                    wire:target="$toggle('modalReasignarSupervisor')"
                    type="button">
                    Cerrar
                </x-button-red>

            </div>

        </x-slot>

    </x-dialog-modal>

    @include('livewire.comun.inscripciones.modal-correccion')

    @include('livewire.comun.inscripciones.modal-rechazar')

    @include('livewire.comun.inscripciones.modal-rechazos')

    @include('livewire.comun.inscripciones.modal-cambiar-antecedente')

    <x-dialog-modal wire:model="modal_ver_tramite">

        <x-slot name="title">

            <h1 class="text-lg tracking-widest rounded-xl border-gray-500 text-center mb-5">Trámite</h1>

        </x-slot>

        <x-slot name="content">

            <div>

                @if ($modelo_editar->id)

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Número de control:</strong> {{ $modelo_editar->año }}-{{ $modelo_editar->tramite }}-{{ $modelo_editar->usuario }}</p>

                        </div>

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Estado:</strong> {{ Str::ucfirst($modelo_editar->estado) }}</p>

                        </div>

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Servicio:</strong> {{ $modelo_editar->servicio_nombre }}</p>

                        </div>

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Tipo de servicio:</strong> {{ Str::ucfirst($modelo_editar->tipo_servicio) }}</p>

                        </div>

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Solicitante:</strong>{{ $modelo_editar->solicitante }}</p>

                        </div>

                        @if ($modelo_editar->tomo_gravamen)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Tomo gravamen:</strong> {{ $modelo_editar->tomo_gravamen }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->registro_gravamen)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Registro gravamen:</strong> {{ $modelo_editar->registro_gravamen }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->numero_oficio)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Número de oficio:</strong> {{ $modelo_editar->numero_oficio }}</p>

                            </div>

                        @endif

                        <div class="rounded-lg bg-gray-100 py-1 px-2">

                            <p><strong>Monto:</strong> ${{ number_format($modelo_editar->monto, 2) }}</p>

                        </div>

                        @if ($modelo_editar->fecha_entrega)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Fecha de entrega:</strong> {{ $modelo_editar->fecha_entrega->format('d-m-Y') }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->fecha_pago)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Fecha de pago:</strong> {{ $modelo_editar->fecha_pago }}</p>

                            </div>

                        @endif

                        <span class="lg:col-span-2 text-center ">Antecedente</span>

                        @if ($modelo_editar->folio_real)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Folio real:</strong> {{ $modelo_editar->folio_real }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->tomo)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Tomo:</strong> {{ $modelo_editar->tomo }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->registro)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Registro:</strong> {{ $modelo_editar->registro }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->numero_propiedad)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Número de propiedad:</strong> {{ $modelo_editar->numero_propiedad }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->distrito)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Distrito:</strong> {{ $modelo_editar->distrito }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->seccion)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Sección:</strong> {{ $modelo_editar->seccion }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->tipo_documento)

                            <span class="lg:col-span-2 text-center ">Documento de entrada</span>

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Tipo de documento:</strong> {{ $modelo_editar->tipo_documento }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->autoridad_cargo)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Autoridad cargo:</strong> {{ $modelo_editar->autoridad_cargo }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->autoridad_nombre)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Nombre autoridad:</strong> {{ $modelo_editar->autoridad_nombre }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->autoridad_numero)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Número autoridad:</strong> {{ $modelo_editar->autoridad_numero }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->numero_documento)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Número de documento:</strong> {{ $modelo_editar->numero_documento }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->fecha_emision)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Fecha de emisión:</strong> {{ $modelo_editar->fecha_emision }}</p>

                            </div>

                        @endif

                        @if ($modelo_editar->procedencia)

                            <div class="rounded-lg bg-gray-100 py-1 px-2">

                                <p><strong>Procedencia:</strong> {{ $modelo_editar->procedencia }}</p>

                            </div>

                        @endif

                    </div>

                @endif

            </div>

        </x-slot>

        <x-slot name="footer">

            <div class="flex gap-3">

                <x-button-red
                    wire:click="$toggle('modal_ver_tramite')"
                    wire:loading.attr="disabled"
                    wire:target="$toggle('modal_ver_tramite')"
                    type="button">
                    Cerrar
                </x-button-red>

            </div>

        </x-slot>

    </x-dialog-modal>

</div>
