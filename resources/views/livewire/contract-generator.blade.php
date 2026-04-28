<div class="container mt-4">
    <div class="iq-card">
        <div class="iq-card-header d-flex justify-content-between">
            <h4 class="card-title">Gerador de Contratos Dinâmicos</h4>
        </div>
        <div class="iq-card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Selecione o Motorista:</label>
                    <select wire:model.live="driver_id" class="form-control">
                        <option value="">-- Escolha um Condutor --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->driver_id }}">{{ $driver->first_name }} {{ $driver->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8 text-right">
                    <button wire:click="generatePdf" class="btn btn-primary">
                        <i class="ri-file-pdf-line"></i> Gerar e Baixar PDF
                    </button>
                </div>
            </div>

            <hr>

            <div class="form-group" wire:ignore>
                <label>Corpo do Contrato (Use {nome}, {documento}, {data})</label>
                <textarea id="summernote_editor">{{ $contractText }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- Script para ativar o Summernote e conectar ao Livewire--}}
@script
<script>
    // No Livewire v3, usamos o evento 'livewire:initialized' para garantir que o $wire existe
    document.addEventListener('livewire:initialized', () => {
        $('#summernote_editor').summernote({
            height: 400,
            callbacks: {
                onChange: function(contents) {
                    // $wire.set comunica diretamente com o seu componente PHP
                    $wire.set('contractText', contents);
                }
            }
        });
    });
</script>
@endscript