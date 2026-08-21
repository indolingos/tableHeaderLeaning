let oavsobData = [
    { min1: 0, max1: 39, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: true },
    { min1: 40, max1: 60, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 61, max1: 0, min2: 0, max2: 0, insentif: 500000, pengurang: 0, insentifGugur: false },
];

let standarOavsobData = [
    { shcemeIncentive: 'Outlet Aktif Vs Outlet Binaan', standarPengukuran: 'P < 40%', nilaiInsentif: 'Seluruh Insentif Gugur' },
    { shcemeIncentive: 'Outlet Aktif Vs Outlet Binaan', standarPengukuran: '40% <= P <= 60%', nilaiInsentif: 0 },
    { shcemeIncentive: 'Outlet Aktif Vs Outlet Binaan', standarPengukuran: 'P > 60%', nilaiInsentif: 500000 },
];

function _oavsob() {
    oavsobExampleInput();
    oavsobStandar();
}

function oavsobExampleInput() {
    let tableBody = _exampleInput(oavsobData);
    $('#tableExampleInput tbody').html(tableBody);
}

function oavsobStandar() {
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
    standarOavsobData.forEach((item, i) => {
        tableBody += `
            <tr>
                ${ i == 0 && 
                    `<td rowspan="${standarOavsobData.length}" class="text-center"><spanx id="standar_snum${i}">${i+1}</spanx></td>
                    <td rowspan="${standarOavsobData.length}" colspan="2"><spanx id="standar_v_schemeincentive${i}">${item.shcemeIncentive}</spanx></td>`
                }
                <td class="example_n1_${i}" onmouseout="unhighlight('example_n1_${i}')" onmouseover="highlight('example_n1_${i}')"><spanx id="standar_v_pengukuran${i}">${item.standarPengukuran}</spanx></td>
                <td class="text-right ${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}" onmouseout="unhighlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')" onmouseover="highlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')"><spanx id="standar_v_insentif${i} example_v_incentive${i}">${typeof item.nilaiInsentif === 'number' ? formatcemua(item.nilaiInsentif) : item.nilaiInsentif}</spanx></td>
            </tr>
        `;
    });

    $('#tableStandarExampleInput tbody').html(tableBody);
}