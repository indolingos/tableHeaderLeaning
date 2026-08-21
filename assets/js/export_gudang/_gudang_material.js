function _gudang_material(data) {
    $(`#exampleModalLabel`).text(`${data.title}`);

    let t_saldo_akhir = 0;
    let params = [data.product?.i_material,data.product?.e_satuan_name];

    return $('#exampleModal .modal-body').html(`
        <div class="row">
            <div class="col-2"><h6>Lokasi</h6></div>
            <div class="col"><h6>: ${data.lokasi?.e_lokasi_name || ''}</h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Kode Barang</h6></div>
            <div class="col"><h6>: ${data.product?.i_material || ''} ${data.product?.e_satuan_name || ''}</h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Nama Barang</h6></div>
            <div class="col"><h6>: ${data.product?.e_material_name || ''}</h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Tanggal</h6></div>
            <div class="col"><h6>: ${data?.d_from} s/d ${data?.d_to}</h6></div>
        </div>
        <div class="table-responsive">
            <table class="table color-table table-bordered" id="tabledatakartustock">
                <thead>
                    <tr>
                        <th class="table-light text-center">Tanggal</th>
                        <th class="table-light text-center">Nomor<br/>Dokumen</th>
                        <th class="table-light text-center">Nomor<br/>Referensi</th>
                        <th class="table-light text-center">Keterangan</th>
                        <th class="table-success text-center">Masuk</th>
                        <th class="table-danger text-center">Keluar</th>
                        <th class="table-info text-center">GIT<br>Penjualan</th>
                        <th class="table-info text-center">GIT<br>Internal</th>
                        <th class="table-primary text-center">Saldo</th>
                    </tr>
                </thead>   
                <tbody>
                    ${data.detail?.map((val, indx) => {
                        if((data.detail?.length - 1) == indx) {
                            t_saldo_akhir = parseFloat(val?.n_saldo_bagus);
                        }

                        return (`<tr>
                            <td><span>${val?.d_document || ''}</span></td>
                            <td><span>${val?.i_document || ''}${(val?.i_document != '') ? `<a href="javascript:void(0)" class="p-1 no-underline" onclick="_show_detail_transaksi('${val?.e_folder}/cform/view/${val?.id_transaksi}/', '${params}'); return false;" title="Detail Transaksi"><i class="ti-search ms-1"></i></a>` : ''}</span></td>
                            <td><span>${val?.i_document_referensi || ''}</span></td>
                            <td><span>${val?.e_remark || ''}</span></td>
                            <td class="text-end ${val?.n_masuk_bagus > 0 ? 'bg-grad-masuk-bagus' : ''}"><span>${formatRoundOrInt(val?.n_masuk_bagus)}</span></td></td>
                            <td class="text-end ${val?.n_keluar_bagus > 0 ? 'bg-grad-keluar-bagus' : ''}"><span>${formatRoundOrInt(val?.n_keluar_bagus)}</span></td></td>
                            <td class="text-end ${val?.n_git_penjualan > 0 ? 'table-info' : ''}"><span>${formatRoundOrInt(val?.n_git_penjualan)}</span></td></td>
                            <td class="text-end ${val?.n_git_internal > 0 ? 'table-info' : ''}"><span>${formatRoundOrInt(val?.n_git_internal)}</span></td></td>
                            <td class="text-end"><span>${formatRoundOrInt(val?.n_saldo_bagus)}</span></td></td>
                        </tr>`)                         
                    /* grand saldo akhir */              
                    }).join('')}
                    <tr class="bt-3">
                        <td class="bt-3" colspan="8" style="text-align: right;"><b>Saldo Akhir</b></td>
                        <td class="bt-3"><span>${formatRoundOrInt(t_saldo_akhir)}</span></td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    `);
}