<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Gestão de Rotas</h4>
                </div>
            </div>
            <div class="iq-card-body">
                @if(session()->has('success'))
                    <x-alert-success></x-alert-success>
                @endif

                @if(session()->has('delete'))
                    <x-alert-delete></x-alert-delete>
                @endif
                <div class="table-responsive">
                    <div class="row justify-content-between">
                        <div class="col-sm-12 col-md-6">
                            <div id="user_list_datatable_info" class="dataTables_filter">
                                <form class="mr-3 position-relative">
                                    <div class="form-group mb-0">
                                        <input wire:model.live="search" type="search" class="form-control"
                                               placeholder="procurar..." aria-controls="user-list-table">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="user-list-files d-flex float-right">
                                <button wire:click="create()" data-toggle="modal" data-target=".add-edit-modal"
                                        type="button" class="btn mb-3 btn-primary">
                                    <i class="ri-add-fill"></i> Adicionar
                                </button>
                            </div>
                        </div>
                    </div>

                    <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
                           aria-describedby="user-list-page-info">
                        <thead>
                        <tr>
                            <th>Viatura</th>
                            <th>Condutor</th>
                            <th>Nome da Rota</th>
                            <th>Tipo</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!$items->isEmpty())
                            @foreach($items as $Allocation)
                                <tr>
                                    <td>{{ $Allocation->vehicle->license_plate ?? 'N/A' }}</td>
                                    <td>{{ $Allocation->driver->first_name ?? '' }} {{ $Allocation->driver->last_name ?? 'N/A' }}</td>
                                    <td>{{ $Allocation->name ?? '-' }}</td>
                                    <td>{{ $Allocation->allocationType->name ?? 'N/A' }}</td>
                                    <td>{{ $Allocation->start_date?->format('d/m/Y') }}</td>
                                    <td>{{ $Allocation->end_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($Allocation->status) {
                                                'Active'    => 'badge-success',
                                                'Inactive'  => 'badge-secondary',
                                                'Suspended' => 'badge-warning',
                                                default     => 'badge-secondary',
                                            };
                                            $statusLabel = match($Allocation->status) {
                                                'Active'    => 'Activo',
                                                'Inactive'  => 'Inactivo',
                                                'Suspended' => 'Suspenso',
                                                default     => $Allocation->status,
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center list-user-action">
                                            <a class="iq-bg-primary"
                                               data-placement="top" title=""
                                               data-original-title="Apagar" href="#"
                                               wire:click="find({{ $Allocation->id }})"
                                               data-toggle="modal" data-target=".delete-modal">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>
                                            <a class="iq-bg-primary"
                                               data-placement="top" title=""
                                               data-original-title="Editar" href="#"
                                               wire:click="edit({{ $Allocation->id }})"
                                               data-toggle="modal" data-target=".add-edit-modal">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center">Não tem registos</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-between mt-3">
                    <div id="user-list-page-info" class="col-md-6">
                        <span>
                            Mostrando {{ $items->firstItem() ?? 0 }} a {{ $items->lastItem() ?? 0 }}
                            de {{ $items->total() }} resultados
                        </span>
                    </div>
                    <div class="col-md-6">
                        {{ $items->links('components.pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL ADD / EDIT --}}
    <div wire:ignore.self class="modal fade add-edit-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modal_mode }} Rota</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="store" method="POST">
                    <div class="modal-body">

                        {{-- Linha 1: Nome da Rota + Tipo --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Nome da Rota <span class="text-danger">*</span></label>
                                    <input wire:model="name" type="text"
                                           class="form-control form-control-lg"
                                           placeholder="Ex: Maputo - Matola">
                                    <div class="text-danger">@error('name') {{ $message }} @enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Tipo <span class="text-danger">*</span></label>
                                    <select wire:model="allocation_type_id" class="form-control form-control-lg">
                                        <option value="">— Seleccione o tipo —</option>
                                        @foreach($allocationTypes as $type)
                                            <option value="{{ $type->id }}">
                                                {{ $type->name }}
                                                @if($type->description) — {{ $type->description }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="text-danger">@error('allocation_type_id') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Linha 2: Origem + Destino --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Origem <span class="text-danger">*</span></label>
                                    <input wire:model="origin" type="text"
                                           class="form-control form-control-lg"
                                           placeholder="Ex: Maputo Centro">
                                    <div class="text-danger">@error('origin') {{ $message }} @enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Destino <span class="text-danger">*</span></label>
                                    <input wire:model="destination" type="text"
                                           class="form-control form-control-lg"
                                           placeholder="Ex: Matola Rio">
                                    <div class="text-danger">@error('destination') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Linha 3: Veículo + Condutor --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Veículo <span class="text-danger">*</span></label>
                                    <select wire:model="vehicle_id" class="form-control form-control-lg">
                                        <option value="">Seleccione um veículo</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}">{{ $vehicle->license_plate }}</option>
                                        @endforeach
                                    </select>
                                    <div class="text-danger">@error('vehicle_id') {{ $message }} @enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Condutor <span class="text-danger">*</span></label>
                                    <select wire:model="driver_id" class="form-control form-control-lg">
                                        <option value="">— Selecione condutor —</option>
                                        @foreach($drivers as $driver)
                                            <option value="{{ $driver->driver_id }}">{{ $driver->driver_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="text-danger">@error('driver_id') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Linha 4: Data Início + Data Fim --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Data de Início <span class="text-danger">*</span></label>
                                    <input wire:model="start_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('start_date') {{ $message }} @enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Data de Fim <small class="text-muted">(opcional)</small></label>
                                    <input wire:model="end_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('end_date') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Linha 5: Km Inicial + Km Final --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Quilometragem Inicial</label>
                                    <input wire:model="start_mileage" type="number" step="0.01"
                                           class="form-control form-control-lg" placeholder="0.00">
                                    <div class="text-danger">@error('start_mileage') {{ $message }} @enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Quilometragem Final <small class="text-muted">(opcional)</small></label>
                                    <input wire:model="end_mileage" type="number" step="0.01"
                                           class="form-control form-control-lg" placeholder="0.00">
                                    <div class="text-danger">@error('end_mileage') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Linha 6: Status --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="pb-0">Status <span class="text-danger">*</span></label>
                                    <select wire:model="status" class="form-control form-control-lg">
                                        <option value="">Seleccione um status</option>
                                        <option value="Active">Activo</option>
                                        <option value="Inactive">Inactivo</option>
                                        <option value="Suspended">Suspenso</option>
                                    </select>
                                    <div class="text-danger">@error('status') {{ $message }} @enderror</div>
                                </div>
                            </div>
                        </div>

                        {{-- Notas --}}
                        <div class="form-group">
                            <label class="pb-0">Notas <small class="text-muted">(opcional)</small></label>
                            <textarea wire:model="notes" class="form-control form-control-lg"
                                      rows="3" placeholder="Adicionar notas..."></textarea>
                            <div class="text-danger">@error('notes') {{ $message }} @enderror</div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div wire:ignore.self class="modal fade delete-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Apagar Alocação</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja apagar esta alocação (ID: {{ $id }})?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" wire:click="delete({{ $id }})" class="btn btn-primary">Apagar</button>
                </div>
            </div>
        </div>
    </div>
</div>