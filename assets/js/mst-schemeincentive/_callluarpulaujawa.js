let callluarpulaujawaData = [
    { min1: 4, max1: 99, min2: 8, max2: 99, insentif: 400000, pengurang: 0, insentifGugur: false },
    { min1: 4, max1: 99, min2: 6, max2: 7, insentif: 300000, pengurang: 0, insentifGugur: false },
    { min1: 4, max1: 99, min2: 5, max2: 5, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 4, max1: 99, min2: 1, max2: 4, insentif: 0, pengurang: 0, insentifGugur: true },
    { min1: 2, max1: 3, min2: 8, max2: 99, insentif: 250000, pengurang: 0, insentifGugur: false },
    { min1: 2, max1: 3, min2: 6, max2: 7, insentif: 200000, pengurang: 0, insentifGugur: false },
    { min1: 2, max1: 3, min2: 5, max2: 5, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 2, max1: 3, min2: 1, max2: 4, insentif: 0, pengurang: 0, insentifGugur: true },
    { min1: 1, max1: 1, min2: 8, max2: 99, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 1, max1: 1, min2: 6, max2: 7, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 1, max1: 1, min2: 5, max2: 5, insentif: 0, pengurang: 0, insentifGugur: false },
    { min1: 1, max1: 1, min2: 1, max2: 4, insentif: 0, pengurang: 0, insentifGugur: true },
];

let standarCallluarpulaujawaDataHeader = [
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: 400000, nilaiInsentif1: '', nilaiInsentif2: '', nilaiInsentif3: '', nilaiInsentif4: '' },
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: 'Effective Call', nilaiInsentif1: 'Rata-rata Call Per Hari', nilaiInsentif2: '', nilaiInsentif3: '', nilaiInsentif4: '' },
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: '', nilaiInsentif1: '>= 8 Toko', nilaiInsentif2: '6-7 Toko', nilaiInsentif3: '5 Toko', nilaiInsentif4: '< 5 Toko' },
]

let standarCallluarpulaujawaData = [
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: '> 3 Toko', nilaiInsentif1: 400000, nilaiInsentif2: 300000, nilaiInsentif3: 0, nilaiInsentif4: 'Seluruh Insentif Gugur' },
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: '2 - 3 Toko', nilaiInsentif1: 250000, nilaiInsentif2: 200000, nilaiInsentif3: 0, nilaiInsentif4: 'Seluruh Insentif Gugur' },
    { shcemeIncentive: 'Effective Call Vs Call P. Jawa', standarPengukuran: '< 2 Toko', nilaiInsentif1: 0, nilaiInsentif2: 0, nilaiInsentif3: 0, nilaiInsentif4: 'Seluruh Insentif Gugur' },
];

function _callluarpulaujawa() {
    callluarpulaujawaExampleInput();
    callluarpulaujawaStandar();
}

function callluarpulaujawaExampleInput() {
    let tableBody = _exampleInput(callluarpulaujawaData);
    $('#tableExampleInput tbody').html(tableBody);
}

