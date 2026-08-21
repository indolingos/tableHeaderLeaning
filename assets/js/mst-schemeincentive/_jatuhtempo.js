let jatuhtempoData = [
    { min1: 2, max1: 0, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: true },
];

let standarJatuhtempoData = [
    { shcemeIncentive: 'Umur Jatuh Tempo Piutang Lebih Dari 90 Hari > 2% : Incentive All Gugur (dihitung dari tanggal jatuh tempo)' },
];

function _jatuhtempo() {
    jatuhtempoExampleInput();
    jatuhtempoStandar();
}

function jatuhtempoExampleInput() {
    let tableBody = _exampleInput(jatuhtempoData);
    $('#tableExampleInput tbody').html(tableBody);
}

function jatuhtempoStandar() {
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
    standarJatuhtempoData.forEach((item, i) => {
        tableBody += `
            <tr>
                <td class="text-center"><spanx id="standar_snum${i}">${i+1}</spanx></td>
                <td colspan="4" class="example_n1_${i} example_f_gugur${i}" onmouseout="unhighlight('example_n1_${i}, .example_f_gugur${i}')" onmouseover="highlight('example_n1_${i}, .example_f_gugur${i}')"><spanx id="standar_v_pengukuran${i}">${item.shcemeIncentive}</spanx></td>
            </tr>
        `;
    });

    $('#tableStandarExampleInput tbody').html(tableBody);
}