$(document).ready(function () {
   
   

     var assortortment_type = window.assort_id;
     var backvalue = 0;
      var po_ref_no = window.po_ref_number;
       var styleNameRefNum = window.styleNameRefNumber;
       var request_id_no = window.req_id_no;
       //alert(request_id_no);
      //var assortortment_type = 7;
     var all_size = window.assort_allsize_datas;
     var sizeCount = all_size
    .split(',')
    .filter(s => s.trim() && s.toLowerCase() !== 'null')
    .length;
   
      if (typeof all_size === 'string') {
        all_size = all_size.split(','); 
    }
     


    
    

     
    var cadRequest_vm = '';
    var cadReference_vm = '';
    var selectCount = 0;
    //get_details_of_consignee_logistics();
    //get_attachment_document();
    if(assortortment_type == 1 || assortortment_type == 2) {
       get_details_of_assortment_type_1_2(); 
       get_details_of_assortment_type_1_2_particular();
    }else if(assortortment_type == 3 || assortortment_type == 4) {
       get_details_of_assortment_type_3_4(); 
        get_details_of_assortment_type_1_2_particular();
    }else if(assortortment_type == 5 || assortortment_type==6) {
       get_details_of_assortment_type_5_6(); 
    }else if(assortortment_type == 7 || assortortment_type == 8) {
        get_details_of_assortment_type_7_8();
         get_details_of_assortment_type_1_2_particular(); 
    }

    var swalWithBootstrapButtons = Swal.mixin({
        buttonsStyling: false
    });
 
    function alertMessageFunction(mode) {
        if(mode === 'confirmation_save') {
            return {
                title: 'Are you sure want to \n save the details ?',
                text: "If you save You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                scrollbarPadding: false,
                confirmButtonText: 'Yes, do it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true,
                customClass: {
                    'confirmButton': 'btn btn-green mx-2 px-3',
                    'cancelButton': 'btn btn-red mx-2 px-3'
                }
            }
        }

        if(mode == "saved") {
            return {
                title: 'Saved!',
                text: 'Operation completed successfully.',
                type: 'success',
                icon: 'success',
                customClass: {
                    'confirmButton': 'btn btn-info px-5'
                }
            }
        }
        
        if(mode == "cancelled") {
            return {
                title: 'Cancelled',
                text: 'Cancelled successfully.',
                type: 'error',
                icon: 'error',
                customClass: {
                    'confirmButton': 'btn btn-secondary px-5'
                }
            }
        }
        
        if(mode == "validation_error") {
            return {
                title: 'Warning',
                text: "Please fill all free text and select fields",
                icon: 'warning',
                confirmButtonText: 'OK',
                customClass: {
                    'confirmButton': 'btn btn-secondary px-5'
                }
            }
        }
        
        if(mode == "selecterror") {
            return {
                title: 'Warning',
                text: "Please select atleast one requirement",
                icon: 'warning',
                confirmButtonText: 'OK',
                customClass: {
                    'confirmButton': 'btn btn-secondary px-5'
                }
            }
        }
    }

    function validateForm(validateField, dataValue ) {
        let errorCount = 0;
        for (let i = 0; i < dataValue.length; i++) {
            for(let j = 0; j < validateField.length; j++) {
                let col = validateField[j]
                if(dataValue[i][col] == "") {
                    errorCount++;
                }
            }
        }
        return errorCount;
    }

    // *********************************************************************************************************************************** 
    // CAD REQUEST STARTS HERE 
    // ***********************************************************************************************************************************
    
    var requirementData = [];
    var requirementReferenceData = [];
    let table_data = [];
    let sourcing_result = [];
    let copy_sourcing_result = [];



    function get_details_of_assortment_type_1_2() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentType1_2',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_assortment_type_1_2(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
    function append_details_of_assortment_type_1_2(data) {

      
    let Style_No = styleNameRefNum
    .split('/')                 // split by /
    .filter(v => v.trim() !== '') // remove empty (last / creates empty)
    .map((v, i) => ({
        id: i + 1,
        name: v.trim()
    }));
       
       let comboColumnIndex = 5;

        $('#consignee_details').html('');

        let columns = [
            { title: 'mode', type: 'hidden' },
            { title:'mode', width:'0%', type:'hidden' },
            { title:'Carton No.', width:'8%' ,type:'text' },
            { title:'Style No.', width:'8%', type: 'dropdown', source:Style_No  },
            { title:'HS Code', width:'8%' ,type:'text' },
            { title:'Description of Goods', width:'8%',type:'text' },
            { title:'Combo / Colour', width:'8%', type: 'dropdown', source:data.combo_colour},
            { title:'Unit Packing Code (UPC)', width:'10%', type:'text' , readOnly: true},
          
          
        ];

        let sizeStartIndex = columns.length;

        // ✅ NOW THIS WILL WORK
        if (Array.isArray(all_size) && all_size.length > 0) {
            all_size.forEach(function (size) {
                columns.push({
                    title: size.trim(),
                    width: '4%',
                    type: 'text'
                });
            });
        }

        let sizeEndIndex = columns.length - 1;

        columns.push(
            { title:'Qty. Per Carton', width:'8%', readOnly:true },
            { title:'UOM', width:'4%', readOnly:true },
            { title:'No. of Cartons', width:'8%', type:'Number' },
            { title:'Total Qty', width:'8%', readOnly:true },
            { title:'UOM ', width:'4%', readOnly:true },
            { title:'Net Wt (Kgs)', width:'8%' , type:'Number' },
            { title:'Gross Wt (Kgs)', width:'8%', type:'Number' }
            
        );

        let list = {
            data: data.data,
            columns: columns,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
             //footers: footerscss('scss', data.column.length),
             footers: footerscss(
    'scss',
    columns.length,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data.data   // ✅ correct data
),
            onchange: function (instance, cell, col, row, value) {
                const totalColumns = columns.length;
                qty_uom_col=totalColumns - 3;
                qty_car_col_uom=totalColumns - 6;
                no_of_car_col=totalColumns - 5;
                totalqty=totalColumns - 4;
                qty_per_car_col=totalColumns - 8;
                sum_qty_per_car_col=totalColumns - 7;
              let  grss_wt=totalColumns - 1;
            


                console.log(totalColumns);
                   const  sheet = instance.jexcel;

                   sheet.setFooter(
        footerscss(
            'scss',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            sheet.getData()
        )
    );

    // Combo / Colour column index
    if (col == 6) {
       
        // find selected combo
        const selectedCombo = data.combo_colour.find(
            item => item.id == value   // use == (safe here)
        );

        if (selectedCombo) {
            console.log(selectedCombo.comp_wise_packing_code);
            console.log(selectedCombo.pcs_set)
              sheet.setValueFromCoords( 7,row,selectedCombo.comp_wise_packing_code,true);
             sheet.setValueFromCoords(qty_uom_col,row,selectedCombo.pcs_set,true);
             sheet.setValueFromCoords(qty_car_col_uom,row,selectedCombo.pcs_set,true);
              //instance.jexcel.options.data[row][col] = 'asdsad';
        } else {
            // clear UPC if nothing selected
              sheet.setValueFromCoords(6, row, '', true);
        }
    }
   
    if (col >= sizeStartIndex && col <= sizeEndIndex) {
        let sum = 0;

        // Loop through all size columns in this row
        for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
            let v = sheet.getValueFromCoords(c, row);
            let n = parseFloat(v);
            if (!isNaN(n)) sum += n; // only add valid numbers
        }

        // Set the total in the "Qty_Per_Car" column
        sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);

        if(no_of_car_col != null && no_of_car_col != undefined && no_of_car_col != ''){
            let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
    let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

    console.log('No. of Cartons:', noOfCartons);
    console.log('Qty. Per Carton:', qtyPerCarton);

    // multiply
    let totalQtyvalue = noOfCartons * qtyPerCarton;

    console.log('Total Qty:', totalQtyvalue);

    // set Total Qty
    sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);
        }
    }
    if (col == no_of_car_col) {
        console.log(value);
         sheet.setValueFromCoords(totalqty, row, '50', true);
         let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
    let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

    console.log('No. of Cartons:', noOfCartons);
    console.log('Qty. Per Carton:', qtyPerCarton);

    // multiply
    let totalQtyvalue = noOfCartons * qtyPerCarton;

    console.log('Total Qty:', totalQtyvalue);

    // set Total Qty
    sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);

    
       

        
        
    }

    

   

},

 updateTable: function(instance, cell, col, row, val, label, cellName) {
       const totalColumns = columns.length;
        let  grss_wt=totalColumns - 1;
          let  net_wt=totalColumns - 2;
    if(col == grss_wt) 
    {
        txtValue = numeral(val).format('0.000');
        $(cell).text(txtValue);
        instance.jexcel.options.data[row][col] = txtValue;
    }
     if(col == net_wt) 
    {
        txtValue = numeral(val).format('0.000');
        $(cell).text(txtValue);
        instance.jexcel.options.data[row][col] = txtValue;
    }
 },
    

        };

        cadRequest_vm = new Vue({
            el: '#consignee_details',
            mounted() {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    update_assortment_scss_details(data);
                },
            }
        });
    }
    function get_details_of_assortment_type_1_2_particular() {
       
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentparticulars',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                
                append_details_of_assortment_type_1_2_particular(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function footerparticular(grid_name, columnLength, data) {
    let footerRow = new Array(columnLength).fill('');

    if (grid_name === 'particular') {

        // ✅ Show TOTAL under "Carton Dimension (L*W*H) - Inches"
        footerRow[2] = 'TOTAL';

        // ✅ Columns that should be summed
        let sumColumns = [3, 4]; // No. of Cartons, CBM

        sumColumns.forEach(col => {
            let sum = 0;
            for (let row = 0; row < data.length; row++) {
                sum += Number(data[row][col]) || 0;
            }
            //footerRow[col] = sum;
             if (col === 4) {
        footerRow[col] = sum.toFixed(3);
    } else {
        footerRow[col] = sum;
    }

        });
    }

    return [footerRow];
}
    

    function append_details_of_assortment_type_1_2_particular(data) {

      
    
       
       let comboColumnIndex = 2;

        $('#particulars').html('');

        let columns = [
            { title: 'mode',width:'1%', type: 'hidden' },  
            { title:'mode',width:'0%', width:'0%', type:'hidden' },
            { title:'Carton Dimension (L*W*H) - Inches', width:'5%' ,type:'text',},
            { title:'No. of Cartons.', width:'3%', type:'text',align:'right'  },
            { title:'CBM', width:'2%' ,type:'text',align:'right' },
            
          ];

       

        let list = {
            data: data.data,
            columns: columns,
            rowHeaderWidth: 30,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
             //footers: footerscss('scss', data.column.length),
            footers: footerparticular(
    'particular',
    columns.length,
    data.data
),
//             onchange: function (instance, cell, col, row, value) {
//                 const totalColumns = columns.length;
//                 qty_uom_col=totalColumns - 3;
//                 qty_car_col_uom=totalColumns - 6;
//                 no_of_car_col=totalColumns - 5;
//                 totalqty=totalColumns - 4;
//                 qty_per_car_col=totalColumns - 8;
//                 sum_qty_per_car_col=totalColumns - 7;
//                 console.log(totalColumns);
//                    const  sheet = instance.jexcel;

//                    sheet.setFooter(
//     footerparticular(
//         'particular',
//         columns.length,
//         sheet.getData()
//     )
// );



// },

onchange: function (instance, cell, col, row, value) {

    const sheet = instance.jexcel;

    const DIM_COL = 2;      // 24*18*12
    const CARTON_COL = 3;   // 80
    const CBM_COL = 4;      // 6.80

    // Run only when dimension or cartons change
    if (col == 3) {

        let dimension = sheet.getValueFromCoords(DIM_COL, row);
        let cartons = parseFloat(sheet.getValueFromCoords(CARTON_COL, row)) || 0;

        if (dimension && dimension.includes('*')) {

            let parts = dimension.split('*').map(Number);

            if (parts.length === 3 && parts.every(n => !isNaN(n))) {

                let [L, W, H] = parts;

                let cbm = L * W * H * cartons * 0.0000163871;

                sheet.setValueFromCoords(
                    CBM_COL,
                    row,
                    cbm.toFixed(2),
                    true // silent update (avoids infinite loop)
                );
            }
        }
    }

    // update footer
    sheet.setFooter(
        footerparticular(
            'particular',
               columns.length,
            sheet.getData()
        )
    );
}


        };

        particular_vm = new Vue({
            el: '#particulars',
            mounted() {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    particular_assortment_details(data);
                },
            }
        });
    }


      $('#Particulars_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', text: "If you save You won't be able to revert this!", type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    particular_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });

        function particular_assortment_details(data) {
         
        let dataform = new FormData();
        var packingType = document.getElementById('Packing-Type').value;
        var MarkingsonCarton = document.getElementById('Markings-on-Carton').value;
        var Declaration = document.getElementById('Declaration').value;
         var PackingListPageNo = document.getElementById('PackingListPageNo').value;

        
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('assortortment_type', assortortment_type);
        dataform.append('po_ref_no', po_ref_no);
        dataform.append('all_size', all_size);
        dataform.append('packingType', packingType);
        dataform.append('MarkingsonCarton', MarkingsonCarton);
        dataform.append('Declaration', Declaration);
        dataform.append('request_id', request_id_no);
        dataform.append('PackingListPageNo', PackingListPageNo);
        
       

        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateparticularAssortmentDetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_lab();
            },
            error: function () {
                console.log("Error");
            }
        });
    }



