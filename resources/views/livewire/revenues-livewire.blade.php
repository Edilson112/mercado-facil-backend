<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Gestão de Receitas</h4>
                </div>
            </div>

            <div class="iq-card-body">

                {{-- Alerts --}}
                @if(session()->has('success'))
                <x-alert-success />
                @endif

                @if(session()->has('delete'))
                <x-alert-delete />
                @endif

                <div class="table-responsive">

                    {{-- Search + Add --}}
                    <div class="row justify-content-between mb-3">
                        <div class="col-md-6">
                            <input wire:model.live="search"
                                type="search"
                                class="form-control"
                                placeholder="Procurar...">
                        </div>
                        <div class="col-md-6 text-right">
                            <button wire:click="create"
                                data-toggle="modal"
                                data-target=".add-edit-modal"
                                class="btn btn-primary">
                                <i class="ri-add-fill"></i> Adicionar
                            </button>
                        </div>
                    </div>

                    {{-- Filtro por viatura --}}
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select wire:model.live="vehicle_id" class="form-control">
                                <option value="">Todas as Viaturas</option>
                                @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->license_plate }}
                                    @isset($vehicle->model) — {{ $vehicle->model }} @endisset
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Totais rápidos --}}
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="iq-card iq-card-block iq-card-stretch text-center p-3">

                                <p class="mb-1 text-muted">Pago</p>
                                <h5 class="text-success">{{ number_format($total, 2) }} MZN</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="iq-card iq-card-block iq-card-stretch text-center p-3">
                                <p class="mb-1 text-muted">Pendente</p>
                                <h5 class="text-warning">{{ number_format($pending, 2) }} MZN</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="iq-card iq-card-block iq-card-stretch text-center p-3">
                                <p class="mb-1 text-muted">Total Lucro</p>
                                <h5 class="{{ $real_profit >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($real_profit, 2) }} MZN
                                </h5>
                                <small class="text-muted">{{ $financial_status }}</small>
                            </div>
                        </div>

                        {{-- TABLE --}}
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Viatura</th>
                                    <th>Tipo</th>
                                    <th>Rota</th>
                                    <th>Período</th>
                                    <th>Valor</th>
                                    <th>Pagamento</th>
                                    <th>Estado</th>
                                    <th>Recibo</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($revenues as $revenue)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($revenue->revenue_date)->format('d/m/Y') }}</td>
                                    <td>{{ $revenue->vehicle->license_plate ?? '-' }}</td>
                                    <td>{{ $revenue->revenueType->name ?? '-' }}</td>
                                    <td>{{ $revenue->allocation->name ?? '-' }}</td>
                                    <td>{{ $revenue->periodo_reference ?? '-' }}</td>
                                    <td>{{ number_format($revenue->amount, 2) }} MZN</td>
                                    <td>{{ ucfirst($revenue->payment_method) }}</td>
                                    <td>
                                        @php
                                        $statusClass = match($revenue->payment_status) {
                                        'paid' => 'badge-success',
                                        'pending' => 'badge-warning',
                                        'cancelled' => 'badge-danger',
                                        default => 'badge-secondary',
                                        };
                                        $statusLabel = match($revenue->payment_status) {
                                        'paid' => 'Pago',
                                        'pending' => 'Pendente',
                                        'cancelled' => 'Cancelado',
                                        default => $revenue->payment_status,
                                        };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td>{{ $revenue->receipt_number ?? '-' }}</td>
                                    <td>
                                        <a href="#"
                                            wire:click="edit({{ $revenue->id }})"
                                            data-toggle="modal"
                                            data-target=".add-edit-modal"
                                            title="Editar">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        <a href="#"
                                            wire:click="confirmDelete({{ $revenue->id }})"
                                            data-toggle="modal"
                                            data-target=".delete-modal"
                                            title="Apagar">
                                            <i class="ri-delete-bin-line text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">Não tem registos</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Mostrando {{ $revenues->firstItem() ?? 0 }}
                            a {{ $revenues->lastItem() ?? 0 }}
                            de {{ $revenues->total() }} resultados
                        </div>
                        <div>
                            {{ $revenues->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- MODAL ADD / EDIT --}}
        <div wire:ignore.self class="modal fade add-edit-modal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">{{ $modal_mode }} Receita</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <form wire:submit.prevent="store">
                        <div class="modal-body">

                            {{-- Linha 1: Veículo + Tipo de Receita --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Veículo <span class="text-danger">*</span></label>
                                    <select wire:model="vehicle_id" class="form-control">
                                        <option value="">— Selecione a viatura —</option>
                                        @forelse($vehicles as $vehicle)
                                        {{--
                                            Origem: tabela `vehicles`
                                            Exibe: matrícula + modelo (se disponível)
                                        --}}
                                        <option value="{{ $vehicle->id }}">
                                            {{ $vehicle->license_plate }}
                                            @isset($vehicle->model) — {{ $vehicle->model }} @endisset
                                        </option>
                                        @empty
                                        <option disabled>Nenhuma viatura cadastrada</option>
                                        @endforelse
                                    </select>
                                    @error('vehicle_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Tipo de Receita <span class="text-danger">*</span></label>
                                    <select wire:model="revenue_type_id" class="form-control">
                                        <option value="">— Selecione o tipo —</option>
                                        @forelse($revenueTypes as $revenueType)
                                        {{--
                                            Origem: tabela `revenue_types`
                                            Exemplos: Frete, Aluguer, Diária, Mensal, etc.
                                        --}}
                                        <option value="{{ $revenueType->id }}">{{ $revenueType->name }}</option>
                                        @empty
                                        <option disabled>Nenhum tipo cadastrado</option>
                                        @endforelse
                                    </select>
                                    @error('revenue_type_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Linha 2: Rota + Data --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Rota</label>
                                    <select wire:model="allocation_id" class="form-control">
                                        <option value="">— Selecione a rota —</option>
                                        @forelse($allocations as $rota)
                                        {{--
                                            Origem: tabela `allocations`
                                            Exibe: nome da rota/alocação
                                        --}}
                                        <option value="{{ $rota->id }}">{{ $rota->name }}</option>
                                        @empty
                                        <option disabled>Nenhuma rota cadastrada</option>
                                        @endforelse
                                    </select>
                                    @error('allocation_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Data <span class="text-danger">*</span></label>
                                    <input type="date"
                                        wire:model="revenue_date"
                                        class="form-control"
                                        max="{{ date('Y-m-d') }}">
                                    @error('revenue_date') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Linha 3: Valor + Método de Pagamento --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Valor Recebido (MZN) <span class="text-danger">*</span></label>
                                    <input type="number"
                                        step="0.01"
                                        min="0.01"
                                        wire:model="amount"
                                        class="form-control"
                                        placeholder="0.00">
                                    @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Método de Pagamento <span class="text-danger">*</span></label>
                                    <select wire:model="payment_method" class="form-control">
                                        <option value="">— Selecione —</option>
                                        <option value="dinheiro">Dinheiro</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="cartao">Cartão</option>
                                        <option value="transferencia">Transferência Bancária</option>
                                        <option value="pix"> M-Pesa</option>
                                    </select>
                                    @error('payment_method') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Linha 4: Estado + Nº Recibo --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Estado do Pagamento</label>
                                    <select wire:model="payment_status" class="form-control">
                                        <option value="pending">Pendente</option>
                                        <option value="paid">Pago</option>
                                        <option value="cancelled">Cancelado</option>
                                    </select>
                                    @error('payment_status') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Nº de Recibo <small class="text-muted">(opcional)</small></label>
                                    <input type="text"
                                        wire:model="receipt_number"
                                        class="form-control"
                                        placeholder="Ex: REC-2025-001">
                                    @error('receipt_number') <span class="text-danger small">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Linha 5: Descrição (full width) --}}
                            <div class="form-group">
                                <label>Descrição <span class="text-danger">*</span></label>
                                <textarea wire:model="description"
                                    class="form-control"
                                    rows="3"
                                    maxlength="500"
                                    placeholder="Descreva a receita..."></textarea>
                                @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            @if($revenues_id)
                            <div class="form-group">
                                <label>Nº de Voltas do Dia</label>
                                <input type="number"
                                    min="0"
                                    wire:model="trips_per_day"
                                    class="form-control"
                                    placeholder="Ex: 3">
                                <small class="text-muted">Registar no fim do dia</small>
                                @error('trips_per_day')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            @endif

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Salvar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>


        {{-- DELETE MODAL --}}
        <div wire:ignore.self class="modal fade delete-modal" tabindex="-1">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5>Apagar Receita</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        Pretende apagar esta receita?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Cancelar
                        </button>
                        <button wire:click="delete" class="btn btn-danger">
                            Sim, Apagar
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>