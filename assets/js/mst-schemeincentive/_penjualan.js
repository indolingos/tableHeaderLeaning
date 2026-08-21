let penjualanData = [
    { min1: 0, max1: 89, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: true },
    { min1: 90, max1: 100, min2: 0, max2: 0, insentif: 1000000, pengurang: 0, insentifGugur: false },
    { min1: 101, max1: 110, min2: 0, max2: 0, insentif: 1400000, pengurang: 0, insentifGugur: false },
    { min1: 110, max1: 0, min2: 0, max2: 0, insentif: 1750000, pengurang: 0, insentifGugur: false },
];

let standarPenjualanData = [
    { shcemeIncentive: 'Sales Target Achievement', maxInsentif: 1750000, standarPengukuran: 'P < 90%', nilaiInsentif: 'Seluruh Insentif Gugur' },
    { shcemeIncentive: 'Sales Target Achievement', maxInsentif: 1750000, standarPengukuran: '90% <= P < 100%', nilaiInsentif: 1000000 },
    { shcemeIncentive: 'Sales Target Achievement', maxInsentif: 1750000, standarPengukuran: '100% < P <= 110%', nilaiInsentif: 1400000 },
    { shcemeIncentive: 'Sales Target Achievement', maxInsentif: 1750000, standarPengukuran: 'P > 110%', nilaiInsentif: 1750000 },
];

function _penjualan() {
    penjualanExampleInput();
    penjualanStandar();
}

function penjualanExampleInput() {
    let tableBody = _exampleInput(penjualanData);
    $('#tableExampleInput tbody').html(tableBody);
}

function penjualanStandar() {
    let tableHeader = '';
    tableHeader += `
        <tr>
            <th class="text-center" style="width:5%;">No</th>
            <th class="text-center" style="width:25%;">Scheme Incentive/Monthly</th>
            <th class="text-center" style="width:20%;">Nilai Maksimum Insentif</th>
            <th class="text-center" style="width:20%;">Standar Pengukuran</th>
            <th class="text-center" style="width:25%;">Nilai Insentif</th>
        </tr>
    `;
    $('#tableStandarExampleInput thead').html(tableHeader);

    let tableBody = '';
    standarPenjualanData.forEach((item, i) => {
        tableBody += `
            <tr>
                ${ i == 0 && 
                    `<td rowspan="${standarPenjualanData.length}" class="text-center"><spanx id="standar_snum${i}">${i+1}</spanx></td>
                    <td rowspan="${standarPenjualanData.length}"><spanx id="standar_v_schemeincentive${i}">${item.shcemeIncentive}</spanx></td>
                    <td rowspan="${standarPenjualanData.length}"><spanx id="standar_v_maxinsentif${i}">${formatcemua(item.maxInsentif)}</spanx></td>`
                }
                <td class="example_n1_${i}" onmouseout="unhighlight('example_n1_${i}')" onmouseover="highlight('example_n1_${i}')"><spanx id="standar_v_pengukuran${i}">${item.standarPengukuran}</spanx></td>
                <td class="text-right ${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}" onmouseout="unhighlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')" onmouseover="highlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')"><spanx id="standar_v_insentif${i} example_v_incentive${i}">${typeof item.nilaiInsentif === 'number' ? formatcemua(item.nilaiInsentif) : item.nilaiInsentif}</spanx></td>
            </tr>
        `;
    });

    $('#tableStandarExampleInput tbody').html(tableBody);
}