function footerscss(grid_name, columnLength, comboColumnIndex, sizeStartIndex, sizeEndIndex, data) {
    let footerRow = new Array(columnLength).fill('');

    if (grid_name === 'scss') {
        // Label under Combo / Colour
        footerRow[comboColumnIndex] = 'Total Qty:';

      

        // Sum numeric columns after sizeEndIndex
        let extraColumns = [sizeEndIndex + 1, sizeEndIndex + 2, sizeEndIndex + 3, sizeEndIndex + 4, sizeEndIndex + 5,sizeEndIndex + 6, sizeEndIndex + 7]; 
        // This corresponds to: Qty. Per Carton, UOM, No. of Cartons, Total Qty, Net Wt, Gross Wt
        extraColumns.forEach(col => {
            if (col < columnLength) { // safety check
                let sum = 0;
                for (let row = 0; row < data.length; row++) {
                    sum += Number(data[row][col]) || 0;
                }
                //footerRow[col] = sum.toFixed(3);
                if (col == columnLength - 2 || col == columnLength - 1) {
          footerRow[col] = sum.toFixed(3);
        } else {
            footerRow[col] = sum;              // normal number
        }
                
            }
        });
    }

    return [footerRow]; // jspreadsheet expects 2D array
}
    


     $('#assortment_scss_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', text: "If you save You won't be able to revert this!", type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    cadRequest_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });

        function update_assortment_scss_details(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('assortortment_type', assortortment_type);
        dataform.append('po_ref_no', po_ref_no);
        dataform.append('all_size', all_size);
        
        

        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateAssortmentSCSSDetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_lab();
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function get_details_of_assortment_type_3_4() {
        var data = new FormData();
         var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentType3_4',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_assortment_type_3_4(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function append_details_of_assortment_type_3_4(data) {
       
        let Style_No = styleNameRefNum
    .split('/')                 // split by /
    .filter(v => v.trim() !== '') // remove empty (last / creates empty)
    .map((v, i) => ({
        id: i + 1,
        name: v.trim()
    }));
       
       let comboColumnIndex = 5;

        $('#consignee_details').html('');

        let columns = [
            { title: 'mode', type: 'hidden' },
            { title:'mode', width:'0%', type:'hidden' },
            { title:'Carton No.', width:'8%' ,type:'text' },
            { title:'Style No.', width:'8%', type: 'dropdown', source:Style_No  },
            { title:'HS Code', width:'8%' ,type:'text' },
            { title:'Description of Goods', width:'8%',type:'text' },
            { title:'Combo / Colour', width:'8%', type: 'dropdown', source:data.combo_colour},
            { title:'Unit Packing Code (UPC)', width:'10%', type:'text' , readOnly: true},
          
          
        ];

        let sizeStartIndex = columns.length;

        // ✅ NOW THIS WILL WORK
        if (Array.isArray(all_size) && all_size.length > 0) {
            all_size.forEach(function (size) {
                columns.push({
                    title: size.trim(),
                    width: '4%',
                    type: 'text'
                });
            });
        }

        let sizeEndIndex = columns.length - 1;

        columns.push(
            { title:'Qty. Per Carton', width:'8%', readOnly:true },
            { title:'UOM', width:'4%', readOnly:true },
            { title:'No. of Cartons', width:'8%', type:'Number' },
            { title:'Total Qty', width:'8%', readOnly:true },
            { title:'UOM ', width:'4%', readOnly:true },
            { title:'Net Wt (Kgs)', width:'8%' , type:'Number' },
            { title:'Gross Wt (Kgs)', width:'8%', type:'Number' }
        );

        let list = {
            data: data.data,
            columns: columns,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
             //footers: footerscss('scss', data.column.length),
             footers: footerscss(
    'scss',
    columns.length,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data.data   // ✅ correct data
),
            onchange: function (instance, cell, col, row, value) {
                const totalColumns = columns.length;
                qty_uom_col=totalColumns - 3;
                qty_car_col_uom=totalColumns - 6;
                no_of_car_col=totalColumns - 5;
                totalqty=totalColumns - 4;
                qty_per_car_col=totalColumns - 8;
                sum_qty_per_car_col=totalColumns - 7;
                console.log(totalColumns);
                   const  sheet = instance.jexcel;

                   sheet.setFooter(
        footerscss(
            'scss',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            sheet.getData()
        )
    );

    // Combo / Colour column index
    if (col == 6) {
       
        // find selected combo
        const selectedCombo = data.combo_colour.find(
            item => item.id == value   // use == (safe here)
        );

        if (selectedCombo) {
            console.log(selectedCombo.comp_wise_packing_code);
            console.log(selectedCombo.pcs_set)
              sheet.setValueFromCoords( 7,row,selectedCombo.comp_wise_packing_code,true);
             sheet.setValueFromCoords(qty_uom_col,row,selectedCombo.pcs_set,true);
             sheet.setValueFromCoords(qty_car_col_uom,row,selectedCombo.pcs_set,true);
              //instance.jexcel.options.data[row][col] = 'asdsad';
        } else {
            // clear UPC if nothing selected
              sheet.setValueFromCoords(6, row, '', true);
        }
    }
    //  if (col == 8) {
       
    //     let sum = 0;

    //     for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
    //         let v = sheet.getValueFromCoords(c, row);
    //         let n = parseFloat(v);
    //         if (!isNaN(n)) sum += n;
    //     }

    //     //console.log("ffffffffff"+sum);
    //     sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);
    // }
    //  if (col == qty_per_car_col) {
    //     //console.log(value);
    //     let sum = 0;

    //     for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
    //         let v = sheet.getValueFromCoords(c, row);
    //         let n = parseFloat(v);
    //         if (!isNaN(n)) sum += n;
    //     }

    //     //console.log("ffffffffff"+sum);
    //     sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);
    //     //sheet.setValueFromCoords(qty_uom_col, row, sum, true);
    //     //sheet.setValueFromCoords(qty_car_col_uom, row, sum, true);

      

        
        
    // }

     if (col >= sizeStartIndex && col <= sizeEndIndex) {
        let sum = 0;

        // Loop through all size columns in this row
        for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
            let v = sheet.getValueFromCoords(c, row);
            let n = parseFloat(v);
            if (!isNaN(n)) sum += n; // only add valid numbers
        }

        // Set the total in the "Qty_Per_Car" column
        sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);

        if(no_of_car_col != null && no_of_car_col != undefined && no_of_car_col != ''){
            let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
    let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

    console.log('No. of Cartons:', noOfCartons);
    console.log('Qty. Per Carton:', qtyPerCarton);

    // multiply
    let totalQtyvalue = noOfCartons * qtyPerCarton;

    console.log('Total Qty:', totalQtyvalue);

    // set Total Qty
    sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);
        }
    }
    if (col == no_of_car_col) {
        console.log(value);
         sheet.setValueFromCoords(totalqty, row, '50', true);
         let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
    let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

    console.log('No. of Cartons:', noOfCartons);
    console.log('Qty. Per Carton:', qtyPerCarton);

    // multiply
    let totalQtyvalue = noOfCartons * qtyPerCarton;

    console.log('Total Qty:', totalQtyvalue);

    // set Total Qty
    sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);

    
       

        
        
    }

   

},

        };

        cadRequest_vm = new Vue({
            el: '#consignee_details',
            mounted() {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    update_assortment_scss_details(data);
                },
            }
        });

        
    }



     function get_details_of_assortment_type_5_6() {
        var data = new FormData();
       
         data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentType5_6',
            data: data,
            processData: false,
            contentType: false, 
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_assortment_type_5_6(resData);
                //loadParticularsTable();
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    const STATIC_ROWS = [
    'Qty. Per Carton',
    'No. of Cartons',
    'Sub Total Qty',
    'UOM',
    'Net Wt (Kgs)',
    'Gross Wt (Kgs)',
    'Carton No'
];  

function buildGridData(apiData, columns, comboColumnIndex) {

    let rows = [...apiData];

    STATIC_ROWS.forEach(label => {
        let r = new Array(columns.length).fill('');
        r[comboColumnIndex] = label;
        r.__static = true; // 🔥 mark row
        rows.push(r);
    });

    return rows;
}
function getEditableStaticCols() {
    return [
        sizeStartIndex,
        sizeStartIndex + 1,
        sizeStartIndex + 2
    ];
}

let sizeStartIndex = -1;
let sizeEndIndex   = -1;


    function isStaticRow(sheet, row) {
        return sheet.getData()[row]?.__static === true;
    }

    function isQtyPerCartonRow(sheet, row, comboColumnIndex) {
        return sheet.getValueFromCoords(comboColumnIndex, row) === 'Qty. Per Carton';
    }

    function isSubTotalQtyRow(sheet, row, comboColumnIndex) {
        return sheet.getValueFromCoords(comboColumnIndex, row) === 'Sub Total Qty';
    }

    function isNoOfCartonsRow(sheet, row, comboColumnIndex) {
        return sheet.getValueFromCoords(comboColumnIndex, row) === 'No. of Cartons';
    }
    function getStaticRowIndex(sheet, label, comboColumnIndex) {
        const data = sheet.getData();
        for (let i = 0; i < data.length; i++) {
            if (data[i].__static === true &&
                sheet.getValueFromCoords(comboColumnIndex, i) === label) {
                return i;
            }
        }
        return -1;
    }


        function append_details_of_assortment_type_5_6(data) {

        
        let Style_No = styleNameRefNum
        .split('/')                 // split by /
        .filter(v => v.trim() !== '') // remove empty (last / creates empty)
        .map((v, i) => ({
            id: i + 1,
            name: v.trim()
        }));
        
        let comboColumnIndex = 7;

            $('#consignee_details').html('');

            let columns = [
                { title: 'mode', type: 'hidden' },
                { title:'mode', width:'0%', type:'hidden' },
                { title:'Carton No1111.', width:'8%' ,type:'text' },
                { title:'Style No.', width:'8%', type: 'dropdown', source:Style_No  },
                { title:'HS Code', width:'8%' ,type:'text' },
                { title:'Description of Goods', width:'8%',type:'text' },
                { title:'Combo / Colour', width:'8%', type: 'dropdown', source:data.combo_colour},
                            { title:'Unit Packing Code (UPC)', width:'10%', type:'text' , readOnly: true},
            
            
            ];

            //let sizeStartIndex = columns.length;
           sizeStartIndex = columns.length;



sizeEndIndex = columns.length - 1; 

            // ✅ NOW THIS WILL WORK
            if (Array.isArray(all_size) && all_size.length > 0) {
                all_size.forEach(function (size) {
                    columns.push({
                        title: size.trim(),
                        width: '4%',
                        type: 'text'
                    });
                });
            }

            //let sizeEndIndex = columns.length - 1;

            // columns.push(
            //     { title:'Qty. Per Carton', width:'8%', readOnly:true },
            //     { title:'UOM', width:'4%', readOnly:true },
            //     { title:'No. of Cartons', width:'8%', type:'Number' },
            //     { title:'Total Qty', width:'8%', readOnly:true },
            //     { title:'UOM ', width:'4%', readOnly:true },
            //     { title:'Net Wt (Kgs)', width:'8%' , type:'Number' },
            //     { title:'Gross Wt (Kgs)', width:'8%', type:'Number' }
            // );

        let list = {
                //data: data.data,
                data:data.data = buildGridData(
        data.data,
        columns,
        comboColumnIndex
    ),
                columns: columns,
                minDimensions: [4, 1],
                allowDeleteColumn: false,
                allowInsertRow: true,
                allowInsertColumn: false,
                //footers: footerscss('scss', data.column.length),
                footers: footerscss(
        'scss',
        columns.length,
        comboColumnIndex,
        sizeStartIndex,
        sizeEndIndex,
        data.data   // ✅ correct data
    ),
                updateTable: function (instance, cell, col, row) {

        // const sheet = instance.jexcel;
        // const data = sheet.getData();

        // if (!data[row]) return;

        // const isStaticRow = data[row].__static === true;
        // const editableCols = getEditableStaticCols(); // define once

        // if (isStaticRow) {

        //     // Default lock
        //     cell.style.pointerEvents = 'none';
        //     cell.style.backgroundColor = '#f2f2f2';

        //     // Allow ONLY specific columns
        //     if (editableCols.includes(col)) {
        //         cell.style.pointerEvents = '';
        //         cell.style.backgroundColor = '#e6fffa';
        //     }
        //     return;
        // }

        
        const sheet = instance.jexcel;
        const data = sheet.getData();

        if (!data[row]) return;

        if (data[row].__static === true) {
            cell.style.pointerEvents = 'none';
            cell.style.backgroundColor = '#f2f2f2';
        }


    },

                onchange: function (instance, cell, col, row, value) {
                    const totalColumns = columns.length;
                

                    qty_uom_col=totalColumns - 3;
                    qty_car_col_uom=totalColumns - 6;
                    no_of_car_col=totalColumns - 5;
                    totalqty=totalColumns - 4;
                    //qty_per_car_col=totalColumns - 8;
                    //sum_qty_per_car_col=totalColumns - 7;
                    console.log(totalColumns);
                    const  sheet = instance.jexcel;
                    

        // Combo / Colour column index
        // if (col == 6) {
        
        //     // find selected combo
        //     const selectedCombo = data.combo_colour.find(
        //         item => item.id == value   // use == (safe here)
        //     );

        //     if (selectedCombo) {
        //         console.log(selectedCombo.comp_wise_packing_code);
        //         console.log(selectedCombo.pcs_set)
        //           sheet.setValueFromCoords( 7,row,selectedCombo.comp_wise_packing_code,true);
        //          //sheet.setValueFromCoords(qty_uom_col,row,selectedCombo.pcs_set,true);
        //          //sheet.setValueFromCoords(qty_car_col_uom,row,selectedCombo.pcs_set,true);
        //           //instance.jexcel.options.data[row][col] = 'asdsad';
        //     } else {
        //         // clear UPC if nothing selected
        //           sheet.setValueFromCoords(6, row, '', true);
        //     }
        // }
    
        // if (col >= sizeStartIndex && col <= sizeEndIndex) {
        //     let sum = 0;

        //     // Loop through all size columns in this row
        //     for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
        //         let v = sheet.getValueFromCoords(c, row);
        //         let n = parseFloat(v);
        //         if (!isNaN(n)) sum += n; // only add valid numbers
        //     }

        //     // Set the total in the "Qty_Per_Car" column
        //     sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);

        //     if(no_of_car_col != null && no_of_car_col != undefined && no_of_car_col != ''){
        //         let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
        // let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

        // console.log('No. of Cartons:', noOfCartons);
        // console.log('Qty. Per Carton:', qtyPerCarton);

        // // multiply
        // let totalQtyvalue = noOfCartons * qtyPerCarton;

        // console.log('Total Qty:', totalQtyvalue);

        // // set Total Qty
        // sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);
        //     }
        // }
        // if (col == no_of_car_col) {
        //     console.log(value);
        //      sheet.setValueFromCoords(totalqty, row, '50', true);
        //      let noOfCartons = parseFloat(sheet.getValueFromCoords(no_of_car_col, row)) || 0;
        // let qtyPerCarton = parseFloat(sheet.getValueFromCoords(sum_qty_per_car_col, row)) || 0;

        // console.log('No. of Cartons:', noOfCartons);
        // console.log('Qty. Per Carton:', qtyPerCarton);

        // // multiply
        // let totalQtyvalue = noOfCartons * qtyPerCarton;

        // console.log('Total Qty:', totalQtyvalue);

        // // set Total Qty
        // sheet.setValueFromCoords(totalqty, row, totalQtyvalue, true);

        
        

            
            
        // }

        if (isStaticRow(sheet, row)) return;

        

    // 🔍 Safety check
    if (sizeStartIndex === -1 || sizeEndIndex === -1) return;

    // Only react when SIZE columns change
    if (col < sizeStartIndex || col > sizeEndIndex) return;

    const qtyPerCartonRow = getStaticRowIndex(
        sheet,
        'Qty. Per Carton',
        comboColumnIndex
    );

    if (qtyPerCartonRow === -1) return;

    const tableData = sheet.getData();

    // 🔁 Sum per SIZE column across ALL NON-STATIC rows
    for (let sizeCol = sizeStartIndex; sizeCol <= sizeEndIndex; sizeCol++) {

        let sum = 0;

        for (let r = 0; r < tableData.length; r++) {
            if (tableData[r].__static === true) continue;

            sum += parseFloat(
                sheet.getValueFromCoords(sizeCol, r)
            ) || 0;
        }

        sheet.setValueFromCoords(
            sizeCol,
            qtyPerCartonRow,
            sum,
            true
        );
    }


    },

            };

            cadRequest_vm = new Vue({
                el: '#consignee_details',
                mounted() {
                    let spreadsheet = jexcel(this.$el, list);
                    Object.assign(this, spreadsheet);
                },
                methods: {
                    submitData: function () {
                        let data = this.getData();
                        update_assortment_scss_details(data);
                    },
                }
            });
        }

        



    


    function recalcPackingTable(instance) {

    let data = instance.getData();
    let totalRows = data.length;

    const STATIC_ROW_COUNT = 7;
    if (totalRows <= STATIC_ROW_COUNT) return;

    let dynamicRowCount = totalRows - STATIC_ROW_COUNT;

    // ✅ size columns start after Combo / Colour
    let startCol = 6;
    let endCol = data[0].length - 2;   // before Total column
    let totalCol = data[0].length - 1;

    let rowIndex = {
        qtyPerCarton: totalRows - 7,
        noOfCartons: totalRows - 6,
        subTotalQty: totalRows - 5,
        uom: totalRows - 4,
        netWt: totalRows - 3,
        grossWt: totalRows - 2,
        cartonNo: totalRows - 1
    };

    /* -------------------------------
       1️⃣ Dynamic rows → Total column
    -------------------------------- */
    for (let r = 0; r < dynamicRowCount; r++) {
        let rowTotal = 0;
        for (let c = startCol; c <= endCol; c++) {
            rowTotal += Number(data[r][c]) || 0;
        }
        instance.setValueFromCoords(totalCol, r, rowTotal, true);
    }

    /* -------------------------------
       2️⃣ Qty Per Carton
    -------------------------------- */
    for (let c = startCol; c <= endCol; c++) {
        let sum = 0;
        for (let r = 0; r < dynamicRowCount; r++) {
            sum += Number(data[r][c]) || 0;
        }
        instance.setValueFromCoords(c, rowIndex.qtyPerCarton, sum, true);
    }

    /* -------------------------------
       3️⃣ Sub Total Qty
    -------------------------------- */
    for (let c = startCol; c <= endCol; c++) {
        let qty = Number(data[rowIndex.qtyPerCarton][c]) || 0;
        let cartons = Number(data[rowIndex.noOfCartons][c]) || 0;
        instance.setValueFromCoords(c, rowIndex.subTotalQty, qty * cartons, true);
    }

    /* -------------------------------
       4️⃣ Grand totals
    -------------------------------- */
    function sumRow(row) {
        let s = 0;
        for (let c = startCol; c <= endCol; c++) {
            s += Number(data[row][c]) || 0;
        }
        return s;
    }

    instance.setValueFromCoords(totalCol, rowIndex.noOfCartons, sumRow(rowIndex.noOfCartons), true);
    instance.setValueFromCoords(totalCol, rowIndex.subTotalQty, sumRow(rowIndex.subTotalQty), true);
    instance.setValueFromCoords(totalCol, rowIndex.netWt, sumRow(rowIndex.netWt), true);
    instance.setValueFromCoords(totalCol, rowIndex.grossWt, sumRow(rowIndex.grossWt), true);
}

function addStaticRows(data, colCount) {

    const STATIC_ROW_COUNT = 7;

    // 🔒 Already added → DO NOT add again
    if (data.length >= STATIC_ROW_COUNT) {
        let lastLabel = data[data.length - 1][5];
        if (lastLabel === 'Carton No:') {
            return data;
        }
    }

    const labels = [
        'Qty. Per Carton:',
        'No. of Cartons:',
        'Sub Total Qty:',
        'UOM:',
        'Net Wt (Kgs):',
        'Gross Wt (Kgs):',
        'Carton No:'
    ];

    labels.forEach(label => {
        let row = new Array(colCount).fill('');
        row[5] = label;
        data.push(row);
    });

    return data;
}




   


function footer_work(grid_name, columnLength, comboColumnIndex, sizeStartIndex, sizeEndIndex, data) {
    let footerRow = new Array(columnLength).fill('');

    if (grid_name === 'comboColour') {
        // Text under Combo / Colour
        footerRow[comboColumnIndex] = 'Total Qty:';

        // Sum size columns
        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            let sum = 0;
            for (let row = 0; row < data.length; row++) {
                sum += Number(data[row][col]) || 0;
            }
            footerRow[col] = sum;
        }

        // Last column → sum of the last column of all rows
        let lastColIndex = columnLength - 1;
        let lastColSum = 0;
        for (let row = 0; row < data.length; row++) {
            lastColSum += Number(data[row][lastColIndex]) || 0;
        }
        footerRow[lastColIndex] = lastColSum;
    }

    return [footerRow];
}
function footer_old(grid_name, columnLength, comboColumnIndex, sizeStartIndex, sizeEndIndex, data) {
    let footerRows = [];

    if (grid_name === 'comboColour') {
        // Row 1 → Total Qty
        let totalRow = new Array(columnLength).fill('');
        totalRow[comboColumnIndex] = 'Qty. Per Carton:';
        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            let sum = 0;
            for (let row = 0; row < data.length; row++) {
                sum += Number(data[row][col]) || 0;
            }
            totalRow[col] = sum;
        }
        // Last column → sum of last column
        // let lastColIndex = columnLength - 1;
        // let lastColSum = 0;
        // for (let row = 0; row < data.length; row++) {
        //     lastColSum += Number(data[row][lastColIndex]) || 0;
        // }
        // totalRow[lastColIndex] = lastColSum;
        // footerRows.push(totalRow);
        let lastColIndex = columnLength - 1;
let grandTotal = 0;

for (let row = 0; row < data.length; row++) {
    let rowTotal = 0;
    for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
        rowTotal += Number(data[row][col]) || 0;
    }
    grandTotal += rowTotal;
}

