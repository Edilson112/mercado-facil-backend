<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Utilizadores</h4>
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
                            <th>Tipo de utilizador</th>
                            <th>Email / nome do utilizador</th>
                            <th>Contacto</th>
                            <th>Acções</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!$items->isEmpty())
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        @if($item->type === "owner")
                                            Administrador
                                        @elseif($item->type === "supermanager")
                                            Super Gestor
                                        @elseif($item->type === "manager" || $item->type === "managerwapp")
                                            Gestor
                                        @elseif($item->type === "controller")
                                            Auditor
                                        @elseif($item->type === "operator")
                                            Operador
                                        @endif
                                    </td>
                                    <td>{{ $item->email }} |
                                        {{ $item->username }}
                                    </td>

                                    <td>
                                        {{ $item->contact }}
                                    </td>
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
                    <h5 class="modal-title">{{ $modal_mode }} utilizador</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="store" method="POST">
                    <div class="modal-body">
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="colFormLabelLg" class="pb-0">Nome</label>
                                <input wire:model="name" type="name" class="form-control form-control-lg"
                                       placeholder="Nome">
                                <div class="text-danger">@error('name') {{ $message }} @enderror</div>
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label class="pb-0">Catacto *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">+258</span>
                                    </div>
                                    <input wire:model="contact" type="number" size="9" class="form-control form-control-lg"
                                           wire:keydown="limitCharacters">
                                </div>
                                <div class="text-danger">@error('contact') {{ $message }} @enderror</div>
                            </div>

                            <div class="col">
                                <label for="exampleFormControlSelect1">Tipo de utilizador *</label>
                                <select wire:model="type" class="form-control form-control-lg"
                                        id="exampleFormControlSelect1">
                                    <option value="0">Tipo de utilizador</option>
                                    <option value="owner">Administrador</option>
                                    <option value="manager">Gestor</option>
                                </select>
                                <div class="text-danger">@error('type') {{ $message }} @enderror</div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col">
                                <label for="colFormLabelLg" class="pb-0">E-mail</label>
                                <input wire:model="email" type="email" class="form-control form-control-lg"
                                       placeholder="Nome do utilizador" :disabled="{{$disabled_email}}">
                                <div class="text-danger">@error('email') {{ $message }} @enderror</div>
                            </div>

                            <div class="col">
                                <label for="colFormLabelLg" class="pb-0">Nome do utilizador</label>
                                <input wire:model="username" type="text" class="form-control form-control-lg"
                                       placeholder="Nome do utilizador" :disabled="{{$disabled}}">
                                <div class="text-danger">@error('username') {{ $message }} @enderror</div>
                            </div>

                            <div class="col">
                                <label class="pb-0">Senha *</label>
                                <div class="input-group">
                                    <input wire:model="password" type="text" placeholder="Senha" class="form-control form-control-lg">
                                    <div class="input-group-prepend">
                                        <button type="button" wire:click="generatePassword" class="btn btn-secondary"> <icon class="ion-ios-reload"></icon></button>
                                    </div>
                                </div>
                                <div class="text-danger">@error('password') {{ $message }} @enderror</div>
                            </div>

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
