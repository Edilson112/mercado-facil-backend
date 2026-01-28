<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Contas bancárias</h4>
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
                                        type="button" class="btn mb-3 btn-primary"><i class="ri-add-fill"></i>Adicionar
                                </button>
                            </div>
                        </div>
                    </div>
                    <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
                           aria-describedby="user-list-page-info">
                        <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Titular</th>
                            <th>Número de conta</th>
                            <th>NIB</th>
                            <th>Saldo (MT)</th>
                            <th>Acções</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!$items->isEmpty())
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->holder }}</td>
                                    <td>{{ $item->account_number }}</td>
                                    <td>{{ $item->nib }}</td>
                                    <td>{{ money_format2(transaction_calculation($item->id)) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center list-user-action">

                                            <a class="iq-bg-primary"
                                               data-placement="top" title="Apagar"
                                               data-original-title="Apagar" href="#"
                                               wire:click="find({{ $item->id }})"
                                               data-toggle="modal" data-target=".delete-modal">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>

                                            <a class="iq-bg-primary"
                                               data-placement="top" title="Editar"
                                               data-original-title="Editar" href="#"
                                               wire:click="edit({{ $item->id }})"
                                               data-toggle="modal" data-target=".add-edit-modal">
                                                <i class="ri-pencil-line"></i>
                                            </a>

{{--                                            novas funcionalidades--}}

                                            <a class="iq-bg-primary"
                                               data-placement="top" title="Adicionar saldo"
                                               data-original-title="Adicionar saldo" href="#"
                                               wire:click="transaction({{ $item->id }})"
                                               data-toggle="modal" data-target=".add-balance-modal">
                                                <i class="ri-add-fill"></i>
                                            </a>

                                            <a class="iq-bg-primary"
                                               data-placement="top" title="Efectuar transferência"
                                               data-original-title="Efectuar transferência" href="#"
                                               wire:click="transaction({{ $item->id }})"
                                               data-toggle="modal" data-target=".make-transfer-modal">
                                                <i class="ri-money-dollar-circle-fill"></i>
                                            </a>

                                            <a class="iq-bg-primary"
                                               data-placement="top" title="Ver extracto"
                                               data-original-title="Ver extracto"
                                               href="{{ route('statement-pdf', ['account_id' => $item->id]) }}"
                                               target="_blank"
                                            >
                                                <i class="ri-file-3-fill"></i>
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6">Não tem registos</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
                <div class="row justify-content-between mt-3">
                    <div id="user-list-page-info" class="col-md-6">
                        <span>
                            Mostrando {{ $items->firstItem() }} a {{ $items->lastItem() }}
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

    {{--    add e edit--}}
    <div wire:ignore.self class="modal fade add-edit-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modal_mode }} conta bancária</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="store" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Nome (ex: M-pesa, ABSA) *</label>
                            <input wire:model="name" type="name" class="form-control form-control-lg"
                                   placeholder="Nome (ex: M-pesa, ABSA)">
                            <div class="text-danger">@error('name') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Titular *</label>
                            <input wire:model="holder" type="name" class="form-control form-control-lg"
                                   placeholder="Titular">
                            <div class="text-danger">@error('holder') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Nr. de conta *</label>
                            <input wire:model="account_number" type="number" class="form-control form-control-lg"
                                   placeholder="Nr. de conta">
                            <div class="text-danger">@error('account_number') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">NIB</label>
                            <input wire:model="nib" type="text" class="form-control form-control-lg"
                                   placeholder="NIB">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--    add balance--}}
    <div wire:ignore.self class="modal fade add-balance-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar saldo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="saveBalance" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Conta *</label>
                            <select wire:model="account_id" class="form-control form-control-lg"
                                    id="exampleFormControlSelect1" disabled>
                                <option value="0">Conta</option>
                                @foreach ($accounts as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger">@error('account_id') {{ $message }} @enderror</div>
                        </div>
                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Valor a adicionar</label>
                            <input wire:model="value_to_add" type="number" class="form-control form-control-lg"
                                   placeholder="Valor a adicionar">
                            <div class="text-danger">@error('value_to_add') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Descrição</label>
                            <textarea wire:model="description" class="form-control form-control-lg"
                                      placeholder="Descrição"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--    transferencia--}}
    <div wire:ignore.self class="modal fade make-transfer-modal close-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Efectuar transferência</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="saveTransfer" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Transferir de *</label>
                            <select wire:model="account_id" class="form-control form-control-lg"
                                    disabled>
                                <option value="0">Seleccione a conta</option>
                                @foreach ($accounts as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger">@error('account_id') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Para *</label>
                            <select wire:model="from_id" class="form-control form-control-lg"
                                    id="exampleFormControlSelect1">
                                <option value="0">Para</option>
                                @foreach ($accounts as $item)
                                    @if($item->id !== $account_id)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="text-danger">@error('from_id') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Valor a transferir</label>
                            <input wire:model="amount_to_transfer" type="number" class="form-control form-control-lg"
                                   placeholder="Valor a adicionar">
                            <div class="text-danger">@error('amount_to_transfer') {{ $message }} @enderror</div>
                        </div>

                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Descrição</label>
                            <textarea wire:model="description" class="form-control form-control-lg"
                                      placeholder="Descrição"></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{--    delete modal--}}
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
                    <p>Pretende apagar dados de: {{ $name }}?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" wire:click="delete({{ $id }})" class="btn btn-primary">Sim</button>
                </div>
            </div>
        </div>
    </div>
</div>