totalRow[lastColIndex] = grandTotal;
footerRows.push(totalRow);

        // Row 1 → Total Qty

      let noOfCartonsRow = new Array(columnLength).fill('');
        noOfCartonsRow[comboColumnIndex] = 'No. of Cartons:';
        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            noOfCartonsRow[col] = ''; // editable
        }
        footerRows.push(noOfCartonsRow);

          /* ---------- ROW 3 : QTY PER CARTON (EDITABLE) ---------- */
        let Subtotalqty = new Array(columnLength).fill('');
        Subtotalqty[comboColumnIndex] = 'Qty. Per Carton:';

        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            Subtotalqty[col] = '';
        }
     /* ---------- ROW 4 : QTY PER CARTON (EDITABLE) ---------- */
         let UOM = new Array(columnLength).fill('');
        UOM[comboColumnIndex] = 'UOM:';

        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            UOM[col] = 'PCS';
        }

        footerRows.push(UOM);

         let NetWt = new Array(columnLength).fill('');
        NetWt[comboColumnIndex] = 'Net Wt(Kgs):';

        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            NetWt[col] = '';
        }

        footerRows.push(NetWt);


          let GrossWt = new Array(columnLength).fill('');
        GrossWt[comboColumnIndex] = 'Gross Wt(Kgs):';

        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            GrossWt[col] = '';
        }

        footerRows.push(GrossWt);

          let CartonNo = new Array(columnLength).fill('');
        CartonNo[comboColumnIndex] = 'Carton No.';

        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            CartonNo[col] = '';
        }

        footerRows.push(CartonNo);




    }

    return footerRows;
}

  function append_details_of_assortment_type_5_6_old() {

    //let all_size = ['M', 'L']; // 🔹 Dynamic sizes

    let Style_No = [
        { id: '1', name: 'SR 1' }
    ];

    let UPC = [
        { id: '1', name: 'UPC' }
    ];

    let Combo = [
        { id: '1', name: 'COL - 1' },
        { id: '2', name: 'COL - 2' }
    ];

    document.getElementById('consignee_details').innerHTML = '';

    /* ---------- COLUMNS ---------- */
    let columns = [
        { title: 'mode', type: 'hidden' },
          { title: 'mode', type: 'hidden' },
        { title: 'Style No.', type: 'dropdown', source: Style_No },
        { title: 'HS Code', type: 'text' },
        { title: 'UPC', type: 'dropdown', source: UPC },
        { title: 'Description', type: 'text' },
        { title: 'Combo / Colour', type: 'dropdown', source: Combo }
    ];

    //let comboColumnIndex = columns.length - 1;

    // Size columns start
    let sizeStartIndex = columns.length;

all_size.forEach(size => {
    columns.push({ title: size, type: 'text' });
});

let sizeEndIndex = columns.length - 1;

// Now the last column before 'Total' is Combo / Colour
let comboColumnIndex = 6; 

    // Total column
    columns.push({
        title: 'Total',
        readOnly: true,
        formula(instance, cell, col, row) {
            let sum = 0;
            for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
                sum += Number(instance.getValueFromCoords(c, row)) || 0;
            }
            return sum;
        }
    });

    /* ---------- DATA ---------- */
    let data = [
        ['', '', 'SR 1', 'HS121', 'UPC', '100% Cotton T Shirt', 'COL - 1', 12, 12, 80],
        ['', '', 'SR 1', 'HS121', 'UPC', '100% Cotton T Shirt', 'COL - 2', 10, 10, 20]
    ];

    /* ---------- GRID ---------- */
    new Vue({
        el: '#consignee_details',
        mounted() {
            jspreadsheet(this.$el, {
                data: data,
                columns: columns,
               footers: footer(
    'comboColour',
    columns.length,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data  // 🔹 pass the data array here!
),
 
                allowInsertRow: true,
                allowDeleteRow: true,
                allowInsertColumn: false
            });
        }
    });
}
function append_details_of_assortment_type_5_6_old() {

    //let all_size = ['M', 'L']; // 🔹 Dynamic sizes

    let Style_No = [
        { id: '1', name: 'SR 1' }
    ];

    let UPC = [
        { id: '1', name: 'UPC' }
    ];

    let Combo = [
        { id: '1', name: 'COL - 1' },
        { id: '2', name: 'COL - 2' }
    ];

    document.getElementById('consignee_details').innerHTML = '';

    /* ---------- COLUMNS ---------- */
    let columns = [
        { title: 'mode', type: 'hidden' },
          { title: 'mode', type: 'hidden' },
        { title: 'Style No.', type: 'dropdown', source: Style_No },
        { title: 'HS Code', type: 'text' },
        { title: 'UPC', type: 'dropdown', source: UPC },
        { title: 'Description', type: 'text' },
        { title: 'Combo / Colour', type: 'dropdown', source: Combo }
    ];

    //let comboColumnIndex = columns.length - 1;

    // Size columns start
    let sizeStartIndex = columns.length;

all_size.forEach(size => {
    columns.push({ title: size, type: 'text' });
});

let sizeEndIndex = columns.length - 1;

// Now the last column before 'Total' is Combo / Colour
let comboColumnIndex = 6; 

    // Total column
    columns.push({
        title: 'Total',
        readOnly: true,
        formula(instance, cell, col, row) {
            let sum = 0;
            for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
                sum += Number(instance.getValueFromCoords(c, row)) || 0;
            }
            return sum;
        }
    });

    /* ---------- DATA ---------- */
    let data = [
        ['', '', 'SR 1', 'HS121', 'UPC', '100% Cotton T Shirt', 'COL - 1', 12, 12, 80],
        ['', '', 'SR 1', 'HS121', 'UPC', '100% Cotton T Shirt', 'COL - 2', 10, 10, 20]
    ];

    /* ---------- GRID ---------- */
    new Vue({
        el: '#consignee_details',
        mounted() {
            jspreadsheet(this.$el, {
                data: data,
                columns: columns,
               footers: footer(
    'comboColour',
    columns.length,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data  // 🔹 pass the data array here!
),
 
                allowInsertRow: true,
                allowDeleteRow: true,
                allowInsertColumn: false
            });
        }
    });
}


