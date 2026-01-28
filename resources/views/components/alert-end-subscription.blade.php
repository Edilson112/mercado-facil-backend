<div class="col-sm-12 col-lg-12">
    <div class="alert alert-primary" role="alert">
        <div class="iq-alert-text">
            <h5 class="alert-heading">A sua subcrição terninou no dia {{ date('d/m/Y', strtotime(\App\Models\Tenant::find(session('tenant_id'))->end_date)) }}!</h5>
            @if(Gate::allows('isOwner'))
                <p class="mb-1">
                    Pague a sua subscrição no <code style="font-size: 16px">valor de{{ number_format(\App\Models\Tenant::find(session('tenant_id'))->price, 2) }} MT</code> para continuar a utilizar
                    todos os recursos do sistema.
                </p>
            @endif
            <hr style="margin: 0;">
            <p class="mb-1">
                Contacte agora: 833098141 (Whatsapp, Call, SMS) | info@lofne.com
            </p>
            <hr style="margin: 0;">
            <span style="font-weight: bold; font-size: 12px">Dados bancários para pagamento:</span>
            <table id="user-list-table" class="table table-striped table-bordered" role="grid"
                   aria-describedby="user-list-page-info">
                <thead>
                <tr style="font-size: 12px">
                    <th class="p-1">MOZA BANCO</th>
                    <th class="p-1">BIM</th>
                    <th class="p-1">M-PESA</th>
                    <th class="p-1">E-MOLA</th>
                </tr>
                </thead>
                <tbody>
                <tr style="font-size: 12px">
                    <td class="p-1">
                        Titular: LOFNE, EI | Nr. Conta: 3456979210001 | NIB: 003400003456979210180
                    </td>
                    <td class="p-1">
                        Titular: Gildo Jalane | Nr. Conta: 313818766 | NIB: 00 0100000031381876657
                    </td>
                    <td class="p-1">
                        844018764 | Gildo Jalane
                    </td>

                    <td class="p-1">
                        879098141 | Gildo Jalane
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
