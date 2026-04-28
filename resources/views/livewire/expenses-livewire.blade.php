<div>

    @if(session()->has('success'))
        <x-alert-success></x-alert-success>
    @endif
    @if(session()->has('delete'))
        <x-alert-delete></x-alert-delete>
    @endif


    {{-- ============================================================
         BLOCO 2 — CARDS DE RESUMO (KPIs)
         $total e $pending vêm de calcularTotais() no componente.
         Adicionámos um 3º card: total de registos pendentes (contagem).
         number_format(valor, 2, ',', '.') → ex: 1.500,00 MZN
         ============================================================ --}}
    <div class="row mb-3">

        {{-- Total Pago --}}
        <div class="col-md-4">
            <div class="iq-card iq-card-block iq-card-stretch">
                <div class="iq-card-body d-flex align-items-center p-3">
                    <div class="rounded-circle iq-card-icon bg-success mr-3">
                        <i class="ri-checkbox-circle-line"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">
                            Total Pago
                        </p>
                        <h5 class="mb-0 text-success font-weight-bold">
                            {{ number_format($total, 2, ',', '.') }} <small class="text-muted font-weight-normal">MZN</small>
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Pendente --}}
        <div class="col-md-4">
            <div class="iq-card iq-card-block iq-card-stretch">
                <div class="iq-card-body d-flex align-items-center p-3">
                    <div class="rounded-circle iq-card-icon bg-warning mr-3">
                        <i class="ri-time-line"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">
                            Pendente
                        </p>
                        <h5 class="mb-0 text-warning font-weight-bold">
                            {{ number_format($pending, 2, ',', '.') }} <small class="text-muted font-weight-normal">MZN</small>
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Nº Registos Pendentes --}}
        <div class="col-md-4">
            <div class="iq-card iq-card-block iq-card-stretch">
                <div class="iq-card-body d-flex align-items-center p-3">
                    <div class="rounded-circle iq-card-icon bg-danger mr-3">
                        <i class="ri-error-warning-line"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">
                            Registos Pendentes
                        </p>
                        <h5 class="mb-0 text-danger font-weight-bold">
                            {{-- Conta apenas os visíveis na página actual --}}
                            {{ $expenses->where('payment_status', 'Pending')->count() }}
                            <small class="text-muted font-weight-normal">despesas</small>
                        </h5>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="iq-card">

                <div class="iq-card-header d-flex justify-content-between align-items-center">
                    <div class="iq-header-title">
                        <h4 class="card-title">Despesas</h4>
                    </div>
                </div>

                <div class="iq-card-body">
                    <div class="table-responsive">

                        {{-- ====================================================
                             BLOCO 3A — BARRA DE FILTROS
                             wire:model.live → reactivo sem submit
                             wire:model.live.debounce.300ms → aguarda 300ms antes
                             de disparar (evita um pedido por cada tecla no search)
                             ==================================================== --}}
                        <div class="row justify-content-between align-items-end mb-3">

                            {{-- Pesquisa por descrição --}}
                            <div class="col-sm-12 col-md-3">
                                <label class="small text-muted mb-1">Pesquisar</label>
                                <input
                                    wire:model.live.debounce.300ms="search"
                                    type="search"
                                    class="form-control form-control-sm"
                                    placeholder="Pesquisar descrição...">
                            </div>

                            {{-- Filtro Categoria --}}
                            <div class="col-sm-12 col-md-2">
                                <label class="small text-muted mb-1">Categoria</label>
                                <select wire:model.live="filter_category" class="form-control form-control-sm">
                                    <option value="">Todas Categorias</option>
                                    @foreach($categories as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro Método Pagamento --}}
                            <div class="col-sm-12 col-md-2">
                                <label class="small text-muted mb-1">Método</label>
                                <select wire:model.live="filter_method" class="form-control form-control-sm">
                                    <option value="">Todos Métodos</option>
                                    @foreach($payment_methods as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro Estado --}}
                            <div class="col-sm-12 col-md-2">
                                <label class="small text-muted mb-1">Estado</label>
                                <select wire:model.live="filter_status" class="form-control form-control-sm">
                                    <option value="">Todos Estados</option>
                                    @foreach($payment_statuses as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Botões: Limpar filtros + Adicionar --}}
                            <div class="col-sm-12 col-md-3 text-right d-flex align-items-end justify-content-end">

                                {{-- Limpar todos os filtros de uma vez --}}
                                <button
                                    wire:click="$set('search', ''), $set('filter_category', ''), $set('filter_method', ''), $set('filter_status', '')"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary mr-2"
                                    title="Limpar filtros">
                                    <i class="ri-close-circle-line"></i> Limpar
                                </button>

                                <button
                                    wire:click="openModal"
                                    data-toggle="modal"
                                    data-target=".add-edit-modal"
                                    type="button"
                                    class="btn btn-sm btn-primary">
                                    <i class="ri-add-fill"></i> Adicionar Despesa
                                </button>
                            </div>

                        </div>{{-- fim row filtros --}}


                        {{-- ====================================================
                             BLOCO 3B — TABELA PRINCIPAL
                             ==================================================== --}}

                        <table class="table table-striped table-bordered table-hover table-sm mt-2" role="grid">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-nowrap">
                                        <i class="ri-calendar-line mr-1"></i>Data
                                    </th>
                                    <th class="text-nowrap">
                                        <i class="ri-car-line mr-1"></i>Viatura
                                    </th>
                                    <th class="text-nowrap">
                                        <i class="ri-price-tag-3-line mr-1"></i>Tipo
                                    </th>
                                    <th class="text-nowrap">
                                        <i class="ri-stack-line mr-1"></i>Categoria
                                    </th>
                                    <th>Descrição</th>
                                    <th class="text-right text-nowrap">
                                        <i class="ri-money-dollar-circle-line mr-1"></i>Valor
                                    </th>
                                    <th class="text-nowrap">Método</th>
                                    <th class="text-nowrap">Referência</th>
                                    <th class="text-center text-nowrap">Estado</th>
                                    <th class="text-center text-nowrap">Acções</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($expenses as $expense)
                                <tr>

                                    {{-- Data --}}
                                    <td class="text-nowrap text-muted">
                                        {{ $expense->date->format('d/m/Y') }}
                                    </td>

                                    {{-- Viatura --}}
                                    <td class="text-nowrap">
                                        @if($expense->vehicle)
                                            <span class="badge badge-secondary">
                                                {{ $expense->vehicle->license_plate ?? '—' }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Tipo — badge com cor por tipo --}}
                                    <td class="text-nowrap">
                                        @php
                                            $typeColors = [
                                                'Fuel'        => 'primary',
                                                'Maintenance' => 'warning',
                                                'Salary'      => 'info',
                                                'Insurance'   => 'dark',
                                                'License'     => 'secondary',
                                                'Other'       => 'light',
                                            ];
                                            $typeColor = $typeColors[$expense->type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ $types[$expense->type] ?? $expense->type }}
                                        </span>
                                    </td>

                                    {{-- Categoria --}}
                                    <td class="text-muted small text-nowrap">
                                        {{ $categories[$expense->category] ?? $expense->category }}
                                    </td>

                                    {{-- Descrição — truncada a 35 chars, tooltip com o texto completo --}}
                                    <td>
                                        @if($expense->description)
                                            <span
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title="{{ $expense->description }}"
                                                style="cursor:default;">
                                                {{ Str::limit($expense->description, 35) }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Valor — alinhado à direita e formatado --}}
                                    <td class="text-right text-nowrap font-weight-bold">
                                        {{ number_format($expense->amount, 2, ',', '.') }}
                                        <small class="text-muted font-weight-normal">MZN</small>
                                    </td>

                                    {{-- Método de Pagamento com ícone --}}
                                    <td class="text-nowrap">
                                        @php
                                            $methodIcons = [
                                                'Cash'          => 'ri-money-dollar-box-line',
                                                'Bank Transfer' => 'ri-bank-line',
                                                'M-Pesa'        => 'ri-smartphone-line',
                                                'E-Mola'        => 'ri-smartphone-fill',
                                            ];
                                            $icon = $methodIcons[$expense->payment_method] ?? 'ri-bank-card-line';
                                        @endphp
                                        <i class="{{ $icon }} mr-1 text-muted"></i>
                                        {{ $payment_methods[$expense->payment_method] ?? $expense->payment_method }}
                                    </td>

                                    {{-- Referência — traço se vazia --}}
                                    <td class="text-muted small">
                                        {{ $expense->payment_reference ?: '—' }}
                                    </td>

                                    {{-- Estado --}}
                                    <td class="text-center">
                                        <span class="badge {{ $expense->status_color }}">
                                            {{ $payment_statuses[$expense->payment_status] ?? $expense->payment_status }}
                                        </span>
                                    </td>

                                    {{-- Acções --}}
                                    <td class="text-center text-nowrap">

                                        {{-- Editar: carrega dados no componente e abre modal --}}
                                        <a href="#"
                                            class="iq-bg-primary mr-1"
                                            title="Editar"
                                            wire:click="edit({{ $expense->id }})"
                                            data-toggle="modal"
                                            data-target=".add-edit-modal">
                                            <i class="ri-pencil-line"></i>
                                        </a>

                                        {{-- Apagar: guarda o id via find() e abre modal de confirmação --}}
                                        <a href="#"
                                            class="iq-bg-danger"
                                            title="Apagar"
                                            wire:click="find({{ $expense->id }})"
                                            data-toggle="modal"
                                            data-target=".delete-modal">
                                            <i class="ri-delete-bin-line"></i>
                                        </a>

                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">
                                        <i class="ri-inbox-line" style="font-size:2rem; display:block; margin-bottom:4px;"></i>
                                        Nenhuma despesa encontrada com os filtros seleccionados.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                            {{-- Rodapé da tabela: soma dos valores visíveis na página --}}
                            @if($expenses->count() > 0)
                            <tfoot class="thead-light">
                                <tr>
                                    <td colspan="5" class="text-muted small">
                                        A mostrar {{ $expenses->firstItem() }}–{{ $expenses->lastItem() }}
                                        de {{ $expenses->total() }} registos
                                    </td>
                                    <td class="text-right font-weight-bold text-nowrap">
                                        {{ number_format($expenses->sum('amount'), 2, ',', '.') }}
                                        <small class="text-muted font-weight-normal">MZN</small>
                                    </td>
                                    <td colspan="4"></td>
                                </tr>
                            </tfoot>
                            @endif

                        </table>

                    </div>{{-- fim table-responsive --}}

                    {{-- Paginação — usa o teu componente customizado --}}
                    <div class="row justify-content-between mt-3">
                        <div class="col-md-6 d-flex align-items-center">
                            @if($expenses->total() > 0)
                                <span class="text-muted small">
                                    A mostrar {{ $expenses->firstItem() }} a {{ $expenses->lastItem() }}
                                    de {{ $expenses->total() }} resultados
                                </span>
                            @endif
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $expenses->links('components.pagination') }}
                        </div>
                    </div>

                </div>{{-- fim iq-card-body --}}
            </div>{{-- fim iq-card --}}
        </div>
    </div>{{-- fim row principal --}}


    {{-- ============================================================
        MODAL: CRIAR / EDITAR DESPESA
         ============================================================ --}}

    <div wire:ignore.self
        class="modal fade add-edit-modal"
        tabindex="-1"
        role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-receipt-line mr-2"></i>{{ $modal_mode }} Despesa
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" wire:click="clearForm">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form wire:submit.prevent="store">
                    <div class="modal-body">

                        {{-- Linha 1: Data + Viatura --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Data <span class="text-danger">*</span></label>
                                <input
                                    wire:model="date"
                                    type="date"
                                    class="form-control @error('date') is-invalid @enderror">
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Viatura <span class="text-danger">*</span></label>
                                <select
                                    wire:model="vehicle_id"
                                    class="form-control @error('vehicle_id') is-invalid @enderror">
                                    <option value="">— Seleccionar viatura —</option>
                                    @foreach($vehicle as $v)
                                        <option value="{{ $v->id }}">{{ $v->license_plate }}</option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Linha 2: Tipo + Categoria--}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Tipo <span class="text-danger">*</span></label>
                                <select
                                    wire:model="type"
                                    class="form-control @error('type') is-invalid @enderror">
                                    <option value="">— Seleccionar tipo —</option>
                                    @foreach($types as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Categoria <span class="text-danger">*</span></label>
                                <select
                                    wire:model="category"
                                    class="form-control @error('category') is-invalid @enderror">
                                    <option value="">— Seleccionar categoria —</option>
                                    @foreach($categories as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Linha 3: Descrição + Valor --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Descrição <span class="text-danger">*</span></label>
                                <input
                                    wire:model="description"
                                    type="text"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Ex: Abastecimento 40L gasolina">
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Valor (MZN) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">MZN</span>
                                    </div>
                                    <input
                                        wire:model="amount"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control @error('amount') is-invalid @enderror"
                                        placeholder="0.00">
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Linha 4: Método + Estado --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Método de Pagamento <span class="text-danger">*</span></label>
                                <select
                                    wire:model.live="payment_method"
                                    class="form-control @error('payment_method') is-invalid @enderror">
                                    @foreach($payment_methods as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Estado do Pagamento <span class="text-danger">*</span></label>
                                <select
                                    wire:model="payment_status"
                                    class="form-control @error('payment_status') is-invalid @enderror">
                                    @foreach($payment_statuses as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('payment_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Referência da transacção — aparece reactivamente quando o método
                             não é Cash. O componente limpa este campo em updatedPaymentMethod()
                             quando se volta a seleccionar Cash. --}}
                        @if($payment_method !== 'Cash')
                        <div class="form-group">
                            <label class="font-weight-bold">
                                Referência da Transacção <span class="text-danger">*</span>
                                <small class="text-muted font-weight-normal">
                                    (nº de transacção {{ $payment_methods[$payment_method] ?? $payment_method }})
                                </small>
                            </label>
                            <input
                                wire:model="payment_reference"
                                type="text"
                                class="form-control @error('payment_reference') is-invalid @enderror"
                                placeholder="Ex: MP2508673"
                                maxlength="100">
                            @error('payment_reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        {{-- Observações --}}
                        <div class="form-group">
                            <label class="font-weight-bold">
                                Observações
                                <small class="text-muted font-weight-normal">(opcional)</small>
                            </label>
                            <textarea
                                wire:model="notes"
                                class="form-control"
                                rows="2"
                                placeholder="Informação adicional sobre esta despesa..."></textarea>
                        </div>

                    </div>{{-- fim modal-body --}}

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            wire:click="clearForm"
                            data-dismiss="modal">
                            <i class="ri-close-line mr-1"></i>Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary"
                            wire:loading.attr="disabled"
                            wire:target="store">
                            <span wire:loading.remove wire:target="store">
                                <i class="ri-save-line mr-1"></i>Guardar
                            </span>
                            <span wire:loading wire:target="store">
                                <span class="spinner-border spinner-border-sm mr-1"></span>A guardar...
                            </span>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>{{-- fim .add-edit-modal --}}


    {{-- ============================================================
         BLOCO 5 — MODAL: CONFIRMAR ELIMINAÇÃO
         find(id) no botão da tabela guarda o editing_id no componente.
         delete() usa esse editing_id para apagar o registo.
         ============================================================ --}}
    <div wire:ignore.self
        class="modal fade delete-modal"
        tabindex="-1"
        role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header border-0">
                    <h5 class="modal-title text-danger">
                        <i class="ri-error-warning-line mr-2"></i>Confirmar eliminação
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center">
                    <p class="text-muted mb-0">
                        Tem a certeza que pretende eliminar esta despesa?<br>
                        <strong>Esta acção não pode ser revertida.</strong>
                    </p>
                </div>

                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        Cancelar
                    </button>
                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        wire:click="delete"
                        data-dismiss="modal"
                        wire:loading.attr="disabled"
                        wire:target="delete">
                        <span wire:loading.remove wire:target="delete">
                            <i class="ri-delete-bin-line mr-1"></i>Eliminar
                        </span>
                        <span wire:loading wire:target="delete">
                            <span class="spinner-border spinner-border-sm"></span>
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>{{-- fim .delete-modal --}}


    {{-- ============================================================
         BLOCO 6 — SCRIPTS (@script é a forma correcta no Livewire 3)
         BUG CORRIGIDO: tinhas 2 blocos @script duplicados — removemos um.
         Um único bloco basta. O Livewire garante que corre após cada render.

         $wire.on() → ouve eventos despachados pelo componente PHP.
         'closeModal' é despachado em closeModal() via $this->dispatch('closeModal').

         Os tooltips Bootstrap 4 precisam de ser inicializados via JS.
         Reinicializamos após cada update do Livewire porque o DOM
         é re-renderizado e os tooltips anteriores são destruídos.
         ============================================================ --}}
    @script
    <script>
        // Fecha os modais quando o componente despacha 'closeModal'
        $wire.on('closeModal', () => {
            $('.add-edit-modal').modal('hide');
            $('.delete-modal').modal('hide');
        });

        // Remove alertas flash com fade após 4 segundos
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.transition = 'opacity .5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 4000);

        // Inicializa tooltips Bootstrap 4 nos elementos data-toggle="tooltip"
        // Necessário porque o Livewire re-renderiza o DOM após cada acção
        function initTooltips() {
            $('[data-toggle="tooltip"]').tooltip('dispose').tooltip();
        }
        initTooltips();

        // Re-inicializa após cada update do Livewire (ex: filtro, paginação)
        Livewire.hook('commit', ({ succeed }) => {
            succeed(() => { initTooltips(); });
        });
    </script>
    @endscript

</div>{{-- fim div raiz Livewire --}}