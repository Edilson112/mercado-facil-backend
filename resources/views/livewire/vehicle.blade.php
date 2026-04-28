<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Viaturas</h4>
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
                            <div class="col-sm-12 col-md-8">
                                <div id="user_list_datatable_info" class="dataTables_filter">
                                    <form class="mr-3 position-relative">
                                        <div class="form-group mb-0">
                                            <input wire:model.live="search" type="search" class="form-control"
                                                placeholder="pesquisar por matricula, marca" aria-controls="user-list-table">
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <div class="form-group mb-0">
                                    <select wire:model.live="filterStatus" class="form-control">
                                        <option value="">Todos Status</option>
                                        <option value="Ativo">Ativo</option>
                                        <option value="Manutenção">Manutenção</option>
                                        <option value="Inativo">Inativo</option>
                                    </select>
                                </div>

                                <div class="form-group mb-0">
                                    <select wire:model.live="filterFuel" class="form-control">
                                        <option value="">Todos Status</option>
                                        <option value="Gasolina">Gas</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Elétrico">Elétrico</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-between mt-2">
                            <div class="col-sm-12 col-md-12">
                                <div class="user-list-files d-flex justify-content-end">
                                    <button wire:click="create()" data-toggle="modal" data-target=".add-edit-modal"
                                        type="button" class="btn mb-3 btn-primary">
                                        <i class="ri-add-fill"></i>Nova Viatura
                                    </button>
                                </div>
                            </div>
                        </div>

                        <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
                            aria-describedby="user-list-page-info">
                            <thead>
                                <tr>
                                    <th>Matricula</th>
                                    <th>Marca/Modelo</th>
                                    <th>Ano</th>
                                    <th>Cor</th>
                                    <th>Data/Aquisição</th>
                                    <th>Estado</th>
                                    <th>Tipo/Combustível</th>
                                    <th>Kilometragem_Inicial</th>
                                    <th>Capacidade_Passageiros</th>
                                    <th>Preço de Compra</th>
                                    <th>Condutor</th>
                                    <th>Accoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!$vehicles->isEmpty())
                                @foreach($vehicles as $vehicle)
                                <tr>
                                    <td>{{ $vehicle->license_plate }}</td>
                                    <td>{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                                    <td>{{ $vehicle->year }}</td>
                                    <td>{{ $vehicle->color }}</td>
                                    <td>{{ $vehicle->acquisition_date }}</td>
                                    <td>{{ $vehicle->status }}</td>
                                    <td>{{ $vehicle->fuel_type }}</td>
                                    <td>{{ $vehicle->initial_mileage }}</td>
                                    <td>{{ $vehicle->passenger_capacity }}</td>
                                    <td>{{ $vehicle->purchase_price }}</td>
                                    <td>
                                        @forelse($vehicle->drivers as $driver)
                                             {{ $driver->first_name }} {{ $driver->last_name }}
                                             </span>
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    <td>
                                        <div class="d-flex align-vehicles-center justify-content-center list-user-action">
                                            <a class="iq-bg-primary" data-placement="top" title="Editar" href="#"
                                                wire:click.prevent="edit({{ $vehicle->id }})"
                                                data-toggle="modal" data-target=".add-edit-modal">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                            <a class="iq-bg-danger" data-placement="top" title="Apagar" href="#"
                                                wire:click.prevent="find({{ $vehicle->id }})"
                                                data-toggle="modal" data-target=".delete-modal">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="12">Não tem registos</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-between mt-3">
                        <div id="user-list-page-info" class="col-md-6">
                            <span>
                                Mostrando {{ $vehicles->firstItem() }} a {{ $vehicles->lastItem() }}
                                de {{ $vehicles->total() }} resultados
                            </span>
                        </div>
                        <div class="col-md-6">
                            {{ $vehicles->links('components.pagination') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- add e edit modal --}}
        <div wire:ignore.self class="modal fade add-edit-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $modal_mode ?? 'Novo' }} Veículo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form wire:submit.prevent="store">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Matricula</label>
                                    <input wire:model="license_plate" type="text" class="form-control form-control-lg" placeholder="Nr Matricula">
                                    <div class="text-danger">@error('license_plate') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Fabricante</label>
                                    <input wire:model="brand" type="text" class="form-control form-control-lg" placeholder="Fabricante">
                                    <div class="text-danger">@error('brand') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Modelo</label>
                                    <input wire:model="model" type="text" class="form-control form-control-lg" placeholder="Modelo">
                                    <div class="text-danger">@error('model') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Ano</label>
                                    <input wire:model="year" type="text" class="form-control form-control-lg" placeholder="Ano">
                                    <div class="text-danger">@error('year') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Cor</label>
                                    <input wire:model="color" type="text" class="form-control form-control-lg" placeholder="Cor">
                                    <div class="text-danger">@error('color') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="pb-0">Data de Aquisição</label>
                                    <input wire:model="acquisition_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('acquisition_date') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Capacidade de Passageiros</label>
                                    <input wire:model="passenger_capacity" type="number" class="form-control form-control-lg" placeholder="Capacidade de Passageiros">
                                    <div class="text-danger">@error('passenger_capacity') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Kilometragem Inicial</label>
                                    <input wire:model="initial_mileage" type="number" class="form-control form-control-lg" placeholder="Kilometragem Inicial">
                                    <div class="text-danger">@error('initial_mileage') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Tipo de Combustível</label>
                                    <select wire:model="fuel_type" class="form-control form-control-lg">
                                        <option value="">Selecione...</option>
                                        <option value="Gasolina">Gasolina</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Híbrido">Híbrido</option>
                                        <option value="Elétrico">Elétrico</option>
                                        <option value="GLP">GLP</option>
                                    </select>
                                    <div class="text-danger">@error('fuel_type') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Status</label>
                                    <select wire:model="status" class="form-control form-control-lg">
                                        <option value="Ativo">Ativo</option>
                                        <option value="Manutenção">Manutenção</option>
                                        <option value="Inativo">Inativo</option>
                                    </select>
                                    <div class="text-danger">@error('status') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="driver_id" class="pb-0">Condutor</label>
                                    <select wire:model="driver_ids" class="form-control form-control-lg">
                                        <option value="">- Selecione o Condutor -</option>
                                        @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}">{{ $driver->first_name }} {{ $driver->last_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="text-danger">@error('driver_id') {{ $message }} @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Preço de Aquisição</label>
                                    <input wire:model="purchase_price" type="number" class="form-control form-control-lg" placeholder="Preço de Aquisição">
                                    <div class="text-danger">@error('purchase_price') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="pb-0">Notas</label>
                                    <textarea wire:model="notes" class="form-control form-control-lg" placeholder="Notas" rows="3"></textarea>
                                    <div class="text-danger">@error('notes') <small>{{ $message }}</small> @enderror</div>
                                </div>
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

        {{-- delete modal --}}
        <div wire:ignore.self class="modal fade delete-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Apagar dados</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Pretende apagar dados de: {{ $name ?? 'esta viatura' }}?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" wire:click="delete({{ $id ?? '' }})" class="btn btn-primary">Sim</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', function() {
            Livewire.on('closeModal', () => {
                $('.add-edit-modal').modal('hide');
                $('.delete-modal').modal('hide');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            $('.modal').on('hidden.bs.modal', function() {
                if ($(this).hasClass('add-edit-modal')) {
                    Livewire.dispatch('closeForm');
                }
            });
        });
    </script>
</div>