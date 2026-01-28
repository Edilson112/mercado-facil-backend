<div class="row">
    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Informações pessoais</h4>
                </div>
            </div>
            <div class="iq-card-body">
                @if(session()->has('success'))
                    <x-alert-success></x-alert-success>
                @endif

                @if(session()->has('delete'))
                    <x-alert-delete></x-alert-delete>
                @endif
                <form>
                    <div class=" row align-items-center">
                        <div class="form-group col-sm-6">
                            <label for="fname">Nome:</label>
                            <input wire:model="name" type="text" class="form-control" placeholder="Nome">
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="lname">Email:</label>
                            <input wire:model="email" type="email" class="form-control" placeholder="Email">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Salvar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Alterar a senha de acesso</h4>
                </div>
            </div>
            <div class="iq-card-body">
                @if(session()->has('success'))
                    <x-alert-success></x-alert-success>
                @endif

                @if(session()->has('delete'))
                    <x-alert-delete></x-alert-delete>
                @endif
                <form>
                    <div class=" row align-items-center">
                        <div class="form-group col-sm-6">
                            <label for="fname">Senha:</label>
                            <input type="text" class="form-control" placeholder="Senha">
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="lname">Repetir senha:</label>
                            <input type="text" class="form-control" placeholder="Repetir senha">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Salvar</button>
                </form>
            </div>
        </div>
    </div>


    <div class="col-sm-12">
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Apagar conta</h4>
                </div>
            </div>
            <div class="iq-card-body">
                <p>
                    Pretende apagar os dados da conta?
                </p>
                <button type="submit" class="btn btn-danger mr-2">Delete</button>
            </div>
        </div>
    </div>

</div>
