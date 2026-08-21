let collectionData = [
    { min1: 0, max1: 79, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: true },
    { min1: 80, max1: 85, min2: 0, max2: 0, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 86, max1: 90, min2: 0, max2: 0, insentif: 600000, pengurang: 0, insentifGugur: false },
    { min1: 91, max1: 100, min2: 0, max2: 0, insentif: 1000000, pengurang: 0, insentifGugur: false },
    { min1: 101, max1: 0, min2: 0, max2: 0, insentif: 1250000, pengurang: 0, insentifGugur: false },
];

let standarCollectionData = [
    { shcemeIncentive: 'Collection', maxInsentif: 1250000, standarPengukuran: 'P < 80%', nilaiInsentif: 'Seluruh Insentif Gugur' },
    { shcemeIncentive: 'Collection', maxInsentif: 1250000, standarPengukuran: '80% <= P <= 85%', nilaiInsentif: 0 },
    { shcemeIncentive: 'Collection', maxInsentif: 1250000, standarPengukuran: '85% < P <= 90%', nilaiInsentif: 600000 },
    { shcemeIncentive: 'Collection', maxInsentif: 1250000, standarPengukuran: '90% < P <= 100%', nilaiInsentif: 1000000 },
    { shcemeIncentive: 'Collection', maxInsentif: 1250000, standarPengukuran: 'P > 100%', nilaiInsentif: 1250000 },
];

function _collection() {
    collectionExampleInput();
    collectionStandar();
}

function collectionExampleInput() {
    let tableBody = _exampleInput(collectionData);
    $('#tableExampleInput tbody').html(tableBody);
}

function collectionStandar() {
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
    standarCollectionData.forEach((item, i) => {
        tableBody += `
            <tr>
                ${ i == 0 && 
                    `<td rowspan="${standarCollectionData.length}" class="text-center"><spanx id="standar_snum${i}">${i+1}</spanx></td>
                    <td rowspan="${standarCollectionData.length}"><spanx id="standar_v_schemeincentive${i}">${item.shcemeIncentive}</spanx></td>
                    <td rowspan="${standarCollectionData.length}"><spanx id="standar_v_maxinsentif${i}">${formatcemua(item.maxInsentif)}</spanx></td>`
                }
                <td class="example_n1_${i}" onmouseout="unhighlight('example_n1_${i}')" onmouseover="highlight('example_n1_${i}')"><spanx id="standar_v_pengukuran${i}">${item.standarPengukuran}</spanx></td>
                <td class="text-right ${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}" onmouseout="unhighlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')" onmouseover="highlight('${typeof item.nilaiInsentif === 'number' ? 'example_v_incentive' + i : 'example_f_gugur' + i}')"><spanx id="standar_v_insentif${i} example_v_incentive${i}">${typeof item.nilaiInsentif === 'number' ? formatcemua(item.nilaiInsentif) : item.nilaiInsentif}</spanx></td>
            </tr>
        `;
    });

    $('#tableStandarExampleInput tbody').html(tableBody);
}