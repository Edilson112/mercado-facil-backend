    <div class="row">
        <div class="col-sm-12">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Gestão de Condutores</h4>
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
                                                placeholder="Procurar por nome, email ou carta..."
                                                aria-controls="user-list-table">
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <div class="form-group mb-0">
                                    <select wire:model.live="filterStatus" class="form-control">
                                        <option value="">Todos Status</option>
                                        <option value="Ativo">Ativo</option>
                                        <option value="Inativo">Inativo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-between mt-2">
                            <div class="col-sm-12 col-md-12">
                                <div class="user-list-files d-flex justify-content-end">
                                    <button wire:click="create()" data-toggle="modal" data-target=".add-edit-modal"
                                        type="button" class="btn mb-3 btn-primary"><i class="ri-add-fill"></i>Adicionar
                                        Condutor
                                    </button>
                                </div>
                            </div>
                        </div>
                        <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
                            aria-describedby="user-list-page-info">
                            <thead>
                                <tr>
                                    <th>Primeiro Nome</th>
                                    <th>Último Nome</th>
                                    <th>Email</th>
                                    <th>Carta de Condução</th>
                                    <th>ID_Documento</th>
                                    <th>Data_Nascimento</th>
                                    <th>Validade_Carta</th>
                                    <th>Cidade</th>
                                    <th>Bairro</th>
                                    <th>N Casa</th>
                                    <th>Quarteirao</th>
                                    <th>Data_Contratacao</th>
                                    <th>Contacto</th>
                                    <th>Status</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!$items->isEmpty())
                                @foreach($items as $driver)
                                <tr>
                                    <td>{{ $driver->first_name }}</td>
                                    <td>{{ $driver->last_name }}</td>
                                    <td>{{ $driver->email }}</td>
                                    <td>{{ $driver->license_number }}</td>
                                    <td>{{ $driver->id_number }}</td>
                                    <td>{{ $driver->birth_date ? $driver->birth_date->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $driver->license_expiry_date ? $driver->license_expiry_date->format('d/m/Y') :
                                        '-' }}</td>
                                    <td>{{ $driver->city }}</td>
                                    <td>{{ $driver->neighborhood }}</td>
                                    <td>{{ $driver->house_number }}</td>
                                    <td>{{ $driver->block_number }}</td>
                                    <td>{{ $driver->hire_date }}</td>
                                    <td>{{ $driver->contacts->first()?->phone_number ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $driver->status == 'Ativo' ? 'success' : 'danger' }}">
                                            {{ $driver->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center list-user-action">
                                            <a class="iq-bg-primary" data-placement="top" title="Editar" href="#"
                                                wire:click.prevent="edit({{ $driver->id }})" data-toggle="modal"
                                                data-target=".add-edit-modal">
                                                <i class="ri-pencil-line"></i>
                                            </a>
                                            <a class="iq-bg-danger" data-placement="top" title="Apagar" href="#"
                                                wire:click.prevent="find({{ $driver->id }})" data-toggle="modal"
                                                data-target=".delete-modal">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>
                                        </div>
                                        <a href="{{ route('drivers.pdf', $driver->id) }}" class="btn btn-primary">
                                            📥 Baixar PDF
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="10" class="text-center">Nenhum condutor registado</td>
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

        {{-- add e edit modal --}}
        <div wire:ignore.self class="modal fade add-edit-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $modal_mode }} Condutor</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form wire:submit.prevent="store" method="POST">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Primeiro Nome *</label>
                                    <input wire:model="first_name" type="text" class="form-control form-control-lg"
                                        placeholder="Primeiro Nome">
                                    <div class="text-danger">@error('first_name') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Último Nome</label>
                                    <input wire:model="last_name" type="text" class="form-control form-control-lg"
                                        placeholder="Último Nome">
                                    <div class="text-danger">@error('last_name') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Email</label>
                                    <input wire:model="email" type="email" class="form-control form-control-lg"
                                        placeholder="Email">
                                    <div class="text-danger">@error('email') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Nr documento de identificacao</label>
                                    <input wire:model="id_number" type="text" class="form-control form-control-lg"
                                        placeholder="Nº Documento">
                                    <div class="text-danger">@error('id_number') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Carta de Condução *</label>
                                    <input wire:model="license_number" type="text" class="form-control form-control-lg"
                                        placeholder="Nº Carta">
                                    <div class="text-danger">@error('license_number') <small>{{ $message }}</small>
                                        @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Data Nascimento</label>
                                    <input wire:model="birth_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('birth_date') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Data Emissão Carta</label>
                                    <input wire:model="issue_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('issue_date') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Data Validade Carta</label>
                                    <input wire:model="license_expiry_date" type="date"
                                        class="form-control form-control-lg">
                                    <div class="text-danger">@error('license_expiry_date') <small>{{ $message }}</small>
                                        @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Cidade</label>
                                    <input wire:model="city" type="text" class="form-control form-control-lg"
                                        placeholder="Cidade">
                                    <div class="text-danger">@error('city') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Bairro</label>
                                    <input wire:model="neighborhood" type="text" class="form-control form-control-lg"
                                        placeholder="Bairro">
                                    <div class="text-danger">@error('neighborhood') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Nº Casa</label>
                                    <input wire:model="house_number" type="text" class="form-control form-control-lg"
                                        placeholder="Nº Casa">
                                    <div class="text-danger">@error('house_number') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Quarteirao</label>
                                    <input wire:model="block_number" type="text" class="form-control form-control-lg"
                                        placeholder="Quarteirao">
                                    <div class="text-danger">@error('block_number') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Data Contratação</label>
                                    <input wire:model="hire_date" type="date" class="form-control form-control-lg">
                                    <div class="text-danger">@error('hire_date') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Status</label>
                                    <select wire:model="status" class="form-control form-control-lg">
                                        <option value="Ativo">Ativo</option>
                                        <option value="Inativo">Inativo</option>
                                    </select>
                                    <div class="text-danger">@error('status') <small>{{ $message }}</small> @enderror</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="pb-0">Contacto</label>
                                    <input wire:model="phone_number" type="number" class="form-control form-control-lg"
                                        placeholder="+2588...">
                                    <div class="text-danger">@error('hire_date') <small>{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="pb-0">Notas</label>
                                    <textarea wire:model="notes" class="form-control form-control-lg" placeholder="Notas"
                                        rows="3"></textarea>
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
                        <h5 class="modal-title">Apagar Condutor</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Pretende apagar o condutor: <strong>{{ $name }}</strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" wire:click="delete({{ $id }})" class="btn btn-primary">Sim</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', function() {
            // Fechar modal ao enviar formulário
            Livewire.on('closeModal', () => {
                $('.add-edit-modal').modal('hide');
                $('.delete-modal').modal('hide');
            });
        });

        // Fechar modais ao clicar em cancelar
    
    </script>