function callluarpulaujawaStandar() {
    let tableHeader = '';
    tableHeader += `
        <tr>
            <th class="text-center" style="width:5%;">No</th>
            <th class="text-center" colspan="2" style="width:25%;">Scheme Incentive/Monthly</th>
            <th class="text-center" colspan="2" style="width:20%;">Nilai Maksimum Insentif</th>
            <th class="text-center" style="width:20%;">Standar Pengukuran</th>
            <th class="text-center" style="width:25%;">Nilai Insentif</th>
        </tr>
    `;
    $('#tableStandarExampleInput thead').html(tableHeader);

    let tableBody = '';
    standarCallluarpulaujawaDataHeader.forEach((item, i) => {
        let classNameNilai1 = `example_n2_0 example_n2_4 example_n2_8`;
        let classNameNilai2 = `example_n2_1 example_n2_5 example_n2_9`;
        let classNameNilai3 = `example_n2_2 example_n2_6 example_n2_10`;
        let classNameNilai4 = `example_n2_3 example_n2_7 example_n2_11`;
        tableBody += `
            <tr>
                ${ i == 0 && 
                    `<td rowspan="${standarCallluarpulaujawaDataHeader.length + standarCallluarpulaujawaData.length}" class="text-center"><spanx id="standar_snum${i}">${i+1}</spanx></td>
                    <td rowspan="${standarCallluarpulaujawaDataHeader.length + standarCallluarpulaujawaData.length}">${item.shcemeIncentive}</td>
                    <td>${item.standarPengukuran}</td>
                    <td colspan="4">${item.nilaiInsentif1}</td>`
                }
                ${ (i == 1) && 
                    `<td rowspan="2">${item.standarPengukuran}</td>
                    <td colspan="4">${item.nilaiInsentif1}</td>`
                }
                ${ (i > 1) &&
                    `<td class="text-right ${classNameNilai1}" onmouseout="unhighlight('${classNameNilai1.split(' ').join(', .')}')" onmouseover="highlight('${classNameNilai1.split(' ').join(', .')}')">${item.nilaiInsentif1}</td>
                    <td class="text-right ${classNameNilai2}" onmouseout="unhighlight('${classNameNilai2.split(' ').join(', .')}')" onmouseover="highlight('${classNameNilai2.split(' ').join(', .')}')">${item.nilaiInsentif2}</td>
                    <td class="text-right ${classNameNilai3}" onmouseout="unhighlight('${classNameNilai3.split(' ').join(', .')}')" onmouseover="highlight('${classNameNilai3.split(' ').join(', .')}')">${item.nilaiInsentif3}</td>
                    <td class="text-right ${classNameNilai4}" onmouseout="unhighlight('${classNameNilai4.split(' ').join(', .')}')" onmouseover="highlight('${classNameNilai4.split(' ').join(', .')}')">${item.nilaiInsentif4}</td>`
                }
            </tr>
        `;
    });

    standarCallluarpulaujawaData.forEach((item, i) => {
        let classNameNilai = '';
        let classNameNominal1 = '';
        let classNameNominal2 = '';
        let classNameNominal3 = '';
        let classNameNominal4 = ''; 
        if(i==0){
            classNameNilai = `example_n1_0 example_n1_1 example_n1_2 example_n1_3`;
            classNameNominal1 = typeof item.nilaiInsentif1 === 'number' ? `example_v_incentive0` : `example_f_gugur0`;
            classNameNominal2 = typeof item.nilaiInsentif2 === 'number' ? `example_v_incentive1` : `example_f_gugur1`;
            classNameNominal3 = typeof item.nilaiInsentif3 === 'number' ? `example_v_incentive2` : `example_f_gugur2`;
            classNameNominal4 = typeof item.nilaiInsentif4 === 'number' ? `example_v_incentive3` : `example_f_gugur3`;
        } else if (i==1){
            classNameNilai = `example_n1_4 example_n1_5 example_n1_6 example_n1_7`;
            classNameNominal1 = typeof item.nilaiInsentif1 === 'number' ? `example_v_incentive4` : `example_f_gugur4`;
            classNameNominal2 = typeof item.nilaiInsentif2 === 'number' ? `example_v_incentive5` : `example_f_gugur5`;
            classNameNominal3 = typeof item.nilaiInsentif3 === 'number' ? `example_v_incentive6` : `example_f_gugur6`;
            classNameNominal4 = typeof item.nilaiInsentif4 === 'number' ? `example_v_incentive7` : `example_f_gugur7`;
        } else {
            classNameNilai = `example_n1_8 example_n1_9 example_n1_10 example_n1_11`;
            classNameNominal1 = typeof item.nilaiInsentif1 === 'number' ? `example_v_incentive8` : `example_f_gugur8`;
            classNameNominal2 = typeof item.nilaiInsentif2 === 'number' ? `example_v_incentive9` : `example_f_gugur9`;
            classNameNominal3 = typeof item.nilaiInsentif3 === 'number' ? `example_v_incentive10` : `example_f_gugur10`;
            classNameNominal4 = typeof item.nilaiInsentif4 === 'number' ? `example_v_incentive11` : `example_f_gugur11`;
        }
        tableBody += `
            <tr>
                <td class="${classNameNilai}" onmouseout="unhighlight('${classNameNilai.split(' ').join(', .')}')" onmouseover="highlight('${classNameNilai.split(' ').join(', .')}')">${item.standarPengukuran}</td>
                <td class="text-right ${classNameNominal1}" onmouseout="unhighlight('${classNameNominal1}')" onmouseover="highlight('${classNameNominal1}')">${item.nilaiInsentif1}</td>
                <td class="text-right ${classNameNominal2}" onmouseout="unhighlight('${classNameNominal2}')" onmouseover="highlight('${classNameNominal2}')">${item.nilaiInsentif2}</td>
                <td class="text-right ${classNameNominal3}" onmouseout="unhighlight('${classNameNominal3}')" onmouseover="highlight('${classNameNominal3}')">${item.nilaiInsentif3}</td>
                <td class="text-right ${classNameNominal4}" onmouseout="unhighlight('${classNameNominal4}')" onmouseover="highlight('${classNameNominal4}')">${item.nilaiInsentif4}</td>
            </tr>
        `;
    });

    $('#tableStandarExampleInput tbody').html(tableBody);
}