function footer1(grid_name, columnLength, comboColumnIndex, sizeStartIndex, sizeEndIndex, data) {
    let footerRows = [];

    if (grid_name === 'comboColour') {
        // Row 1 → Total Qty
        let totalRow = new Array(columnLength).fill('');
        totalRow[comboColumnIndex] = 'Total :';
        for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
            let sum = 0;
            for (let row = 0; row < data.length; row++) {
                sum += Number(data[row][col]) || 0;
            }
            totalRow[col] = sum;
        }
      
        let lastColIndex = columnLength - 1;
let grandTotal = 0;

for (let row = 0; row < data.length; row++) {
    let rowTotal = 0;
    for (let col = sizeStartIndex; col <= sizeEndIndex; col++) {
        rowTotal += Number(data[row][col]) || 0;
    }
    grandTotal += rowTotal;
}

totalRow[lastColIndex] = grandTotal;
footerRows.push(totalRow);

      

        




    }

    return footerRows;
}

    function get_details_of_assortment_type_7_8() {
         document.getElementById('assortment_acas_btn1').innerText = 'Next';
            backvalue = 0;
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentType7_8',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_assortment_type_7_8(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
    

    
    

    function append_details_of_assortment_type_7_8(data) {

    let Style_No = styleNameRefNum
        .split('/')
        .filter(v => v.trim() !== '')
        .map((v, i) => ({
            id: i + 1,
            name: v.trim()
        }));

    let set_status = [
        { id: "1", name: 'set1' },
        { id: "2", name: 'set2' },
        { id: "3", name: 'set3' },
        { id: "4", name: 'set4' },
        { id: "5", name: 'set5' },
        { id: "6", name: 'set6' },
        { id: "7", name: 'set7' },
        { id: "8", name: 'set8' },
        { id: "9", name: 'set9' },
        { id: "10", name: 'set10' },
    ];

    $('#consignee_details').html('');

    let columns = [
        { title: 'mode', type: 'hidden' },
        { title: 'mode', type: 'hidden' },
        { title: 'set', width: '8%', type: 'dropdown', source: set_status },
        { title: 'Carton No.', width: '8%', type: 'text', readOnly: true },
        { title: 'Style No.', width: '8%', type: 'dropdown', source: Style_No, readOnly: true },
        { title: 'HS Code', width: '8%', type: 'text', readOnly: true },
        { title: 'Description of Goods', width: '8%', type: 'text' },
        { title: 'Combo / Colour', width: '8%', type: 'dropdown', source: data.combo_colour, },
        { title: 'Unit Packing Code (UPC)', width: '10%', type: 'text' }
    ];

    let sizeStartIndex = columns.length;

    if (Array.isArray(all_size)) {
        all_size.forEach(size => {
            columns.push({
                title: size.trim(),
                width: '4%',
                type: 'text'
            });
        });
    }

    let sizeEndIndex = columns.length - 1;

    

    columns.push(
            { title:'Qty. Per Carton', width:'8%', readOnly:true },
            { title:'UOM', width:'4%', readOnly:true },
            
        );

    let comboColumnIndex = 6;

    let list = {
        data: data.data,
        columns: columns,
        minDimensions: [4, 1],
        allowDeleteColumn: false,
        allowInsertRow: true,
        allowInsertColumn: false,

        footers: footerscss(
            'acas',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            data.data
        ),

        // ================= UPDATE TABLE =================
       updateTable: function (instance, cell, col, row) {

    const setCol = 2;
    const controlledCols = [3, 4, 5, 6];   // only these get readonly logic
    const alwaysEditableCols = [2, 7, 8];  // dropdown, combo, UPC

    const sheet = instance.jexcel;
    if (!sheet) return;

    const data = sheet.getData();
    if (!data || !data[row]) return;

    // ✅ NEVER readonly columns
    if (alwaysEditableCols.includes(col) || col >= sizeStartIndex) {
        $(cell).removeClass('readonly');
        cell.style.pointerEvents = '';
        cell.style.backgroundColor = '';
        return;
    }

    const currentSet = data[row][setCol];
    const prevSet = row > 0 ? data[row - 1][setCol] : null;
    const isFirstRowOfSet = (row === 0) || (currentSet !== prevSet);
    

    // apply readonly ONLY to controlled columns
    if (controlledCols.includes(col)) {

        // default readonly
        $(cell).addClass('readonly');
        cell.style.pointerEvents = 'none';
        cell.style.backgroundColor = '#f2f2f2';

        // ✅ first row of each set → editable
        if (isFirstRowOfSet) {
            $(cell).removeClass('readonly');
            cell.style.pointerEvents = '';
            cell.style.backgroundColor = '';
        }
       
    }
    

   
              
},



       
onchange: function (instance, cell, col, row, value) {
                const totalColumns = columns.length;
              
                sum_qty_per_car_col=totalColumns - 2 ;
                 qty_uom_col=totalColumns - 1 ;
               
                    const  sheet = instance.jexcel;

                   sheet.setFooter(
        footerscss(
            'acas',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            sheet.getData()
        )
    );

    // Combo / Colour column index
    if (col == 7) {
       
        // find selected combo
        const selectedCombo = data.combo_colour.find(
            item => item.id == value   // use == (safe here)
        );

        if (selectedCombo) {
          
              sheet.setValueFromCoords( 8,row,selectedCombo.comp_wise_packing_code,true);
               sheet.setValueFromCoords(qty_uom_col,row,selectedCombo.pcs_set,true);
           
        } else {
            // clear UPC if nothing selected
              sheet.setValueFromCoords(6, row, '', true);
        }
    }
    
    if (col >= sizeStartIndex && col <= sizeEndIndex) {
        let sum = 0;

        // Loop through all size columns in this row
        for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
            let v = sheet.getValueFromCoords(c, row);
            let n = parseFloat(v);
            if (!isNaN(n)) sum += n; // only add valid numbers
        }

        // Set the total in the "Qty_Per_Car" column
        sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);
    }
    
 if (col == 2) {
    const sheet = instance.jexcel;
    const data = sheet.getData();
    //console.log(data);

    const currentSet = value;
    const prevRowSet = row > 0 ? parseInt(data[row - 1][2]) : null;
    
    
    console.log('current:', currentSet, 'previous:', prevRowSet);

    // block backward selection
    if (prevRowSet !== null && currentSet < prevRowSet) {
        alert('Cannot select lower set than previous row');
        sheet.setValueFromCoords(2, row, prevRowSet, true);
        return;
    }
    
        //sheet.refresh();
        
    
    }
   

},


    };

    cadRequest_vm = new Vue({
        el: '#consignee_details',
        mounted() {
            let spreadsheet = jexcel(this.$el, list);
            Object.assign(this, spreadsheet);
        },
        methods: {
            submitData() {
                //console.log(this.getData().length);
                //let totalColumns = this.getData()[0]?.length || 0;
               
                update_assortment_acas_details(this.getData());
            }
        }
    });
}

 function get_details_of_assortment_type_7_8_1() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('assortortment_type', assortortment_type);
        data.append('po_ref_no', po_ref_no);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdetailsOfAssortmentType7_8_1',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_assortment_type_7_8_1(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
