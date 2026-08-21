function _pengesetan(data) {
    $(`#accountingModalLabel`).text(data?.title);
    let q_saldo_akhir = 0;
    let q_qty_akhir = 0;
    let params = (data?.report_type != null && data?.report_type == 'produk') ? [data.product?.i_product_wip,data.product?.e_product_wipname] : [data.product?.i_panel,data.product?.bagian];
    return $('#accountingModal .modal-body').html(`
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
                        <th rowspan="2" class="table-light text-center">Tanggal</th>
                        <th rowspan="2" class="table-light text-center">Nomor<br/>Dokumen</th>
                        <th rowspan="2" class="table-light text-center">Keterangan</th>
                        <th rowspan="2" class="table-success text-center">Harga</th>
                        <th rowspan="2" class="table-warning text-center" width="5%">Diskon (%)</th>
                        <th colspan="2" class="table-light text-center">Qty</th>
                        <th rowspan="2" class="table-success text-center">Saldo (Rp)</th>
                    </tr>
                    <tr>
                        <th class="table-success text-center">Masuk</th>
                        <th class="table-danger text-center">Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    ${ data.detail?.map((val, indx) => {

                        let n_qty_in = 0; let n_qty_out = 0; let n_discount = 0;
                        let bg_in = ''; let bg_out = '';
                        let v_saldo_in = 0; let v_saldo_out = 0;
                        let v_diskon = 0; let v_bruto = 0; let v_dpp = 0;
                        
                        if (val?.e_label?.trim()?.toLowerCase() == 'saldo masuk' || val?.e_transaksi_name?.trim().toLowerCase() == 'saldo awal') {                            
                            n_qty_in = parseFloat(val?.n_qty) || 0;
                            v_saldo_in = (parseFloat(val?.v_price) || 0) * (parseFloat(val?.n_qty) || 0);
                            bg_in = 'bg-grad-masuk-bagus';
                        }
                        if (val?.e_label?.trim()?.toLowerCase() == 'saldo keluar') {                            
                            n_qty_out = parseFloat(val?.n_qty) || 0;                            
                            v_saldo_out = (parseFloat(val?.v_price) || 0) * (parseFloat(val?.n_qty) || 0);
                            bg_out = 'bg-grad-keluar-bagus'
                        }
                        
                        v_bruto = parseFloat(v_saldo_in - v_saldo_out) || 0;
                        n_discount = parseFloat(val?.n_discount) || 0;
                        if (n_discount > 0) {
                            v_diskon = v_bruto * n_discount / 100;
                        }
                        v_dpp = v_bruto - v_diskon;
                        q_saldo_akhir += parseFloat(v_dpp);

                        q_qty_akhir += (n_qty_in - n_qty_out);

                        return(`<tr>
                            <td>${formatdmYHis(val?.d_entry) || ''}</td>
                            <td>${val?.i_document || ''}${(val?.i_document != '' && val?.i_document != null) 
                                ? `<a href="javascript:void(0)" class="p-1 no-underline" 
                                    onclick="show_detail_transaksi('${val?.e_folder}/cform/view/${val?.id_document}/', '${params}'); return false;" 
                                    title="Detail Transaksi"><i class="ti-search ms-1"></i></a>` 
                                : ''}</td>
                            <td>${val?.e_transaksi_name || ''}</td>
                            <td class="text-end"><span>${formatRoundOrInt(val?.v_price)}</span></td></td>
                            <td class="text-end"><span>${formatRoundOrInt(val?.n_discount)}</span></td></td>
                            <td class="text-end ${bg_in}"><span>${formatRoundOrInt(n_qty_in)}</span></td></td>
                            <td class="text-end ${bg_out}"><span>${formatRoundOrInt(n_qty_out)}</span></td></td>
                            <td class="text-end"><span>${Math.abs(v_dpp || 0).toLocaleString('en-US')}</span></td></td>
                        </tr>`);
                    }).join('')
                    }
                    <tr class="bt-3">                        
                        <td class="bt-3" colspan="5" style="text-align: right;"><b>Saldo Akhir</b></td>
                        <td class="text-end" colspan="2">${q_qty_akhir.toLocaleString('en-US')}</td>
                        <td class="text-end">${q_saldo_akhir.toLocaleString('en-US')} </td>
                    </tr>
                </tbody>
            </table>
        </div>
    `);
}

function formatRoundOrInt(number, digit = 4) {
    if (number === null || number === undefined || isNaN(number)) {
        return '';
    }

    number = Number(number);

    // integer
    if (Number.isInteger(number)) {
        return number.toLocaleString('en-US');
    }

    // decimal
    let fixed = roundSafe(number, digit).toFixed(digit);

    // remove trailing zero
    fixed = fixed.replace(/\.?0+$/, '');

    let parts = fixed.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

    return parts.join('.');
}

function roundSafe(num, digits = 2) {
  const f = 10 ** digits;
  return Math.round((num + Number.EPSILON) * f) / f;
}

function formatdmY(dateStr) {
    if (!dateStr) return '';

    // convert dd-mm-yyyy → yyyy-mm-dd if needed
    if (/^\d{2}-\d{2}-\d{4}$/.test(dateStr)) {
        const [d, m, y] = dateStr.split('-');
        dateStr = `${y}-${m}-${d}`;
    }

    const date = new Date(dateStr);
    if (isNaN(date)) return '';

    return date.toLocaleDateString('en-GB').split('/').join('-');
}

function formatdmYHis(dateString) {
    const date = new Date(dateString);

    if (isNaN(date.getTime())) return "Invalid Date";

    const d = String(date.getDate()).padStart(2, '0');
    const m = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
    const Y = date.getFullYear();
    const H = String(date.getHours()).padStart(2, '0');
    const i = String(date.getMinutes()).padStart(2, '0');
    const s = String(date.getSeconds()).padStart(2, '0');

    return `${d}-${m}-${Y} ${H}:${i}:${s}`;
}