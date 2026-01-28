<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Categoria</h4>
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
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!$items->isEmpty())
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        <div class="d-flex align-items-center list-user-action">

                                            <a class="iq-bg-primary"
                                               data-placement="top" title=""
                                               data-original-title="Apagar" href="#"
                                               wire:click="find({{ $item->id }})"
                                               data-toggle="modal" data-target=".delete-modal">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>

                                            <a class="iq-bg-primary"
                                               data-placement="top" title=""
                                               data-original-title="Editar" href="#"
                                               wire:click="edit({{ $item->id }})"
                                               data-toggle="modal" data-target=".add-edit-modal">
                                                <i class="ri-pencil-line"></i>
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="1">Não tem registos</td>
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modal_mode }} tipo de conflito</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="store" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Nome</label>
                            <input wire:model="name" type="name" class="form-control form-control-lg"
                                   placeholder="Nome">
                            <div class="text-danger">@error('name') {{ $message }} @enderror</div>
                        </div>
                        <div class="form-group">
                            <label for="colFormLabelLg" class="pb-0">Descrição</label>
                            <input wire:model="descriptin" type="texr" class="form-control form-control-lg"
                                   placeholder="Descrição">
                            <div class="text-danger">@error('descriptin') {{ $message }} @enderror</div>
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
