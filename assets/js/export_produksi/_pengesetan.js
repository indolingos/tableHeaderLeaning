function _pengesetan(data) {
    $(`#exampleModalLabel`).text(data?.title);
    let q_saldo_akhir = 0;
    let params = (data?.report_type != null && data?.report_type == 'produk') ? [data.product?.i_product_wip,data.product?.e_product_wipname] : [data.product?.i_panel,data.product?.bagian];
    return $('#exampleModal .modal-body').html(`
        ${(data?.report_type != null && data?.report_type == 'produk') ? 
            `<div class="row">
                <div class="col-2"><h6>Lokasi</h6></div>
                <div class="col"><h6>: ${data.lokasi?.e_lokasi_name || ''}</h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Kode Barang</h6></div>
                <div class="col"><h6>: ${data.product?.i_product_wip || ''}</h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Nama Barang</h6></div>
                <div class="col"><h6>: ${data.product?.e_product_wipname || ''}</h6></div>
            </div>`
            :       
            `<div class="row">
                <div class="col-2"><h6>Kode Panel</h6></div>
                <div class="col"><h6>: ${data.product?.i_panel || ''}</h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Bagian</h6></div>
                <div class="col"><h6>: ${data.product?.bagian || ''}</h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Jenis Kain</h6></div>
                <div class="col"><h6>: ${data.product?.e_material_name || ''} [${data.product?.i_material || ''}]</h6></div>
            </div>`
        }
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
                        <th class="table-info text-center">GIT</th>
                        <th class="table-success text-center">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    ${ data.detail?.map((val, indx) => {
                        if((data.detail?.length - 1) == indx) {
                            q_saldo_akhir = val?.n_saldo_bagus
                        }
                        return (`<tr>
                            <td>${val?.d_document || ''}</td>
                            <td>${val?.i_document || ''}${(val?.i_document != '') ? `<a href="javascript:void(0)" class="p-1 no-underline" onclick="show_detail_transaksi('${val?.e_folder}/cform/view/${val?.id_transaksi}/', '${params}'); return false;" title="Detail Transaksi"><i class="ti-search ms-1"></i></a>` : ''}</td>
                            <td>${val?.i_document_referensi || ''}</td>
                            <td>${val?.e_remark || ''}</td>
                            <td class="text-end ${val?.n_masuk_bagus > 0 ? 'bg-grad-masuk-bagus' : ''}"><span>${formatRoundOrInt(val?.n_masuk_bagus)}</span></td></td>
                            <td class="text-end ${val?.n_keluar_bagus > 0 ? 'bg-grad-keluar-bagus' : ''}"><span>${formatRoundOrInt(val?.n_keluar_bagus)}</span></td></td>
                            <td class="table-info text-end"><span>${formatRoundOrInt(val?.n_git)}</span></td></td>
                            <td class="text-end"><span>${formatRoundOrInt(val?.n_saldo_bagus)}</span></td></td>
                        </tr>`)
                    }).join('')
                    }
                    <tr class="bt-3">                        
                        <td class="bt-3" colspan="7" style="text-align: right;"><b>Saldo Akhir</b></td>
                        <td>${formatRoundOrInt(q_saldo_akhir)} </td>
                    </tr>
                </tbody>
            </table>
        </div>
    `);
}