/*************  ✨ Windsurf Command ⭐  *************/
/**
 * Append details of assortment type 7_8_1 old data
 * @param {Object} data - Old data
 */
/*******  ad429cd2-1549-4608-94d9-1747a92d475f  *******/
     function append_details_of_assortment_type_7_8_1_oldd(data) {

    let Style_No = styleNameRefNum
        .split('/')
        .filter(v => v.trim() !== '')
        .map((v, i) => ({
            id: i + 1,
            name: v.trim()
        }));

    let set_status = [
        { id: "1", name: 'set1' },
        { id: "2", name: 'set2' },
        { id: "3", name: 'set3' },
        { id: "4", name: 'set4' },
        { id: "5", name: 'set5' },
        { id: "6", name: 'set6' },
        { id: "7", name: 'set7' },
        { id: "8", name: 'set8' },
        { id: "9", name: 'set9' },
        { id: "10", name: 'set10' },
    ];

    $('#consignee_details').html('');

    let columns = [
        { title: 'mode', type: 'hidden' },
        { title: 'mode', type: 'hidden' },
        { title: 'set', width: '8%', type: 'dropdown', source: set_status },
        { title: 'Carton No.', width: '8%', type: 'text', readOnly: true },
        { title: 'Style No.', width: '8%', type: 'dropdown', source: Style_No, readOnly: true },
        { title: 'HS Code', width: '8%', type: 'text', readOnly: true },
        { title: 'Description of Goods', width: '8%', type: 'text' },
        { title: 'Combo / Colour', width: '8%', type: 'dropdown', source: data.combo_colour, },
        { title: 'Unit Packing Code (UPC)', width: '10%', type: 'text' }
    ];

    let sizeStartIndex = columns.length;

    if (Array.isArray(all_size)) {
        all_size.forEach(size => {
            columns.push({
                title: size.trim(),
                width: '4%',
                type: 'text'
            });
        });
    }

    let sizeEndIndex = columns.length - 1;

    // columns.push({
    //     title: 'Qty. Per Colour',
    //     width: '8%',
    //     readOnly: true
    // });

     columns.push(
            { title:'Qty. Per Colour', width:'8%', readOnly:true },
            { title:'Qty. Per Carton', width:'8%', readOnly:true },
          
            { title:'No. of Cartons', width:'8%', type:'Number', readOnly:true },
            { title:'Total Qty', width:'8%', readOnly:true },
            { title:'UOM ', width:'4%', readOnly:true },
            { title:'Net Wt (Kgs)', width:'8%' , type:'Number' ,readOnly:true},
            { title:'Gross Wt (Kgs)', width:'8%', type:'Number',readOnly:true }
        );

    let comboColumnIndex = 6;

    let list = {
        data: data.data,
        columns: columns,
        minDimensions: [4, 1],
        allowDeleteColumn: false,
        //allowInsertRow: true,
        allowInsertColumn: false,

        footers: footerscss(
            'acas',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            data.data
        ),

      
updateTable: function (instance, cell, col, row) {

    const setCol = 2;
    const controlledCols = [3, 4, 5, 6];
    const alwaysEditableCols = [2, 7, 8];

     const totalColumns = columns.length;
        let  grss_wt=totalColumns - 1;
          let  net_wt=totalColumns - 2;

    const sheet = instance.jexcel;
    if (!sheet) return;

    const data = sheet.getData();
    if (!data || !data[row]) return;

    const currentSet = data[row][setCol];
    const nextSet = row < data.length - 1 ? data[row + 1][setCol] : null;

    const isLastRowOfSet =
        (row === data.length - 1) || (currentSet !== nextSet);

    const lastBlockStartCol = columns.length - 5; // Qty Per Carton → Gross Wt
    const qtypercartonCol = columns.length - 6;
    //console.log(qtypercartonCol);

    /* =====================================================
       ✅ LAST ROW OF EACH SET
       ===================================================== */
    if (isLastRowOfSet) {
 console.log('LAST ROW DEBUG → col:', col, 'qtyPerCartonCol:', qtypercartonCol);

        // ❌ Disable everything BEFORE Qty Per Carton
        if (col < lastBlockStartCol) {
           
        
            $(cell).addClass('readonly');
            cell.style.pointerEvents = 'none';
            cell.style.backgroundColor = '#f2f2f2';
            return;
        }

        // ✅ Enable ONLY Qty Per Carton → Gross Wt
        if (col >= lastBlockStartCol) {
            
            $(cell).removeClass('readonly');
            cell.style.pointerEvents = '';
            cell.style.backgroundColor = '';
            return;
        }
      if(col == grss_wt) 
    {
        txtValue = numeral(val).format('0.000');
        $(cell).text(txtValue);
        instance.jexcel.options.data[row][col] = txtValue;
    }
     if(col == net_wt) 
    {
        txtValue = numeral(val).format('0.000');
        $(cell).text(txtValue);
        instance.jexcel.options.data[row][col] = txtValue;
    }
       
    }

    /* =====================================================
       NORMAL ROW BEHAVIOUR (non-last rows)
       ===================================================== */

    // always editable
    if (alwaysEditableCols.includes(col)) {
        $(cell).removeClass('readonly');
        cell.style.pointerEvents = '';
        cell.style.backgroundColor = '';
        return;
    }

    // size columns editable
    if (col >= sizeStartIndex && col <= sizeEndIndex) {
        $(cell).removeClass('readonly');
        cell.style.pointerEvents = '';
        cell.style.backgroundColor = '';
        return;
    }

    // controlled columns
    if (controlledCols.includes(col)) {
        $(cell).addClass('readonly');
        cell.style.pointerEvents = 'none';
        cell.style.backgroundColor = '#f2f2f2';
    }
},




       
onchange: function (instance, cell, col, row, value) {
                const totalColumns = columns.length;
              
                sum_qty_per_car_col=totalColumns - 1 ;
               
                    const  sheet = instance.jexcel;

                   sheet.setFooter(
        footerscss(
            'acas',
            columns.length,
            comboColumnIndex,
            sizeStartIndex,
            sizeEndIndex,
            sheet.getData()
        )
    );

    // Combo / Colour column index
    if (col == 7) {
       
        // find selected combo
        const selectedCombo = data.combo_colour.find(
            item => item.id == value   // use == (safe here)
        );

        if (selectedCombo) {
          
              sheet.setValueFromCoords( 8,row,selectedCombo.comp_wise_packing_code,true);
           
        } else {
            // clear UPC if nothing selected
              sheet.setValueFromCoords(6, row, '', true);
        }
    }
    
    if (col >= sizeStartIndex && col <= sizeEndIndex) {
        let sum = 0;

        // Loop through all size columns in this row
        for (let c = sizeStartIndex; c <= sizeEndIndex; c++) {
            let v = sheet.getValueFromCoords(c, row);
            let n = parseFloat(v);
            if (!isNaN(n)) sum += n; // only add valid numbers
        }

        // Set the total in the "Qty_Per_Car" column
        sheet.setValueFromCoords(sum_qty_per_car_col, row, sum, true);
    }
    
 if (col === 2) {
        sheet.refresh();
    
    }
   

},







    };

    cadRequest_vm = new Vue({
        el: '#consignee_details',
        mounted() {
            let spreadsheet = jexcel(this.$el, list);
            Object.assign(this, spreadsheet);
        },
        methods: {
            submitData() {
                update_assortment_acas1_details(this.getData());
            }
        }
    });
}

    function append_details_of_assortment_type_7_8_1_oldd(data) {

        /* ===============================
        STYLE + SET DATA
        =============================== */

        let Style_No = styleNameRefNum
            .split('/')
            .filter(v => v.trim() !== '')
            .map((v, i) => ({
                id: i + 1,
                name: v.trim()
            }));
               let updatingFooter = false; 

        let set_status = Array.from({ length: 10 }, (_, i) => ({
            id: String(i + 1),
            name: 'set' + (i + 1)
        }));

        $('#consignee_details').html('');

        /* ===============================
        BASE COLUMNS
        =============================== */

        let columns = [
            { title: 'mode', type: 'hidden' },
            { title: 'mode', type: 'hidden' },
            { title: 'set', width: '8%', type: 'dropdown', source: set_status },
            { title: 'Carton No.', width: '8%', type: 'text', readOnly: true },
            { title: 'Style No.', width: '8%', type: 'dropdown', source: Style_No, readOnly: true },
            { title: 'HS Code', width: '8%', type: 'text', readOnly: true },
            { title: 'Description of Goods', width: '8%', type: 'text' },
            { title: 'Combo / Colour', width: '8%', type: 'dropdown', source: data.combo_colour },
            { title: 'Unit Packing Code (UPC)', width: '10%', type: 'text' }
        ];

        /* ===============================
        SIZE COLUMNS
        =============================== */

        let sizeStartIndex = columns.length;

        if (Array.isArray(all_size)) {
            all_size.forEach(size => {
                columns.push({
                    title: size.trim(),
                    width: '4%',
                    type: 'text'
                });
            });
        }

        let sizeEndIndex = columns.length - 1;

        /* ===============================
        CALCULATION COLUMNS
        =============================== */

        columns.push(
            { title: 'Qty. Per Colour', width: '8%', readOnly: true },
            { title: 'Qty. Per Carton', width: '8%', readOnly: true },
            { title: 'No. of Cartons', width: '8%', type: 'number', readOnly: true },
            { title: 'Total Qty', width: '8%', readOnly: true },
            { title: 'UOM', width: '4%', readOnly: true },
            { title: 'Net Wt (Kgs)', width: '8%', type: 'number', readOnly: true },
            { title: 'Gross Wt (Kgs)', width: '8%', type: 'number', readOnly: true }
        );

        /* ===============================
        GRID CONFIG
        =============================== */

        let list = {
            data: data.data,
            columns: columns,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertColumn: false,

            /* ===============================
            ONCHANGE LOGIC
            =============================== */

            updateTable: function (instance, cell, col, row) {

        const setCol = 2;
        const controlledCols = [3, 4, 5, 6];
        const alwaysEditableCols = [2, 7, 8];

        const sheet = instance.jexcel;
        if (!sheet) return;

        const data = sheet.getData();
        if (!data || !data[row]) return;

        const currentSet = data[row][setCol];
        const nextSet = row < data.length - 1 ? data[row + 1][setCol] : null;

        const isLastRowOfSet =
            (row === data.length - 1) || (currentSet !== nextSet);

        const lastBlockStartCol = columns.length - 6; // Qty Per Carton → Gross Wt
        const qtypercartonCol = columns.length - 6;
        //console.log(qtypercartonCol);

        /* =====================================================
        ✅ LAST ROW OF EACH SET
        ===================================================== */
        if (isLastRowOfSet) {
    console.log('LAST ROW DEBUG → col:', col, 'qtyPerCartonCol:', qtypercartonCol);

            // ❌ Disable everything BEFORE Qty Per Carton
            if (col < lastBlockStartCol) {
            
            
                $(cell).addClass('readonly');
                cell.style.pointerEvents = 'none';
                cell.style.backgroundColor = '#f2f2f2';
                return;
            }
            // if (col >= lastBlockStartCol) {
                
               
            //     sheet.setValueFromCoords(colIndex, rowIndex, 'hhh', true);
               
            // }

            // ✅ Enable ONLY Qty Per Carton → Gross Wt
            if (col >= lastBlockStartCol) {
                
                $(cell).removeClass('readonly');
                cell.style.pointerEvents = '';
                cell.style.backgroundColor = '';
                //cell.sumRow = qtypercartonCol;
                //sheet.setValueFromCoords(colIndex, rowIndex, 'hhh', true);
                return;
            }

        
        }

        /* =====================================================
        NORMAL ROW BEHAVIOUR (non-last rows)
        ===================================================== */

        // always editable
        if (alwaysEditableCols.includes(col)) {
            $(cell).removeClass('readonly');
            cell.style.pointerEvents = '';
            cell.style.backgroundColor = '';
            return;
        }

        // size columns editable
        if (col >= sizeStartIndex && col <= sizeEndIndex) {
            $(cell).removeClass('readonly');
            cell.style.pointerEvents = '';
            cell.style.backgroundColor = '';
            return;
        }

        // controlled columns
        if (controlledCols.includes(col)) {
            $(cell).addClass('readonly');
            cell.style.pointerEvents = 'none';
            cell.style.backgroundColor = '#f2f2f2';
        }
    },

    





            onchange: function (instance, cell, col, row, value) {

    const sheet = instance.jexcel;
        const tableData = sheet.getData();
        if (!tableData || !tableData[row]) return;

        const setCol = 2; // "set" column

        
    
    }

 



        };

        /* ===============================
        VUE INIT
        =============================== */

        cadRequest_vm = new Vue({
            el: '#consignee_details',
            mounted() {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData() {
                    update_assortment_acas_details(this.getData());
                }
            }
        });
    }


        function append_details_of_assortment_type_7_8_1(data) {
            document.getElementById('assortment_acas_btn1').innerText = 'Back';
            backvalue = 1;
        let updatingFooter = false; // guard flag for onchange

         let comboColumnIndex = 7;

        /* ===============================
        STYLE + SET DATA
        =============================== */
        let Style_No = styleNameRefNum
            .split('/')
            .filter(v => v.trim() !== '')
            .map((v, i) => ({ id: i + 1, name: v.trim() }));

        let set_status = Array.from({ length: 10 }, (_, i) => ({
            id: String(i + 1),
            name: 'set' + (i + 1)
        }));

        $('#consignee_details').html('');

        /* ===============================
        BASE COLUMNS
        =============================== */
        let columns = [
            { title: 'mode', type: 'hidden' },
            { title: 'mode', type: 'hidden' },
            { title: 'set', width: '8%', type: 'dropdown', source: set_status },
            { title: 'Carton No.', width: '8%', type: 'text', readOnly: true },
            { title: 'Style No.', width: '8%', type: 'dropdown', source: Style_No, readOnly: true },
            { title: 'HS Code', width: '8%', type: 'text', readOnly: true },
            { title: 'Description of Goods', width: '8%', type: 'text' },
            { title: 'Combo / Colour', width: '8%', type: 'dropdown', source: data.combo_colour },
            { title: 'Unit Packing Code (UPC)', width: '10%', type: 'text' }
        ];

        /* ===============================
        SIZE COLUMNS
        =============================== */
        let sizeStartIndex = columns.length;
        if (Array.isArray(all_size)) {
            all_size.forEach(size => {
                columns.push({ title: size.trim(), width: '4%', type: 'text' });
            });
        }
        let sizeEndIndex = columns.length - 1;
        function getSetSum(data, setCol, setValue, startCol, endCol) {
    let sum = 0;

    data.forEach(row => {
        if (row[setCol] == setValue) {
            for (let c = startCol; c <= endCol; c++) {
                let v = parseFloat(row[c]);
                if (!isNaN(v)) sum += v;
            }
        }
    });

    return sum;
}


        /* ===============================
        CALCULATION COLUMNS
        =============================== */
        columns.push(
            { title: 'Qty. Per Colour', width: '8%', readOnly: true },
            { title: 'Qty. Per Carton', width: '8%', readOnly: true },
            { title: 'No. of Cartons', width: '8%', type: 'number', readOnly: true },
            { title: 'Total Qty', width: '8%', readOnly: true },
            { title: 'UOM', width: '4%', readOnly: true },
            { title: 'Net Wt (Kgs)', width: '8%', type: 'number', readOnly: true },
            { title: 'Gross Wt (Kgs)', width: '8%', type: 'number', readOnly: true }
        );

        /* ===============================
        GRID CONFIG
        =============================== */
        let list = {
            data: data.data,
            columns: columns,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertColumn: false, 
            footers: footeracas(
    'acas',
    columns.length,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data.data   // ✅ correct data
),


            updateTable: function(instance, cell, col, row) {
                const setCol = 2;
                const controlledCols = [3, 4, 5, 6];
                const alwaysEditableCols = [2, 7, 8];
                const sheet = instance.jexcel;
                  const qty_uom_col = columns.length - 3;
                if (!sheet) return;

                const data = sheet.getData();
                if (!data || !data[row]) return;

                const currentSet = data[row][setCol];
                const nextSet = row < data.length - 1 ? data[row + 1][setCol] : null;
                const isLastRowOfSet = (row === data.length - 1) || (currentSet !== nextSet);
                 //const isLastRowOfSet  = row === data.length - 1 || currentSet !== nextSet;

                const lastBlockStartCol = columns.length - 6; // Qty Per Carton → Gross Wt
                 const cartonNo = columns.length - 6; // Qty Per Carton → Gross Wt

                if (isLastRowOfSet) {
                    // Disable everything BEFORE Qty Per Carton
                    if (col < lastBlockStartCol) {
                        $(cell).addClass('readonly');
                        cell.style.pointerEvents = 'none';
                        cell.style.backgroundColor = '#f2f2f2';
                        return;
                    }
                    // Enable ONLY Qty Per Carton → Gross Wt
                    if (col >= lastBlockStartCol) {
                        $(cell).removeClass('readonly');
                        cell.style.pointerEvents = '';
                        cell.style.backgroundColor = '';
                       if (col === cartonNo) {

            //cell.style.backgroundColor = '#c6f6c6';

            const totalQty = getSetSum(
                data,
                setCol,
                currentSet,
                sizeStartIndex,
                sizeEndIndex
            );

            const existingVal = sheet.getValueFromCoords(cartonNo, row);

            // prevent recursion
            if (existingVal != totalQty) {
                setTimeout(() => {
                    sheet.setValueFromCoords(cartonNo, row, totalQty, true);
                }, 0);
            }
        }
        return;
    }
                                     
       
                
                        
                    
                }

                // always editable
                if (alwaysEditableCols.includes(col) || (col >= sizeStartIndex && col <= sizeEndIndex)) {
                    $(cell).removeClass('readonly');
                    cell.style.pointerEvents = '';
                    cell.style.backgroundColor = '';
                    return;
                }

                // controlled columns
                if (controlledCols.includes(col)) {
                    $(cell).addClass('readonly');
                    cell.style.pointerEvents = 'none';
                    cell.style.backgroundColor = '#f2f2f2';
                    
                }
                


                
            },

            

            onchange: function(instance, cell, col, row, value) {
                if (updatingFooter) return;
                updatingFooter = true;

                const sheet = instance.jexcel;
                const tableData = sheet.getData();
                if (!tableData || !tableData[row]) {
                    updatingFooter = false;
                    return;
                }

                const setCol = 2; // "set" column
                const qtyPerCartonCol = columns.length - 6; // "Qty. Per Carton1111"
                const noOfCartonsCol = columns.length - 5; // "No. of Cartons"
                const totalQtyCol = columns.length - 4; // "Total Qty"

                const currentSet = tableData[row][setCol];

                // find all rows belonging to the current set
                let setRows = [];
                for (let r = 0; r < tableData.length; r++) {
                    if (tableData[r][setCol] === currentSet) setRows.push(r);
                }

                if (setRows.length === 0) {
                    updatingFooter = false;
                    return;
                }

                // sum total quantity for this set
                let totalQty = 0;
                for (let r of setRows) {
                    let qtyPerCarton = Number(tableData[r][qtyPerCartonCol]) || 0;
                    let noOfCartons = Number(tableData[r][noOfCartonsCol]) || 0;
                    let rowTotal = qtyPerCarton * noOfCartons;

                    // update row-level total for each row silently
                    sheet.setValueFromCoords(totalQtyCol, r, rowTotal, true);

                    totalQty += rowTotal;
                }

                // set total in the last row of the set
                let lastRowOfSet = setRows[setRows.length - 1];
                sheet.setValueFromCoords(totalQtyCol, lastRowOfSet, totalQty, true);

                updatingFooter = false;

                sheet.setFooter(
    footeracas(
        'acas',
        columns.length,
        comboColumnIndex,
        sizeStartIndex,
        sizeEndIndex,
        sheet.getData()
    )
);
            }
        };

        /* ===============================
        VUE INIT
        =============================== */
        cadRequest_vm = new Vue({
            el: '#consignee_details',
            mounted() {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData() {
                    update_assortment_acas1_details(this.getData());
                }
            }
        });
    }





        
        $('#assortment_acas_btn').click(function () {
                swalWithBootstrapButtons.fire({
                    title: 'Are you sure want to \n save the details ?', text: "If you save You won't be able to revert this!", type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
                }).then(function (result) {
                    if (result.value) {
                        cadRequest_vm.submitData();
                        fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                        swalWithBootstrapButtons.fire({
                            title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                        });
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        swalWithBootstrapButtons.fire({
                            title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                        });
                    }
                });
            });

            function update_assortment_acas_details(data) {
            let dataform = new FormData();
            dataform.append('data', JSON.stringify(data));
            dataform.append('enquiry_id', enquiry_id);
            dataform.append('assortortment_type', assortortment_type);
            dataform.append('po_ref_no', po_ref_no);
            dataform.append('all_size', all_size);
        
        

        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateAssortmentacasDetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_lab();
            },
            error: function () {
                console.log("Error");
            }
        });
    }
    function update_assortment_acas1_details(data) {
       
            let dataform = new FormData();
            dataform.append('data', JSON.stringify(data));
            dataform.append('enquiry_id', enquiry_id);
            dataform.append('assortortment_type', assortortment_type);
            dataform.append('po_ref_no', po_ref_no);
            dataform.append('all_size', all_size);
        
        

        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateAssortmentacas1Details',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_lab();
            },
            error: function () {
                console.log("Error");
            }
        });
    }
 $('#assortment_acas_btn1').click(function () {
      
     if(backvalue == 0){
        get_details_of_assortment_type_7_8_1(); 
     }else{
         get_details_of_assortment_type_7_8();
     }
           
        });

        function footeracas(
    grid_name,
    columnLength,
    comboColumnIndex,
    sizeStartIndex,
    sizeEndIndex,
    data
) {

    // create empty footer row
    let footerRow = new Array(columnLength).fill('');

    if (grid_name === 'acas') {

        // Label under Combo / Colour column
        footerRow[comboColumnIndex] = 'Total Qty:';

        /*
          LAST 6 COLUMNS (from right side):
          - Qty. Per Carton
          - No. of Cartons
          - Total Qty
          - UOM (ignored / non-numeric)
          - Net Wt
          - Gross Wt
        */
        const lastSixColsStart = columnLength - 6;

        for (let col = lastSixColsStart; col < columnLength; col++) {

            let sum = 0;

            for (let row = 0; row < data.length; row++) {
                let val = Number(data[row][col]);
                if (!isNaN(val)) {
                    sum += val;
                }
            }

            // show sum only if > 0 (optional)
            footerRow[col] = sum > 0 ? sum : '';
        }
    }

    // jexcel expects footer as array of rows
    return [footerRow];
}



     function get_attachment_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getattachmentDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_attachment_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

     function append_attachment_document(data) {
        $('#document_attachment_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' },
           { 'id': "2", 'name': 'N.A' }
          
        
        ];
        let road_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '9%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true },
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Buyers Orginal P.O.Details ',width: '14%',align: 'center',type: 'dropdown',source: fi_statuss},
            {title: 'P.O. Wise Packing Details ',width: '14%',align: 'center',type: 'dropdown',source: fi_statuss},
            {title: 'Buyers Comments',width: '7%',align: 'center',type: 'dropdown',source: fi_statuss},
           
           
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var doc_attchment_details_list_vm = new Vue({
            el: '#document_attachment_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, road_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    document_attachment_details_vm(data);
                },
                
            }
        });



        $('#document_ref_attachment_details_btn').click(function () {
          
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    doc_attchment_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
   
        }
                    })
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });
    }

    function document_attachment_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updatedocument_attachment',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                //_call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }



 function getReferenceValue(data, status) {
   

        if(status === true) {
            let emparr = [];
            let length = data.length;
            for(let i=0; i < data.length; i++) {
                if(i < length-5) {
                    emparr.push(data[i])
                }
            }
            for(let i=0; i < 3; i++) {
                emparr.push("")
            }
            
            requirementData.push(emparr);
            selectCount = selectCount+1;
            
        }
        else {
            selectCount = selectCount-1;
            // requirementData = requirementData.filter(function(e) { if(e[0]!== data[0]) return e  })
            for(var i=0;i<requirementData.length;i++)
            {
            // console.log(requirementData[i]);
            if(data[0]==requirementData[i][0])
            {
                
                requirementData.splice(i,1);

            }
        }
        }
        console.log(requirementData);
        append_attach_reference(requirementData);
         
        
    }
    

    function append_attach_reference(requirementData) {
        console.log(requirementData);
        let data = requirementData;
        let common_dd = [
            {id: '1', name: 'Attached'}, 
            {id: '2', name: 'Pending'}, 
            {id: '3', name: 'N.A.'}, 
        ];
        $('#attachReference').html('');
        let list = {
            data: data,
            columns: [
                { title:'id', width:'10%',align:'center',type:'hidden'},
                { type: 'hidden', title: 'Mark', width: '8%', align: 'left' },
                { title:'id', width:'0%',align:'center',type:'hidden'},
                { type: 'text', title: 'P.O. No. /\n Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Combo / Colour', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'P.O. No. /\n Sample qty.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Psc. / Set', width: '8%', align: 'left', readOnly: true },
                { type: 'dropdown', title: 'buyers Original P.O. Details', width: '7%', align: 'left', source: common_dd },
                { type: 'dropdown', title: 'P.O.Wise Packing details', width: '7%', align: 'left', source: common_dd },
                { type: 'dropdown', title: 'Buyers Comments', width: '7%', align: 'left', source: common_dd },
                        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: false,
            allowInsertColumn: false,
        };

        cadReference_vm = new Vue({
            el: '#attachReference',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
        });
    }


     $('#getValues').click(function () {

        if(selectCount <= 0) {
            swalWithBootstrapButtons.fire(
                alertMessageFunction('selecterror')
            );
        }
        else {
            
            let req_data = cadRequest_vm.getData();
            let ref_data = cadReference_vm.getData();
            console.log('rpavi');
            console.log(ref_data);
             console.log(req_data);
               console.log('rpavi');
            req_data = req_data.filter(function(e) { if(e[2] === true) return e })
            // console.log(req_data);
            let validate_filed_1 = [7,8];
            //let validatedErrorCount_1 = validateForm(validate_filed_1, req_data);
            // console.log(validatedErrorCount_1);
            
            let validate_filed_2 = [6,7,8,9,10];
            let validatedErrorCount_2 = validateForm(validate_filed_2, ref_data);
            // console.log(validatedErrorCount_2);

            $('.herr').hide();
            if($('#req_type').val() == "" || $('#req_type').val() == null ) {
                $('#err_req_type').html("Select request type");
                $('#err_req_type').show();
            } 
            else if($('#merchant_note').val() == "" || $('#merchant_note').val() == null ) {
                $('#err_merchant_note').html("Fill merchant note");
                $('#err_merchant_note').show();
            }
            else if(validatedErrorCount_2 == 0) {
                swalWithBootstrapButtons.fire(
                    // *** CONFIRMATION MESSAGE *** //
                    alertMessageFunction('confirmation_save')
                ).then(function (result) {
                    if (result.value) {
                        let req_empArr = [];
                        for(let i=0; i < req_data.length; i++) {
                            let data_a = req_data[i];
                            let decEmpAr = [];
                            for(let j=0; j < data_a.length; j++) {
                                if(j == 0) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j == 1) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j == 3) {
                                    decEmpAr.push(data_a[j]);
                                }
                               
                            }
                            req_empArr.push(decEmpAr);
                        }

                        let ref_empArr = [];
                        for(let i=0; i < ref_data.length; i++) {
                            let data_a = ref_data[i];
                            let decEmpAr = [];
                            for(let j=0; j < data_a.length; j++) {
                                if(j == 0) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j >= 7) {
                                    decEmpAr.push(data_a[j]);
                                }
                            }
                            ref_empArr.push(decEmpAr);
                        }

                        let finalArray = [];
                        for(let i=0; i < req_empArr.length; i++)  {
                            const arr1 = req_empArr[i];
                            const arr2 = ref_empArr[i];
                            const conArr = arr1.concat(arr2);
                            finalArray.push(conArr);
                        }

                        updateFunction(finalArray);
                    } 
                    else if (result.dismiss === Swal.DismissReason.cancel) {
                        // *** CANCELLED MESSAGE *** //
                        swalWithBootstrapButtons.fire(
                            alertMessageFunction('cancelled')
                        );
                    }
                });
            }
            else {
                // *** VALIDATION ERROR MESSAGE *** //
                swalWithBootstrapButtons.fire(
                    alertMessageFunction('validation_error')
                )
            }
        }
    });

    let reqId = '';

    function updateFunction(finalData) {
          console.log('finalData');
        console.log(finalData);
          console.log('finalData');
        
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(finalData));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('req_type', $('#req_type').val());
        dataform.append('cutoff_date', $('#cutoff_date').val());
        dataform.append('merchant_note', $('#merchant_note').val());

        let request = $.ajax({
            type: "POST",
            url: base_path + 'request/Cadrequest/createdocumentRequest',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                data = JSON.parse(data);
                // getCadRequest();
                // // *** SAVED MESSAGE *** //
                if(data.status == "success")
                {
                    reqId = data.requestId;
                    if(CADUpload.seletedFiles == 0)
                    {
                        swalWithBootstrapButtons.fire(
                            alertMessageFunction('saved')
                        ).then(okay => {
                            if(okay)
                            {
                                window.location.href = base_path + 'MerchantRequestSent/cad';
                            }
                        });
                    }
                    else {
                        CADUpload.startUpload();
                    }
                }
            },
            error: function () {
                console.log("Error");
            }
        });

    }
    
    let type = 'doc_request';

    let CADUpload = $("#reqCADImageUpload").uploadFile({
        dragDrop: true,
        multiple: true,
        url:base_path+'request/cadrequest/uploadDOCReqImages',
        returnType: "json",
        fileName: "myFile",
        allowedTypes: allowedFileTypes,
        dynamicFormData:function () {
            return {
                enquiry_id: enquiry_id,
                type: type,
                request_id: reqId,
            };
        },
        afterUploadAll:function () {
            swalWithBootstrapButtons.fire(
                alertMessageFunction('saved')
            ).then(okay => {
                if(okay)
                {
                    window.location.href = base_path + 'MerchantRequestSent/document';
                }
            });
        },
        autoSubmit: false
    });

     // *********************************************************************************************************************************** 
    // CAD REQUEST ENDS HERE 
    // ***********************************************************************************************************************************
     $("#reqCADImageUpload").change(function () {
        var BrnId = $(this).val();
        // console.log(BrnId);
    });
});