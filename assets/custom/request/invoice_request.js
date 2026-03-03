$(document).ready(function () {
   
    

     
      var po_ref_numbers = window.po_ref_number;
      var request_ids = window.request_id;
      //var PO_Numbers = window.PO_Number;
      var styleNameRefNumbers = window.styleNameRefNumber;
      
      
      
       //var styleNameRefNum = window.styleNameRefNumber;
      


    
    

     
    var cadRequest_vm = '';
    var cadReference_vm = '';
    var selectCount = 0;
     get_details_of_assortment_type_1_2(); 

     append_details_of_assortment_type_1_2();
      
    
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
        data.append('request_ids', request_ids);
        data.append('PO_Numbers', po_ref_numbers);
      
       
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getdocumentinvoice',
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



function footerscss(columnLength, data) {

    let footerRow = new Array(columnLength).fill('');

    let totalQty = 0;
    let totalAmount = 0;

    for (let i = 0; i < data.length; i++) {

        totalQty += parseFloat(data[i][4]) || 0;     // Quantity column
        totalAmount += parseFloat(data[i][7]) || 0;  // Amount column
    }

    footerRow[3] = 'Total';                  // Label under Description
    footerRow[4] = totalQty.toFixed(2);      // Quantity total
    footerRow[7] = totalAmount.toFixed(2);   // Amount total

    //document.getElementById("id_usd1").value = totalAmount;

    let formattedTotal = parseFloat(totalAmount).toFixed(2);
    document.getElementById("id_usd1").value = formattedTotal;

    return [footerRow];
}

    function append_details_of_assortment_type_1_2(data) {
       
        if (!data || !data.data) {
        data = { data: [] };
    }

      
    let Style_No = styleNameRefNumbers
    .split('/')                 // split by /
    .filter(v => v.trim() !== '') // remove empty (last / creates empty)
    .map((v, i) => ({
        id: i + 1,
        name: v.trim()
    }));
 let uom = [
            {id: '1', name: 'psc'}, 
            {id: '2', name: 'set'}, 
           
        ];
       
       let comboColumnIndex = 5;

        $('#consignee_details').html('');

        let columns = [
            { title: 'mode', type: 'hidden' },
            { title:'mode', width:'0%', type:'hidden' },
            { title:'Style Ref No.', width:'30%', type: 'dropdown', source:Style_No  },
            { title:'Description of Goods', width:'30%',type:'text' },
            { title:'Quantity', width:'10%', align: 'right',type: 'text', },
            { title:'UOM', width:'10%', type: 'dropdown', source:uom },
             { title:'Rate(USD)', width:'10%' ,align: 'right' ,type:'text' },
             { title:'Amount', width:'10%' ,align: 'right' , type:'text' },
          
          
        ];

       let list = {
    data: data.data || [],
    columns: columns,
    minDimensions: [8, 1],
    allowDeleteColumn: false,
    allowInsertRow: true,
    allowInsertColumn: false,

      footers: footerscss(columns.length, data.data || []),
   

    onchange: function(instance, cell, x, y, value) {
         const  sheet = instance.jexcel;

    if (x == 4 || x == 6) {

        // let qty = parseFloat(instance.getValueFromCoords(4, y)) || 0;
        // let rate = parseFloat(instance.getValueFromCoords(6, y)) || 0;

          let qty = parseFloat(sheet.getValueFromCoords(4, y)) || 0;
          let rate = parseFloat(sheet.getValueFromCoords(6, y)) || 0;
        //console.log(qty, rate);

        let amount = qty * rate;

        //instance.setValueFromCoords(7, y, amount.toFixed(2));
         sheet.setValueFromCoords(7, y, amount, true);

         
    }
     sheet.setFooter(
        footerscss(
            columns.length,
            sheet.getData()
        )
    );
},
 updateTable: function(instance, cell, col, row, val, label, cellName) {
       const totalColumns = columns.length;
        //let  grss_wt=totalColumns - 1;
          //let  net_wt=totalColumns - 2;
    if(col == 7) 
    {
        txtValue = numeral(val).format('0.00');
        $(cell).text(txtValue);
       // instance.jexcel.options.data[row][col] = txtValue;
    }
    if(col == 6) 
    {
        txtValue = numeral(val).format('0.00');
        $(cell).text(txtValue);
       // instance.jexcel.options.data[row][col] = txtValue;
    }
},



    onload: function(instance) {
        //calculateTotal(instance);
    }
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
                    update_invoice_details(data);
                },
            }
        });




         $('#invoice_btn').click(function () {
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

     function update_invoice_details(data) {
      
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('request_ids', request_ids);
        dataform.append('PO_Numbers', po_ref_numbers);
        
       
        
        

        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updatedocumentinvoice',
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
    

   


     
       






  $('#invoice_btn_details').click(function () {

    let InvoiceNo = $('#InvoiceNo').val();
    let InvoiceNoDate = $('#InvoiceNoDate').val();
    let PackingListPageNo = $('#PackingListPageNo').val();

    let bank_name = $('#bank_name').val();
    let branch_city = $('#branch_city').val();
    let account_no = $('#account_no').val();
    let swift_code = $('#swift_code').val();
    let ifsc_no = $('#ifsc_no').val();

    let total_qty_1 = $('#total_qty_1').val();
    let total_qty_2 = $('#total_qty_2').val();
    let total_ctns_1 = $('#total_ctns_1').val();
    let total_ctns_2 = $('#total_ctns_2').val();
    let total_nt_wt_1 = $('#total_nt_wt_1').val(); // fixed
    let total_nt_wt_2 = $('#total_nt_wt_2').val();
    let total_gr_wt_1 = $('#total_gr_wt_1').val();
    let total_gr_wt_2 = $('#total_gr_wt_2').val();
    let total_cbm_1 = $('#total_cbm_1').val();
    let total_cbm_2 = $('#total_cbm_2').val();

    let invoice_note = $('#invoice_note').val();
    let invoice_declaration = $('#invoice_declaration').val();
      let id_usd_type = $('#id_usd_type').val();
               let usd1 = $('#id_usd1').val();
              let  usd2 = $('#id_usd2').val();
              let usd3 = $('#id_usd3').val();
              let igst1 = $('#igst1').val();
              let igst2 = $('#igst2').val();

               let roundof = $('#roundof').val();
               let totalinvoice = $('#total_invoice').val();


                let edit_id = $('#edit_id').val();
                let podate_id = $('#podate_id').val();
                let consigneename = $('#consigneename').val();
                let buyername = $('#buyername').val();




    swalWithBootstrapButtons.fire({
        title: 'Are you sure want to save the details?',
        text: "If you save You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, do it!',
        cancelButtonText: 'No, cancel!'
    }).then(function (result) {

        if (result.isConfirmed) {

            save_invoice_note(
                InvoiceNo, InvoiceNoDate, PackingListPageNo,
                bank_name, branch_city, account_no, swift_code, ifsc_no,
                total_qty_1, total_qty_2, total_ctns_1, total_ctns_2,
                total_nt_wt_1, total_nt_wt_2,
                total_gr_wt_1, total_gr_wt_2,
                total_cbm_1, total_cbm_2,
                invoice_note,invoice_declaration,usd1, usd2, usd3, igst1, igst2, roundof, totalinvoice,edit_id,podate_id,consigneename,buyername,id_usd_type
            );

            swalWithBootstrapButtons.fire({
                title: 'Saved!',
                text: 'Operation completed successfully.',
                icon: 'success'
            });
        }
    });

});

    function save_invoice_note(
    InvoiceNo, InvoiceNoDate, PackingListPageNo,
    bank_name, branch_city, account_no, swift_code, ifsc_no,
    total_qty_1, total_qty_2, total_ctns_1, total_ctns_2,
    total_nt_wt_1, total_nt_wt_2,
    total_gr_wt_1, total_gr_wt_2,
    total_cbm_1, total_cbm_2,
    invoice_note, invoice_declaration, usd1, usd2, usd3, igst1, igst2, roundof, totalinvoice,edit_id,podate_id,consigneename,buyername,id_usd_type 
) {

    let dataform = new FormData();

    dataform.append('enquiry_id', enquiry_id);
    dataform.append('request_ids', request_ids);
    dataform.append('PO_Numbers', po_ref_numbers);

    dataform.append('InvoiceNo', InvoiceNo);
    dataform.append('InvoiceNoDate', InvoiceNoDate);
    dataform.append('PackingListPageNo', PackingListPageNo);

    dataform.append('bank_name', bank_name);
    dataform.append('branch_city', branch_city);
    dataform.append('account_no', account_no);
    dataform.append('swift_code', swift_code);
    dataform.append('ifsc_no', ifsc_no);

    dataform.append('total_qty_1', total_qty_1);
    dataform.append('total_qty_2', total_qty_2);
    dataform.append('total_ctns_1', total_ctns_1);
    dataform.append('total_ctns_2', total_ctns_2);
    dataform.append('total_nt_wt_1', total_nt_wt_1);
    dataform.append('total_nt_wt_2', total_nt_wt_2);
    dataform.append('total_gr_wt_1', total_gr_wt_1);
    dataform.append('total_gr_wt_2', total_gr_wt_2);
    dataform.append('total_cbm_1', total_cbm_1);
    dataform.append('total_cbm_2', total_cbm_2);

    dataform.append('invoice_note', invoice_note);
    dataform.append('invoice_declaration', invoice_declaration);


    dataform.append('usd1', usd1);
    dataform.append('usd2', usd2);
    dataform.append('usd3', usd3);
    dataform.append('igst1', igst1);
    dataform.append('igst2', igst2);

    dataform.append('roundof', roundof);
    dataform.append('totalinvoice', totalinvoice);

      dataform.append('edit_id', edit_id);
      dataform.append('podate_id', podate_id);
      dataform.append('consigneename', consigneename);
      dataform.append('buyername', buyername);

      dataform.append('id_usd_type', id_usd_type);

    $.ajax({
        type: "POST",
        url: base_path + 'WorkInProcess/updateInvoicedetails',
        data: dataform,
        processData: false,
        contentType: false,
        cache: false,
        success: function (response) {
            console.log("Invoice details saved successfully");
        },
        error: function () {
            console.log("Error saving invoice details");
        }
    });
}
    

/*************  ✨ Windsurf Command 🌟  *************/
        /**
         * Function to update the Assortment SCSS details
         * @param {object} data - The data to be updated
         */
          


    
    // jexcel expects footer as array of rows
   
});