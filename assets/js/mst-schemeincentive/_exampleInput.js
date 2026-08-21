function _exampleInput(data) {
    let tableBody = '';
    data.forEach((item, i) => {
        tableBody += `
            <tr>
                <td class="text-center"><spanx id="example_snum${i}">${i+1}</spanx></td>
                <td><input type="text" class="form-control text-right input-sm example_n1_${i}" id="example_n_min1_${i}" value="${item.min1}" name="exampleitems[${i}][example_n_min1]" readonly onblur="unhighlight('example_n1_${i}')" onfocus="highlight('example_n1_${i}')" onmouseout="unhighlight('example_n1_${i}')" onmouseover="highlight('example_n1_${i}')"></td>
                <td><input type="text" class="form-control text-right input-sm example_n1_${i}" id="example_n_max1_${i}" value="${item.max1}" name="exampleitems[${i}][example_n_max1]" readonly onblur="unhighlight('example_n1_${i}')" onfocus="highlight('example_n1_${i}')" onmouseout="unhighlight('example_n1_${i}')" onmouseover="highlight('example_n1_${i}')"></td>
                <td><input type="text" class="form-control text-right input-sm example_n2_${i}" id="example_n_min2_${i}" value="${item.min2}" name="exampleitems[${i}][example_n_min2]" readonly onblur="unhighlight('example_n2_${i}')" onfocus="highlight('example_n2_${i}')" onmouseout="unhighlight('example_n2_${i}')" onmouseover="highlight('example_n2_${i}')"></td>
                <td><input type="text" class="form-control text-right input-sm example_n2_${i}" id="example_n_max2_${i}" value="${item.max2}" name="exampleitems[${i}][example_n_max2]" readonly onblur="unhighlight('example_n2_${i}')" onfocus="highlight('example_n2_${i}')" onmouseout="unhighlight('example_n2_${i}')" onmouseover="highlight('example_n2_${i}')"></td>
                <td><input type="text" class="form-control text-right input-sm example_v_incentive${i}" value="${formatcemua(item.insentif)}" id="example_v_incentive${i}" name="exampleitems[${i}][example_v_incentive]" readonly onblur="unhighlight('example_v_incentive${i}')" onfocus="highlight('example_v_incentive${i}')" onmouseout="unhighlight('example_v_incentive${i}')" onmouseover="highlight('example_v_incentive${i}')"></td>
                <td><input type="text" class="form-control text-right input-sm example_n_pengurang${i}" id="example_n_pengurang${i}" value="${item.pengurang}" name="exampleitems[${i}][example_n_pengurang]" readonly onblur="unhighlight('example_n_pengurang${i}')" onfocus="highlight('example_n_pengurang${i}')" onmouseout="unhighlight('example_n_pengurang${i}')" onmouseover="highlight('example_n_pengurang${i}')"></td>
                <td class="text-center">
                    <input type="checkbox" class="form-check-input form-control input-sm example_f_gugur${i}" disabled name="exampleitems[${i}][example_f_gugur]" id="example_f_gugur${i}" ${item.insentifGugur ? 'checked' : ''} onmouseout="unhighlight('example_f_gugur${i}')" onmouseover="highlight('example_f_gugur${i}')">
                </td>
            </tr>
        `;
    });
    return tableBody;
}