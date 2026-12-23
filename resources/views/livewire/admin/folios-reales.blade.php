<div class="">

    <div class="mb-2 lg:mb-5">

        <x-header>Folios reales I</x-header>

        <div class="flex gap-3 overflow-auto p-1">

            <input type="number" wire:model.live.debounce.500ms="filters.folio" placeholder="Folio" class="bg-white rounded-full text-sm">

            <select class="bg-white rounded-full text-sm" wire:model.live="filters.estado">

                <option value="">Estado</option>
                <option value="activo">Activo</option>
                <option value="captura">Captura</option>
                <option value="elaborado">Elaborado</option>
                <option value="rechazado">Rechazado</option>
                <option value="bloqueado">Bloqueado</option>
                <option value="pendiente">Pendiente</option>
                <option value="intactivo">Inactivo</option>

            </select>

            <input type="number" wire:model.live.debounce.500ms="filters.tomo" placeholder="Tomo" class="bg-white rounded-full text-sm">

            <input type="number" wire:model.live.debounce.500ms="filters.registro" placeholder="Registro" class="bg-white rounded-full text-sm">

            <input type="number" wire:model.live.debounce.500ms="filters.distrito" placeholder="Distrito" class="bg-white rounded-full text-sm">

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

                <x-table.heading sortable wire:click="sortBy('matriz')" :direction="$sort === 'matriz' ? $direction : null" >Matriz</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('folio')" :direction="$sort === 'folio' ? $direction : null" >Folio</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('estado')" :direction="$sort === 'estado' ? $direction : null" >estado</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('tomo_antecedente')" :direction="$sort === 'tomo_antecedente' ? $direction : null" >Tomo</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('registro_antecedente')" :direction="$sort === 'registro_antecedente' ? $direction : null" >Registro</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('numero_propiedad_antecedente')" :direction="$sort === 'numero_propiedad_antecedente' ? $direction : null" ># Propiedad</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('distrito_antecedente')" :direction="$sort === 'distrito_antecedente' ? $direction : null" >Distrito</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('created_at')" :direction="$sort === 'created_at' ? $direction : null">Registro</x-table.heading>
                <x-table.heading sortable wire:click="sortBy('updated_at')" :direction="$sort === 'updated_at' ? $direction : null">Actualizado</x-table.heading>
                @if(auth()->user()->hasRole('Administrador'))
                    <x-table.heading >Acciones</x-table.heading>
                @endif

            </x-slot>

            <x-slot name="body">

                @forelse ($folios as $folio)

                    <x-table.row wire:loading.class.delaylongest="opacity-50" wire:key="row-{{ $folio->id }}">

                        <x-table.cell title="Matriz">

                            @if($folio->matriz)

                                <span class="bg-green-400 p-1 rounded-full text-white text-xs mr-2">SI</span>

                            @else

                                <span class="bg-red-400 p-1 rounded-full text-white text-xs mr-2">No</span>

                            @endif

                        </x-table.cell>

                        <x-table.cell title="Folio">

                            {{ $folio->folio }}

                        </x-table.cell>

                        <x-table.cell title="Estado">

                            <span class="bg-{{ $folio->estado_color }} py-1 px-2 rounded-full text-white text-xs">{{ ucfirst($folio->estado) }}</span>

                        </x-table.cell>

                        <x-table.cell title="Tomo">

                            {{ $folio->tomo_antecedente ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="Registro">

                            {{ $folio->registro_antecedente ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="# Propiedad">

                            {{ $folio->numero_propiedad_antecedente ?? 'N/A' }}

                        </x-table.cell>

                        <x-table.cell title="Distrito">

                            {{ App\Constantes\Constantes::DISTRITOS[$folio->distrito_antecedente] }}

                        </x-table.cell>

                        <x-table.cell title="Registrado">

                            <span class="font-semibold">@if($folio->creadoPor != null)Registrado por: {{$folio->creadoPor->name}} @else Registro: @endif</span> <br>

                            {{ $folio->created_at }}

                        </x-table.cell>

                        <x-table.cell title="Actualizado">

                            <span class="font-semibold">@if($folio->actualizadoPor != null)Actualizado por: {{$folio->actualizadoPor->name}} @else Actualizado: @endif</span> <br>

                            {{ $folio->updated_at }}

                        </x-table.cell>

                        @if(auth()->user()->hasRole('Administrador'))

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

                                        @if($folio->estado != 'captura')

                                            @can('Envia a captura')

                                                <button
                                                    wire:click="enviarCaptura({{ $folio->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:confirm="¿Esta seguro que desea enviar a captura?"
                                                    class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                    role="menuitem">
                                                    Enviar a captura
                                                </button>

                                            @endif

                                        @endif

                                        <a
                                            href="{{ route('ver_folio_real', $folio) }}"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Ver folio real
                                        </a>

                                        @if(!$folio->matriz)

                                            @can('Convertir en matriz')

                                                <button
                                                    wire:click="cambiarAFolioMatriz({{ $folio->id }})"
                                                    wire:confirm="¿Esta seguro que desea convertir el folio en folio matriz?"
                                                    wire:loading.attr="disabled"
                                                    class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                    role="menuitem">
                                                    Convertir en matriz
                                                </button>

                                            @endif

                                        @else

                                            @can('Convertir en matriz')

                                                <button
                                                    wire:click="cambiarAFolioMatriz({{ $folio->id }})"
                                                    wire:confirm="¿Esta seguro que desea convertir el folio en folio matriz?"
                                                    wire:loading.attr="disabled"
                                                    class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                    role="menuitem">
                                                    Revertir matriz
                                                </button>

                                            @endif

                                        @endif

                                        <a
                                            href="{{ route('auditoria') . "?modelo=FolioReal&modelo_id=" . $folio->id }}"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Auditar
                                        </a>

                                        <button
                                            wire:click="borrarFolioReal({{ $folio->id }})"
                                            wire:confirm="¿Esta seguro que desea borar el folio real? Todos sus movimientos registrales seran eliminados, la información no podrá ser recuperada."
                                            wire:loading.attr="disabled"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Borrar folio real
                                        </button>

                                        <button
                                            wire:click="imprimirCaratula({{ $folio->id }})"
                                            wire:loading.attr="disabled"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Imprimir caraturla
                                        </button>

                                        @if($folio->estado == 'activo')

                                            <button
                                                wire:click="inactivarFolioReal({{ $folio->id }})"
                                                wire:loading.attr="disabled"
                                                wire:confirm="¿Esta seguro que desea inactivar el folio real?"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Inactivar folio real
                                            </button>

                                        @endif

                                        @if($folio->estado == 'inactivo')

                                            <button
                                                wire:click="activarFolioReal({{ $folio->id }})"
                                                wire:loading.attr="disabled"
                                                wire:confirm="¿Esta seguro que desea activar el folio real?"
                                                class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                                role="menuitem">
                                                Activar folio real
                                            </button>

                                        @endif

                                        <button
                                            wire:click="abrirModalAntecedente({{ $folio->id }})"
                                            wire:loading.attr="disabled"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100"
                                            role="menuitem">
                                            Cambiar antecedente
                                        </button>

                                    </div>

                                </div>

                            </x-table.cell>

                        @endif

                    </x-table.row>

                @empty

                    <x-table.row>

                        <x-table.cell colspan="10">

                            <div class="bg-white text-gray-500 text-center p-5 rounded-full text-lg">

                                No hay resultados.

                            </div>

                        </x-table.cell>

                    </x-table.row>

                @endforelse

            </x-slot>

            <x-slot name="tfoot">

                <x-table.row>

                    <x-table.cell colspan="10" class="bg-gray-50">

                        {{ $folios->links()}}

                    </x-table.cell>

                </x-table.row>

            </x-slot>

        </x-table>

    </div>

    <x-dialog-modal wire:model="modalReasignar" maxWidth="sm">

        <x-slot name="title">

            Reasignar folio

        </x-slot>

        <x-slot name="content">

            <div class="flex flex-col md:flex-row justify-between gap-3 mb-3">

                <x-input-group for="usuario_id" label="Usuario" :error="$errors->first('usuario_id')" class="w-full">

                    <x-input-select id="usuario_id" wire:model="usuario_id" class="w-full">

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
                    wire:click="reasignar"
                    wire:loading.attr="disabled"
                    wire:target="reasignar">

                    <img wire:loading wire:target="reasignar" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Reasignar</span>
                </x-button-blue>

                <x-button-red
                    wire:click="$toggle('modalReasignar')"
                    wire:loading.attr="disabled"
                    wire:target="$toggle('modalReasignar')"
                    type="button">
                    Cerrar
                </x-button-red>

            </div>

        </x-slot>

    </x-dialog-modal>

    <x-dialog-modal wire:model="modal_antecedente" maxWidth="sm">

        <x-slot name="title">

            Cambiar antecedente

        </x-slot>

        <x-slot name="content">

            <div class="flex flex-col md:flex-row justify-between gap-3 mb-3">

                <x-input-group for="modelo_editar.tomo_antecedente" label="Tomo" :error="$errors->first('modelo_editar.tomo_antecedente')" class="w-full">

                    <x-input-text type="number" id="modelo_editar.tomo_antecedente" wire:model="modelo_editar.tomo_antecedente" />

                </x-input-group>

                <x-input-group for="modelo_editar.registro_antecedente" label="Registro" :error="$errors->first('modelo_editar.registro_antecedente')" class="w-full">

                    <x-input-text type="number" id="modelo_editar.registro_antecedente" wire:model="modelo_editar.registro_antecedente" />

                </x-input-group>

            </div>

            <div class="flex flex-col md:flex-row justify-between gap-3 mb-3">

                <x-input-group for="modelo_editar.numero_propiedad_antecedente" label="Número de propiedad" :error="$errors->first('modelo_editar.numero_propiedad_antecedente')" class="w-full">

                    <x-input-text type="number" id="modelo_editar.numero_propiedad_antecedente" wire:model="modelo_editar.numero_propiedad_antecedente" />

                </x-input-group>

                <x-input-group for="modelo_editar.distrito_antecedente" label="Distrito" :error="$errors->first('modelo_editar.distrito_antecedente')" class="w-full">

                    <x-input-select id="modelo_editar.distrito_antecedente" wire:model="modelo_editar.distrito_antecedente" class="w-full">

                        <option value="">Seleccione una opción</option>

                        @foreach ($distritos as $key => $value)

                            <option value="{{ $key }}">{{ $value }}</option>

                        @endforeach

                    </x-input-select>

                </x-input-group>

            </div>

        </x-slot>

        <x-slot name="footer">

            <div class="flex gap-3">

                <x-button-blue
                    wire:click="cambiarAntecedente"
                    wire:loading.attr="disabled"
                    wire:target="cambiarAntecedente">

                    <img wire:loading wire:target="cambiarAntecedente" class="mx-auto h-4 mr-1" src="{{ asset('storage/img/loading3.svg') }}" alt="Loading">

                    <span>Actualizar</span>
                </x-button-blue>

                <x-button-red
                    wire:click="$toggle('modal_antecedente')"
                    wire:loading.attr="disabled"
                    wire:target="$toggle('modal_antecedente')"
                    type="button">
                    Cerrar
                </x-button-red>

            </div>

        </x-slot>

    </x-dialog-modal>

</div>
